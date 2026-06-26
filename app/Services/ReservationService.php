<?php

namespace App\Services;

use App\Models\Reservation;
use App\Repositories\Interfaces\ReservationRepositoryInterface;
use App\Models\User;

class ReservationService
{
    public function __construct(
        private readonly CustomerService $customerService,
        private readonly ReservationRepositoryInterface $repository
    ) {}

    public function createReservation(
        array $data,
        ?User $user = null
    ): Reservation {

        $customer =
            $this->customerService
                ->findOrCreate(
                    $data['customerName'] ?? $data['customer_name'],
                    $data['customerPhone'] ?? $data['customer_phone'],
                    $user
                );

        $address = $data['address'] ?? $data['customerCity'] ?? $data['customer_city'] ?? '';

        return $this->repository
            ->create([

                'customer_id' =>
                    $customer->id,

                'address' =>
                    $address,

                'number_of_guests' =>
                    $data['numberOfGuests'] ?? $data['number_of_guests'],

                'reservation_date' =>
                    $data['dateOnly'] ?? $data['date_only'],

                'reservation_time' =>
                    $data['timeOnly'] ?? $data['time_only'],

                'notes' =>
                    $data['notes'] ?? null,

                'latitude' =>
                    $data['latitude'] ?? null,

                'longitude' =>
                    $data['longitude'] ?? null,
            ]);
    }
}