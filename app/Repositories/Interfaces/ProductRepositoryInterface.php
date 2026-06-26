<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;

interface ProductRepositoryInterface
{
    public function paginate(int $perPage = 10);

    public function find(Product $product): Product;

    public function create(array $data): Product;

    public function update(
        Product $product,
        array $data
    ): bool;

    public function delete(
        Product $product
    ): bool;

    public function byCategory(
        int $categoryId,
        int $perPage = 10
    );
}