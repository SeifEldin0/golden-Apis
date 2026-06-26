<?php

namespace App\Repositories\Interfaces;

use App\Models\Review;

interface ReviewRepositoryInterface
{
    public function paginate(
        int $perPage = 10
    );

    public function create(
        array $data
    ): Review;

    public function delete(
        Review $review
    ): bool;
}