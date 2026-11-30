<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand', 100);
            $table->string('type', 30); // mobil, suv, minibus, motor
            $table->string('plate_number', 30)->unique();
            $table->unsignedSmallInteger('year');
            $table->string('transmission', 30)->default('Automatic');
            $table->string('fuel_type', 30)->default('Bensin');
            $table->unsignedTinyInteger('capacity')->default(4);
            $table->decimal('price_per_day', 12, 2);
            $table->string('status', 30)->default('tersedia'); // tersedia, disewa, maintenance
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('video_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
