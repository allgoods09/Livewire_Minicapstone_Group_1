<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * The car_pictures table links a URL (or path) to a specific car.
     */
    public function up(): void
    {
        Schema::create('car_pictures', function (Blueprint $table) {
            $table->id();
            // Foreign key to the cars table (one-to-many relationship)
            $table->foreignId('car_id')->constrained()->onDelete('cascade');
            $table->string('url', 512)->comment('The URL or path to the image file.');
            $table->boolean('is_main')->default(false)->comment('True if this is the primary display image.');
            $table->integer('order')->default(0)->comment('Display order of the image.');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_pictures');
    }
};
