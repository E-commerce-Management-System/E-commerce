<?php

namespace App\Repositories;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    public function forCustomer(int $customerId, int $perPage = 15, ?string $status = null)
    {
        return $this->model
            ->with(['items', 'shippingAddress'])
            ->where('customer_id', $customerId)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate($perPage);
    }

    public function allOrders(int $perPage = 15, array $filters = [])
    {
        $query = $this->model->with(['customer', 'items', 'shippingAddress']);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['keyword'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('order_number', 'like', "%{$filters['keyword']}%")
                  ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$filters['keyword']}%"));
            });
        }

        return $query->latest()->paginate($perPage);
    }

    public function findByOrderNumber(string $orderNumber)
    {
        return $this->model->with(['items', 'customer'])->where('order_number', $orderNumber)->first();
    }
    
    
}