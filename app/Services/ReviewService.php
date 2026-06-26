<?php

namespace App\Services;

use App\Models\Review;
use App\Repositories\Interfaces\ReviewRepositoryInterface;
use App\Models\User;

class ReviewService
{
    public function __construct(
        private readonly CustomerService $customerService,
        private readonly ReviewRepositoryInterface $repository
    ) {}

    public function createReview(
        array $data,
        ?User $user = null
    ): Review {

        $customer =
            $this->customerService
                ->findOrCreate(
                    $data['customerName'] ?? $data['customer_name'],
                    $data['customerPhone'] ?? $data['customer_phone'],
                    $user
                );

        return $this->repository
            ->create([

                'customer_id' =>
                    $customer->id,

                'product_id' =>
                    $data['productId'] ?? $data['product_id'],

                'rating' =>
                    $data['rating'],

                'comment' =>
                    $data['comment'],

                'is_approved' => true
            ]);
    }
}