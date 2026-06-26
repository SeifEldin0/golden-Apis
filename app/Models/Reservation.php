<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [

        'customer_id',

        'address',

        'number_of_guests',

        'reservation_date',

        'reservation_time',

        'notes',

        'latitude',

        'longitude',

        'status',
    ];

    protected $casts = [

        'reservation_date' => 'date',

        'reservation_time' => 'datetime:H:i:s',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class
        );
    }
}