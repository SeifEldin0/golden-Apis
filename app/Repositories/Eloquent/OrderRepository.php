<?php

namespace App\Repositories\Eloquent;

use App\Models\Order;
use App\Repositories\Interfaces\OrderRepositoryInterface;

class OrderRepository
    implements OrderRepositoryInterface
{
    public function paginate(
        int $perPage = 10
    ) {

        return Order::with([
            'customer',
            'items.product'
        ])
        ->latest()
        ->paginate($perPage);
    }

    public function updateStatus(
        Order $order,
        string $status
    ): bool {

        return $order->update([
            'status' => $status
        ]);
    }
}