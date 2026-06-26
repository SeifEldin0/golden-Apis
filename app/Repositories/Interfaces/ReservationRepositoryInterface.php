<?php

namespace App\Repositories\Interfaces;

use App\Models\Reservation;

interface ReservationRepositoryInterface
{
    public function paginate(
        int $perPage = 10
    );

    public function create(
        array $data
    ): Reservation;

    public function updateStatus(
        Reservation $reservation,
        string $status
    ): bool;
}