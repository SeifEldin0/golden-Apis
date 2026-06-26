<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Requests\Order\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Repositories\Interfaces\OrderRepositoryInterface;

class OrderController extends ApiController
{
    public function __construct(
        private readonly OrderRepositoryInterface $repository
    ) {}

    public function index()
    {
        return $this->success(
            OrderResource::collection(
                $this->repository->paginate()
            ),
            'Orders fetched successfully'
        );
    }

    public function show(
        Order $order
    ) {
        return $this->success(
            new OrderResource(
                $order->load(['customer', 'items.product'])
            ),
            'Order fetched successfully'
        );
    }

    public function updateStatus(
        UpdateOrderStatusRequest $request,
        Order $order
    ) {
        $this->repository->updateStatus(
            $order,
            $request->validated()['status']
        );

        return $this->success(
            new OrderResource(
                $order->fresh(['customer', 'items.product'])
            ),
            'Order status updated successfully'
        );
    }
}
