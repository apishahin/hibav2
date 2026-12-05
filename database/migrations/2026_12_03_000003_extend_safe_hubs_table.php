<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ধাপ B2 — the hub side of the tree.
 *
 * A safe hub is created by a steward *against an area*. Until now a hub only knew its
 * old free-text ward, so nothing could answer "which hub serves this upazila". These two
 * columns let it: `location_id` is the node the steward picked, `is_active` is how a hub
 * is retired without deleting the handovers that happened there.
 *
 * Both are additive and nullable/defaulted, so existing rows keep working untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        // `location_id` already arrives with the step-B migration; add it only if a fresh
        // install ran in a different order than this one.
        if (! Schema::hasColumn('safe_hubs', 'location_id')) {
            Schema::table('safe_hubs', function (Blueprint $table) {
                $table->foreignId('location_id')->nullable()->after('ward_id')->constrained('locations')->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('safe_hubs', 'is_active')) {
            Schema::table('safe_hubs', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->after('location_id');
            });
        }

        // The old ward columns were required; a hub created against a tree node has no ward
        // row at all. Relax them (SQLite needs the blueprint rebuild, MySQL a plain change).
        Schema::table('safe_hubs', function (Blueprint $table) {
            $table->foreignId('ward_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('safe_hubs', 'is_active')) {
            Schema::table('safe_hubs', fn (Blueprint $t) => $t->dropColumn('is_active'));
        }
    }
};
