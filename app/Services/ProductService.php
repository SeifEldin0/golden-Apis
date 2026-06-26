<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function uploadMedia(
        Product $product,
        array $images = [],
        array $videos = []
    ): void {

        foreach ($images as $image) {

            $product
                ->addMedia($image)
                ->toMediaCollection(
                    'gallery'
                );
        }

        foreach ($videos as $video) {

            $product
                ->addMedia($video)
                ->toMediaCollection(
                    'videos'
                );
        }
    }

    public function replacePrices(
        Product $product,
        array $prices
    ): void {

        $product
            ->prices()
            ->delete();

        $this->createPrices(
            $product,
            $prices
        );
    }

    public function createPrices(
        Product $product,
        array $prices
    ): void {

        foreach ($prices as $price) {

            $product
                ->prices()
                ->create([
                    'size' => $price['size'],
                    'price' => $price['price'],
                ]);
        }
    }
}
