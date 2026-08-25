<?php
namespace App\Repositories\Contracts;

interface CartRepositoryInterface extends RepositoryInterface
{
    public function findOrCreateForCustomer(int $customerId);

    public function findItem(int $cartId, int $productId);

    public function addItem(int $cartId, int $productId, int $quantity, float $price);

    public function updateItemQuantity(int $itemId, int $quantity);

    public function removeItem(int $itemId):bool;


    public function clearItems(int $cartId):void;
}