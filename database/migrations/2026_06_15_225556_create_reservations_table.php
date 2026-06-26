<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('address');

            $table->unsignedTinyInteger(
                'number_of_guests'
            );

            $table->date(
                'reservation_date'
            );

            $table->time(
                'reservation_time'
            );

            $table->text('notes')
                ->nullable();

            $table->decimal(
                'latitude',
                10,
                7
            )->nullable();

            $table->decimal(
                'longitude',
                10,
                7
            )->nullable();

            $table->string(
                'status',
                20
            )->default('pending');

            $table->timestamps();

            $table->index('customer_id');

            $table->index('status');

            $table->index('reservation_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
