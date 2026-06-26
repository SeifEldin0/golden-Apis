<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryController extends ApiController
{
    public function __construct(
        private readonly CategoryRepositoryInterface $repository
    ) {}

    public function index()
    {
        $categories = $this->repository->paginate();

        return $this->success(
            CategoryResource::collection($categories),
            'Categories fetched successfully'
        );
    }

    public function store(
        StoreCategoryRequest $request
    ) {

        $category = $this->repository->create(
            $request->validated()
        );

        return $this->success(
            new CategoryResource($category),
            'Category created successfully',
            201
        );
    }

    public function show(Category $category)
    {
        return $this->success(
            new CategoryResource($category),
            'Category fetched successfully'
        );
    }

    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ) {

        $this->repository->update(
            $category,
            $request->validated()
        );

        return $this->success(
            new CategoryResource(
                $category->fresh()
            ),
            'Category updated successfully'
        );
    }

    public function destroy(
        Category $category
    ) {

        $this->repository->delete(
            $category
        );

        return $this->success(
            null,
            'Category deleted successfully'
        );
    }
}
