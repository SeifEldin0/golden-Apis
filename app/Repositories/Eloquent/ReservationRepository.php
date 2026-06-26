<?php

namespace App\Repositories\Eloquent;

use App\Models\Reservation;
use App\Repositories\Interfaces\ReservationRepositoryInterface;

class ReservationRepository
    implements ReservationRepositoryInterface
{
    public function paginate(
        int $perPage = 10
    ) {

        return Reservation::with(
            'customer'
        )
        ->latest()
        ->paginate($perPage);
    }

    public function create(
        array $data
    ): Reservation {

        return Reservation::create(
            $data
        );
    }

    public function updateStatus(
        Reservation $reservation,
        string $status
    ): bool {

        return $reservation->update([
            'status' => $status
        ]);
    }
}