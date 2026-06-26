<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource
    extends JsonResource
{
    public function toArray(
        Request $request
    ): array {

        return [

            'id' => $this->id,

            'customerId' => $this->customer_id,

            'productId' => $this->product_id,

            'rating' => $this->rating,

            'comment' => $this->comment,

            'customer' => [

                'id' =>
                    $this->customer?->id,

                'name' =>
                    $this->customer?->name,

                'phone' =>
                    $this->customer?->phone,
            ],

            'product' => [

                'id' =>
                    $this->product?->id,

                'name' =>
                    $this->product?->name,
            ],

            'isApproved' =>
                $this->is_approved,

            'created_at' =>
                $this->created_at,
        ];
    }
}