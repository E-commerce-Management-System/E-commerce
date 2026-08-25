<?php

namespace App\Services;

use App\Repositories\Contracts\CartRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Validation\ValidationException;

class CartService extends BaseService
{
    protected CartRepositoryInterface $cartRepository;

    public function __construct(
        CartRepositoryInterface $repository,
        protected ProductRepositoryInterface $productRepository
    ) {
        parent::__construct($repository);

        $this->cartRepository = $repository;
    }

    public function getCart(int $customerId)
    {
        return $this->cartRepository->findOrCreateForCustomer($customerId)->load('items.product');
    }

    /**
     * B8-Step 6 — Add Product
     */
    public function addProduct(int $customerId, int $productId, int $quantity = 1)
    {
        $product = $this->productRepository->find($productId);

        if (! $product || ! $product->status) {
            throw ValidationException::withMessages([
                'product_id' => ['Product not available.'],
            ]);
        }

        if ($product->stock < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => ["Only {$product->stock} item(s) left in stock."],
            ]);
        }

        $cart = $this->cartRepository->findOrCreateForCustomer($customerId);
        $existing = $this->cartRepository->findItem($cart->id, $productId);

        $finalPrice = (float) ($product->sale_price ?? $product->price);

        if ($existing) {
            $newQuantity = $existing->quantity + $quantity;

            if ($product->stock < $newQuantity) {
                throw ValidationException::withMessages([
                    'quantity' => ["Only {$product->stock} item(s) left in stock."],
                ]);
            }

            $this->cartRepository->updateItemQuantity($existing->id, $newQuantity);
        } else {
            $this->cartRepository->addItem($cart->id, $productId, $quantity, $finalPrice);
        }

        return $this->getCart($customerId);
    }

    /**
     * B8-Step 7 — Update Quantity
     */
    public function updateQuantity(int $customerId, int $itemId, int $quantity)
    {
        $cart = $this->cartRepository->findOrCreateForCustomer($customerId);
        $item = $cart->items()->where('id', $itemId)->first();

        if (! $item) {
            throw ValidationException::withMessages([
                'item_id' => ['Cart item not found.'],
            ]);
        }

        if ($item->product->stock < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => ["Only {$item->product->stock} item(s) left in stock."],
            ]);
        }

        $this->cartRepository->updateItemQuantity($itemId, $quantity);

        return $this->getCart($customerId);
    }

    /**
     * B8-Step 8 — Remove Item
     */
    public function removeItem(int $customerId, int $itemId)
    {
        $cart = $this->cartRepository->findOrCreateForCustomer($customerId);
        $item = $cart->items()->where('id', $itemId)->first();

        if (! $item) {
            return null;
        }

        $this->cartRepository->removeItem($itemId);

        return $this->getCart($customerId);
    }

    /**
     * B8-Step 9 — Clear Cart
     */
    public function clear(int $customerId)
    {
        $cart = $this->cartRepository->findOrCreateForCustomer($customerId);

        $this->cartRepository->clearItems($cart->id);

        return $this->getCart($customerId);
    }
}