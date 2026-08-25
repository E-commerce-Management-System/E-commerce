<?php

namespace App\Services;

use App\Repositories\Contracts\WishlistRepositoryInterface;
use Illuminate\Validation\ValidationException;

class WishlistService extends BaseService
{
    protected WishlistRepositoryInterface $wishlistRepository;

    public function __construct(WishlistRepositoryInterface $repository)
    {
        parent::__construct($repository);

        $this->wishlistRepository = $repository;
    }

    public function listForCustomer(int $customerId, int $perPage = 15)
    {
        return $this->wishlistRepository->forCustomer($customerId, $perPage);
    }

    /**
     * Add product to wishlist — Duplicate Prevention (Step 6)
     */
    public function add(int $customerId, int $productId)
    {
        if ($this->wishlistRepository->exists($customerId, $productId)) {
            throw ValidationException::withMessages([
                'product_id' => ['This product is already in your wishlist.'],
            ]);
        }

        return $this->wishlistRepository->create([
            'customer_id' => $customerId,
            'product_id'  => $productId,
        ]);
    }

    public function remove(int $customerId, int $productId): bool
    {
        $wishlist = $this->wishlistRepository->findByCustomerAndProduct($customerId, $productId);

        if (! $wishlist) {
            return false;
        }

        $this->wishlistRepository->delete($wishlist->id);

        return true;
    }

    public function toggle(int $customerId, int $productId): array
    {
        $existing = $this->wishlistRepository->findByCustomerAndProduct($customerId, $productId);

        if ($existing) {
            $this->wishlistRepository->delete($existing->id);

            return ['added' => false];
        }

        $this->wishlistRepository->create([
            'customer_id' => $customerId,
            'product_id'  => $productId,
        ]);

        return ['added' => true];
    }
}