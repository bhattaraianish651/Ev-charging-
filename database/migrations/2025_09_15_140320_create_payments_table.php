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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();


             $table->unsignedBigInteger('user_id'); // payment गर्ने user
            $table->unsignedBigInteger('charging_session_id'); // कुन charging session को payment
            $table->string('method'); // stripe, cod, esewa, khalti
            $table->decimal('amount', 8, 2); // रकम
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending'); // status
            $table->string('transaction_id')->nullable(); // stripe transaction id वा अन्य
            $table->timestamps();

            // foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('charging_session_id')->references('id')->on('charging_sessions')->onDelete('cascade');
            
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
