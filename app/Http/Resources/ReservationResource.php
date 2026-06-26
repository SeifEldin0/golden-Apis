<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource
    extends JsonResource
{
    public function toArray(
        Request $request
    ): array {

        return [

            'id' => $this->id,

            'customerId' => $this->customer_id,

            'customer' => [

                'id' =>
                    $this->customer?->id,

                'name' =>
                    $this->customer?->name,

                'phone' =>
                    $this->customer?->phone,
            ],

            'address' =>
                $this->address,

            'numberOfGuests' =>
                $this->number_of_guests,

            'dateOnly' =>
                $this->reservation_date instanceof \DateTimeInterface
                    ? $this->reservation_date->format('Y-m-d')
                    : $this->reservation_date,

            'timeOnly' =>
                $this->reservation_time instanceof \DateTimeInterface
                    ? $this->reservation_time->format('H:i:s')
                    : $this->reservation_time,

            'status' =>
                $this->status,

            'notes' =>
                $this->notes,

            'latitude' =>
                $this->latitude,

            'longitude' =>
                $this->longitude,
        ];
    }
}