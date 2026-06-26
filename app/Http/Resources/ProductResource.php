<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [

            'id' => $this->id,

            'name' => $this->name,

            'description' => $this->description,

            'ingredients' => $this->ingredients,

            'discount' => $this->discount,

            'categoryId' => $this->category_id,

            'categoryName' => $this->category?->name,

            'images' => $this
                ->getMedia('gallery')
                ->map(fn($media) => [

                    'id' => $media->id,

                    'url' => $media->getUrl(),

                    'thumb' => $media->getUrl('thumb'),

                    'medium' => $media->getUrl('medium'),
                ]),

            'videos' => $this
                ->getMedia('videos')
                ->map(fn($media) => [

                    'id' => $media->id,

                    'url' => $media->getUrl(),
                ]),

            'priceList' =>
            $this->prices
                ->map(fn($price) => [
                    'size' => $price->size,
                    'price' => $price->price,
                ]),
        ];
    }
}
