<?php

namespace App\Repositories\Interfaces;

use App\Models\Order;

interface OrderRepositoryInterface
{
    public function paginate(
        int $perPage = 10
    );

    public function updateStatus(
        Order $order,
        string $status
    ): bool;
}