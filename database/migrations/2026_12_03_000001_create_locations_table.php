<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ধাপ B — লোকেশন কাঠামো: division → district → upazila → union / pourashava (→ ward).
 *
 * One self-referencing tree instead of one table per level: a steward adds a union
 * under an upazila without a deploy, and every query walks the same `parent_id`.
 * `wards` stays as it is (the safe-hub map is built on it); `safe_hubs.location_id`
 * links a hub into the tree at the leaf it actually sits in.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('locations')->cascadeOnDelete();
            $table->string('level', 16);                       // division | district | upazila | union | pourashava | ward
            $table->string('name_en');
            $table->string('name_bn');
            $table->string('code', 32)->nullable();            // BBS/GEO code when a steward has one
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            // 'exact' = a steward measured it; 'approximate' = a seeded district centre.
            // Shown as a '~' in the admin tree and in the auto-detect chip, so nobody
            // reads a seeded number as a surveyed one.
            $table->string('coords_quality', 12)->default('approximate');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->index(['parent_id', 'level']);
            $table->index(['level', 'is_active']);
            $table->index('name_en');
            $table->index('name_bn');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
