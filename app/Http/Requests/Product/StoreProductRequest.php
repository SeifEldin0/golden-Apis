<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $priceList = $this->input('price_list');

        if (is_numeric($this->input('price')) && empty($priceList)) {
            $priceList = [[
                'size' => $this->input('size', 'Regular'),
                'price' => $this->input('price'),
            ]];
        }

        if (is_array($priceList)) {
            $normalized = [];

            foreach ($priceList as $index => $item) {
                if (is_numeric($item)) {
                    $normalized[] = [
                        'size' => $index === 0 ? 'Regular' : 'Size ' . ($index + 1),
                        'price' => $item,
                    ];

                    continue;
                }

                if (is_array($item)) {
                    $normalized[] = [
                        'size' => $item['size'] ?? ($index === 0 ? 'Regular' : 'Size ' . ($index + 1)),
                        'price' => $item['price'] ?? null,
                    ];
                }
            }

            $this->merge([
                'price_list' => $normalized,
            ]);
        }
    }

    public function rules(): array
    {
        return [

            'category_id' => [
                'required',
                'exists:categories,id'
            ],

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'ingredients' => [
                'nullable',
                'string'
            ],

            'discount' => [
                'nullable',
                'integer',
                'between:0,100'
            ],

            'price' => [
                'nullable',
                'numeric',
                'min:0'
            ],

            'size' => [
                'nullable',
                'string'
            ],

            'images' => [
                'nullable',
                'array'
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120'
            ],

            'videos' => [
                'nullable',
                'array'
            ],

            'videos.*' => [
                'file',
                'mimes:mp4,mov,avi,webm',
                'max:51200'
            ],


            'price_list' => [
                'nullable',
                'array',
                'min:1'
            ],

            'price_list.*.size' => [
                'required',
                'string'
            ],

            'price_list.*.price' => [
                'required',
                'numeric',
                'min:0'
            ]
        ];
    }
}
