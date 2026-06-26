<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(
        Request $request
    ): array {

        return [

            'id' => $this->id,

            'status' => $this->status,

            'totalPrice' =>
                $this->total_price,

            'customer' => [

                'id' =>
                    $this->customer?->id,

                'name' =>
                    $this->customer?->name,

                'phone' =>
                    $this->customer?->phone,
            ],

            'items' =>
                $this->items->map(
                    fn ($item) => [

                        'id' =>
                            $item->id,

                        'productId' =>
                            $item->product_id,

                        'productName' =>
                            $item->product?->name,

                        'quantity' =>
                            $item->quantity,

                        'unitPrice' =>
                            $item->unit_price,

                        'subtotal' =>
                            $item->subtotal,
                    ]
                ),

            'created_at' =>
                $this->created_at,
        ];
    }
}