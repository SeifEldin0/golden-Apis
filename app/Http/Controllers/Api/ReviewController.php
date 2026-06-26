<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Requests\Review\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Review;
use App\Repositories\Interfaces\ReviewRepositoryInterface;
use App\Services\ReviewService;

class ReviewController extends ApiController
{
    public function __construct(
        private readonly ReviewRepositoryInterface $repository,
        private readonly ReviewService $service
    ) {}

    public function index()
    {
        return $this->success(
            ReviewResource::collection(
                $this->repository->paginate()
            ),
            'Reviews fetched successfully'
        );
    }

    public function store(StoreReviewRequest $request)
    {
        $review = $this->service->createReview(
            $request->validated(),
            $request->user()
        );

        return $this->success(
            new ReviewResource(
                $review->fresh(['customer', 'product'])
            ),
            'Review created successfully',
            201
        );
    }

    public function show(Review $review)
    {
        return $this->success(
            new ReviewResource(
                $review->load(['customer', 'product'])
            ),
            'Review fetched successfully'
        );
    }

    public function destroy(Review $review)
    {
        $this->repository->delete($review);

        return $this->success(
            null,
            'Review deleted successfully'
        );
    }
}
