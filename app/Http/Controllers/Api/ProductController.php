<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Services\ProductService;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ProductController extends ApiController
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository,
        private readonly ProductService $service
    ) {}


    public function index()
    {
        $products =
            $this->repository->paginate();

        return $this->success(
            ProductResource::collection(
                $products
            ),
            'Products fetched successfully'
        );
    }
    public function store(
        StoreProductRequest $request
    ) {

        $product =
            $this->repository->create([

                'category_id' =>
                $request->category_id,

                'name' =>
                $request->name,

                'description' =>
                $request->description,

                'ingredients' =>
                $request->ingredients,

                'discount' =>
                $request->discount ?? 0,

                'is_active' => true,
            ]);

        $this->service->createPrices(
            $product,
            $request->price_list
        );

        $this->service->uploadMedia(
            $product,
            $request->file('images', []),
            $request->file('videos', [])
        );

        return $this->success(
            new ProductResource(
                $product->fresh([
                    'category',
                    'prices',
                    'media'
                ])
            ),
            'Product created successfully',
            201
        );
    }

    public function update(
        UpdateProductRequest $request,
        Product $product
    ) {
        $data = $request->validated();

        $productData = collect($data)
            ->only([
                'category_id',
                'name',
                'description',
                'ingredients',
                'discount',
                'is_active',
            ])
            ->all();

        if (! empty($productData)) {
            $this->repository->update(
                $product,
                $productData
            );
        }

        if (array_key_exists('price_list', $data) && is_array($data['price_list'])) {
            $this->service->replacePrices(
                $product,
                $data['price_list']
            );
        }

        if (
            $request->hasFile('images')
            || $request->hasFile('videos')
        ) {

            $this->service->uploadMedia(
                $product,
                $request->file('images', []),
                $request->file('videos', [])
            );
        }

        return $this->success(
            new ProductResource(
                $product->fresh([
                    'category',
                    'prices',
                    'media',
                ])
            ),
            'Product updated successfully'
        );
    }

    public function show(
        Product $product
    ) {
        return $this->success(
            new ProductResource(
                $this->repository
                    ->find($product)
            )
        );
    }

    public function byCategory(
        int $categoryId
    ) {
        return $this->success(
            ProductResource::collection(
                $this->repository
                    ->byCategory(
                        $categoryId
                    )
            )
        );
    }

    public function destroy(
        Product $product
    ) {
        $this->repository
            ->delete($product);

        return $this->success(
            null,
            'Product deleted successfully'
        );
    }
    public function deleteMedia(
        Media $media
    ) {
        $media->delete();

        return $this->success(
            null,
            'Media deleted successfully'
        );
    }
}
