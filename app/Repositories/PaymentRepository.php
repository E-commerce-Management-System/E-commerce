<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;

class PaymentRepository extends BaseRepository implements PaymentRepositoryInterface
{
    public function __construct(Payment $model)
    {
        parent::__construct($model);
    }

    public function findByOrder(int $orderId)
    {
        return $this->model->where('order_id', $orderId)->first();
    }

    public function findByReference(string $reference)
    {
        return $this->model->where('reference', $reference)->first();
    }
}