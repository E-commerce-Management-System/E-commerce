<?php

namespace App\Repositories\Contracts;

interface PaymentRepositoryInterface extends RepositoryInterface
{
    public function findByOrder(int $orderId);

    public function findByReference(string $reference);
}