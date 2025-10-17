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
        // Stores categories like 'Sedan', 'SUV', 'Luxury' which can affect daily rates.
        Schema::create('car_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., Sedan, SUV, Truck
            $table->decimal('base_daily_multiplier', 4, 2)->default(1.00); // e.g., 1.00, 1.25, 1.50
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_types');
    }
};
