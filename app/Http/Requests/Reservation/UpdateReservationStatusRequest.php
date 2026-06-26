<?php

namespace App\Http\Requests\Reservation;

use App\Enums\ReservationStatus;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Foundation\Http\FormRequest;

class UpdateReservationStatusRequest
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
                    ReservationStatus::class
                )
            ]
        ];
    }
}