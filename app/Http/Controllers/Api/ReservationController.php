<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Requests\Reservation\StoreReservationRequest;
use App\Http\Requests\Reservation\UpdateReservationStatusRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Repositories\Interfaces\ReservationRepositoryInterface;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends ApiController
{
    public function __construct(
        private readonly ReservationRepositoryInterface $repository,
        private readonly ReservationService $service
    ) {}

    public function index()
    {
        return $this->success(
            ReservationResource::collection(
                $this->repository->paginate()
            ),
            'Reservations fetched successfully'
        );
    }

    public function store(StoreReservationRequest $request)
    {
        $reservation = $this->service->createReservation(
            $request->validated(),
            $request->user()
        );

        return $this->success(
            new ReservationResource(
                $reservation->fresh('customer')
            ),
            'Reservation created successfully',
            201
        );
    }

    public function show(Reservation $reservation)
    {
        return $this->success(
            new ReservationResource(
                $reservation->load('customer')
            ),
            'Reservation fetched successfully'
        );
    }

    public function updateStatus(
        UpdateReservationStatusRequest $request,
        Reservation $reservation
    ) {
        $this->repository->updateStatus(
            $reservation,
            $request->validated()['status']
        );

        return $this->success(
            new ReservationResource(
                $reservation->fresh('customer')
            ),
            'Reservation status updated successfully'
        );
    }

    public function mine(Request $request)
    {
        $user = $request->user();

        $reservations = Reservation::query()
            ->with('customer')
            ->whereHas('customer', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->get();

        return $this->success(
            ReservationResource::collection($reservations),
            'Your reservations fetched successfully'
        );
    }
}
