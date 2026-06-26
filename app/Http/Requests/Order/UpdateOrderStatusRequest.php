<?php

namespace App\Http\Requests\Order;

use App\Enums\OrderStatus;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest
    extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $status = $this->input('status');

        if (is_string($status)) {
            $this->merge([
                'status' => strtolower(trim($status)),
            ]);
        }
    }

    public function rules(): array
    {
        return [

            'status' => [

                'required',

                new Enum(
                    OrderStatus::class
                )
            ]
        ];
    }
}