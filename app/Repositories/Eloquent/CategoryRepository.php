<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAll()
    {
        return Category::latest()->get();
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function paginate(
        int $perPage = 10
    ) {
        return Category::latest()
            ->paginate($perPage);
    }
    public function update(
        Category $category,
        array $data
    ): bool {
        return $category->update($data);
    }

    public function delete(
        Category $category
    ): bool {
        return $category->delete();
    }
}
