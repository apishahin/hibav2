<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ধাপ B — the tree reaches the rows that already carry an "area" text.
 *
 * Every column is nullable and every `area` text stays: until step E's backfill this
 * app shows `location_id` when it is set and falls back to the old text when it is not.
 * Coordinates are stored per row because a gift's position is the giver's, not the union's.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->foreignId('location_id')->nullable()->after('safe_hub_id')->constrained('locations')->nullOnDelete();
            $table->decimal('latitude', 10, 7)->nullable()->after('location_id');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('location_id')->nullable()->after('area')->constrained('locations')->nullOnDelete();
            $table->decimal('latitude', 10, 7)->nullable()->after('location_id');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });

        Schema::table('safe_hubs', function (Blueprint $table) {
            $table->foreignId('location_id')->nullable()->after('ward_id')->constrained('locations')->nullOnDelete();
        });

        // The requester's position at the moment they asked: a later move must not
        // rewrite the distance a handover was planned around.
        Schema::table('requests', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('intended_use');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });

        // The calculated distance for this handover, frozen when it was planned.
        Schema::table('handovers', function (Blueprint $table) {
            $table->decimal('distance_km', 6, 2)->nullable()->after('micro_spot_decal');
        });
    }

    public function down(): void
    {
        Schema::table('handovers', fn (Blueprint $t) => $t->dropColumn('distance_km'));

        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });

        Schema::table('safe_hubs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('location_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('location_id');
            $table->dropColumn(['latitude', 'longitude']);
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('location_id');
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};
