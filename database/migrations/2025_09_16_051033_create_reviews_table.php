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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
             $table->foreignId('user_id')->constrained()->onDelete('cascade'); // कुन user ले review गर्‍यो
            $table->foreignId('station_id')->constrained()->onDelete('cascade'); // कुन station को लागि
            $table->foreignId('reservation_id')->constrained()->onDelete('cascade'); // कुन reservation पछि
            $table->tinyInteger('rating')->default(0); // 1-5 सितारा
            $table->text('review')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
