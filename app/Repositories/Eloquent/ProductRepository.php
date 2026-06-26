<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ProductRepository implements ProductRepositoryInterface
{
    public function paginate(
        int $perPage = 10
    ) {

        return QueryBuilder::for(Product::query())
            ->with([
                'category',
                'prices',
                'media'
            ])
            ->allowedFilters(
                'name',
                AllowedFilter::exact('category_id')
            )
            ->allowedSorts(
                'name',
                'created_at'
            )
            ->latest()
            ->paginate($perPage);
    }

    public function find(
        Product $product
    ): Product {
        return $product->load([
            'category',
            'prices',
            'media'
        ]);
    }

    public function create(
        array $data
    ): Product {

        return Product::create($data);
    }

    public function update(
        Product $product,
        array $data
    ): bool {

        return $product->update($data);
    }

    public function delete(
        Product $product
    ): bool {

        return (bool) Product::query()
            ->whereKey($product->getKey())
            ->delete();
    }

    public function byCategory(
        int $categoryId,
        int $perPage = 10
    ) {

        return Product::query()->with([
                'category',
                'prices',
                'media'
            ])
            ->where(
                'category_id',
                $categoryId
            )
            ->paginate($perPage);
    }
}