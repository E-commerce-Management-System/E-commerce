<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\ReviewRepositoryInterface;
use App\Traits\UploadImageTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Traits\SanitizesInputTrait;

class ReviewService extends BaseService
{
    use UploadImageTrait, SanitizesInputTrait;

    protected ReviewRepositoryInterface $reviewRepository;

    public function __construct(
        ReviewRepositoryInterface $repository,
        protected ProductRepositoryInterface $productRepository
    ) {
        parent::__construct($repository);

        $this->reviewRepository = $repository;
    }

    public function listForProduct(int $productId, int $perPage = 15)
    {
        return $this->reviewRepository->forProduct($productId, $perPage);
    }

    /**
     * B13-Step 7 — Verified Purchase check + B13-Step 1 create.
     */
    public function createForCustomer(int $customerId, array $data, ?UploadedFile $image = null)
    {
        if ($this->reviewRepository->findByProductAndCustomer($data['product_id'], $customerId)) {
            throw ValidationException::withMessages([
                'product_id' => ['You have already reviewed this product. Update your existing review instead.'],
            ]);
        }

        $orderItem = $this->findDeliveredOrderItem($customerId, $data['product_id']);

        return DB::transaction(function () use ($customerId, $data, $image, $orderItem) {
            $payload = [
                'product_id'         => $data['product_id'],
                'customer_id'        => $customerId,
                'order_item_id'      => $orderItem?->id,
                'rating'             => $data['rating'],
                'comment'            => $data['comment'] ?? null,
                'verified_purchase'  => (bool) $orderItem,
            ];

            // ✅ Sanitize មុន Save
            if (isset($payload['comment'])) {
                $payload['comment'] = $this->sanitize($payload['comment']);
            }

            if ($image) {
                $payload['image'] = $this->uploadImage($image, 'reviews');
            }

            $review = $this->reviewRepository->create($payload);

            $this->syncProductRating($data['product_id']);

            return $review;
        });
    }

    public function updateForCustomer(int $customerId, int $reviewId, array $data, ?UploadedFile $image = null)
    {
        $review = $this->reviewRepository->find($reviewId);

        if (! $review || $review->customer_id !== $customerId) {
            throw ValidationException::withMessages(['review' => ['Review not found.']]);
        }

        return DB::transaction(function () use ($review, $data, $image) {
            if ($image) {
                $data['image'] = $this->uploadImage($image, 'reviews');
            }

            $updated = $this->reviewRepository->update($review->id, $data);

            $this->syncProductRating($review->product_id);

            return $updated;
        });
    }

    public function deleteForCustomer(int $customerId, int $reviewId): bool
    {
        $review = $this->reviewRepository->find($reviewId);

        if (! $review || $review->customer_id !== $customerId) {
            throw ValidationException::withMessages(['review' => ['Review not found.']]);
        }

        $deleted = $this->reviewRepository->delete($review->id);

        $this->syncProductRating($review->product_id);

        return $deleted;
    }

    /**
     * B13-Step 7 — Only customers who have a Delivered order item for this
     * product may leave a verified review. Non-purchasers can still review
     * (verified_purchase = false), unless business rule requires blocking —
     * here we allow it but mark unverified.
     */
    protected function findDeliveredOrderItem(int $customerId, int $productId): ?OrderItem
    {
        return OrderItem::query()
            ->where('product_id', $productId)
            ->whereHas('order', function ($q) use ($customerId) {
                $q->where('customer_id', $customerId)
                  ->where('status', \App\Enums\OrderStatus::Delivered->value);
            })
            ->first();
    }

    /**
     * B13-Step 5 — Rating Calculation, cached onto products.rating_avg / rating_count.
     */
    protected function syncProductRating(int $productId): void
    {
        $average = round($this->reviewRepository->averageForProduct($productId), 2);
        $count = $this->reviewRepository->countForProduct($productId);

        $this->productRepository->update($productId, [
            'rating_avg'   => $average,
            'rating_count' => $count,
        ]);
    }
}