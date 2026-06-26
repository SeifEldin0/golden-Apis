<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest
    extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'customerName' => [
                'required',
                'string',
                'max:150'
            ],

            'customerPhone' => [
                'required',
                'string',
                'max:20'
            ],

            'productId' => [
                'required',
                'integer',
                'exists:products,id'
            ],

            'rating' => [
                'required',
                'integer',
                'between:1,5'
            ],

            'comment' => [
                'required',
                'string'
            ]
        ];
    }
}