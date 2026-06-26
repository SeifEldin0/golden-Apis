<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [

        'customer_id',

        'product_id',

        'rating',

        'comment',

        'is_approved'
    ];

    protected $casts = [

        'rating' => 'integer',

        'is_approved' => 'boolean'
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class
        );
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(
            Product::class
        );
    }
}