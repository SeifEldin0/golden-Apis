<?php

namespace App\Repositories\Eloquent;

use App\Models\Review;
use App\Repositories\Interfaces\ReviewRepositoryInterface;

class ReviewRepository
    implements ReviewRepositoryInterface
{
    public function paginate(
        int $perPage = 10
    ) {

        return Review::with([
            'customer',
            'product'
        ])
        ->latest()
        ->paginate($perPage);
    }

    public function create(
        array $data
    ): Review {

        return Review::create(
            $data
        );
    }

    public function delete(
        Review $review
    ): bool {

        return $review->delete();
    }
}