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
              $table->unsignedBigInteger('user_id');     // user who booked
            $table->unsignedBigInteger('station_id');  // station reserved
            $table->date('date');                      // reservation date
            $table->string('time_slot');               // e.g. 10:00 - 11:00
            $table->enum('status', [
                'pending','approved','cancelled'])->default('pending');
            $table->timestamps();
            // foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('station_id')->references('id')->on('stations')->onDelete('cascade');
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
