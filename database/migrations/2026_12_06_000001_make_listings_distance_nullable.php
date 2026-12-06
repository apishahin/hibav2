<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ধাপ E — `listings.distance_km` was NOT NULL, which forced the create form to write a number
 * nobody had measured (it wrote 1.0). Nullable is the honest shape: null means "no distance is
 * known", and every screen already treats null as "print the area instead".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->decimal('distance_km', 8, 2)->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->decimal('distance_km', 8, 2)->nullable(false)->default(0)->change();
        });
    }
};
