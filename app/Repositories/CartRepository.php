<?php

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CartItem;
use App\Repositories\Contracts\CartRepositoryInterface;

class CartRepository extends BaseRepository implements CartRepositoryInterface
{
    public function __construct(Cart $model)
    {
        parent::__construct($model);
    }

    public function findOrCreateForCustomer(int $customerId)
    {
        return $this->model->firstOrCreate(['customer_id' => $customerId]);
    }

    public function findItem(int $cartId, int $productId)
    {
        return CartItem::where('cart_id', $cartId)->where('product_id', $productId)->first();
    }

    public function addItem(int $cartId, int $productId, int $quantity, float $price)
    {
        return CartItem::create([
            'cart_id'    => $cartId,
            'product_id' => $productId,
            'quantity'   => $quantity,
            'price'      => $price,
        ]);
    }

    public function updateItemQuantity(int $itemId, int $quantity)
    {
        $item = CartItem::findOrFail($itemId);
        $item->update(['quantity' => $quantity]);

        return $item;
    }

    public function removeItem(int $itemId): bool
    {
        return (bool) CartItem::where('id', $itemId)->delete();
    }

    public function clearItems(int $cartId): void
    {
        CartItem::where('cart_id', $cartId)->delete();
    }
}