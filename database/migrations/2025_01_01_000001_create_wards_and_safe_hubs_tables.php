<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wards', function (Blueprint $table) {
            $table->id();
            $table->string('name_en');   // Dhanmondi Ward 15
            $table->string('name_bn');   // ধানমন্ডি ১৫ নং ওয়ার্ড
            $table->string('division')->default('Dhaka');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamps();
        });

        Schema::create('safe_hubs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ward_id')->constrained()->cascadeOnDelete();
            $table->string('name_en');   // Rabindra Sarobar Lake Pavilion
            $table->string('name_bn');   // রবীন্দ্র সরোবর লেক প্যাভিলিয়ন
            $table->string('gate_identifier')->nullable(); // Gate 3
            $table->text('address');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->unsignedTinyInteger('daylight_score')->default(98); // 98%
            $table->boolean('has_cctv')->default(true);
            $table->boolean('has_rain_canopy')->default(true);
            $table->json('micro_spots'); // [{'id': 4, 'name': 'Table #4 Rain Canopy', 'decal': '#04'}]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safe_hubs');
        Schema::dropIfExists('wards');
    }
};
