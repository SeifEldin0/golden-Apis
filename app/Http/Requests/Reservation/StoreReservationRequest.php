<?php

namespace App\Http\Requests\Reservation;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest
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

            'customerCity' => [
                'required',
                'string'
            ],

            'address' => [
                'nullable',
                'string'
            ],

            'numberOfGuests' => [
                'required',
                'integer',
                'min:1'
            ],

            'dateOnly' => [
                'required',
                'date'
            ],

            'timeOnly' => [
                'required',
                'date_format:H:i:s'
            ],

            'notes' => [
                'nullable',
                'string'
            ],

            'latitude' => [
                'nullable',
                'numeric'
            ],

            'longitude' => [
                'nullable',
                'numeric'
            ]
        ];
    }
}