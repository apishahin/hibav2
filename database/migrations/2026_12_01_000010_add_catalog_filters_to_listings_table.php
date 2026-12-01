<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Two flags the catalog's advanced filter needs and the schema did not carry:
 * whether a gift can be handed over today, and whether a mediator has agreed
 * to be present. Both default to the safest reading of existing rows.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            if (! Schema::hasColumn('listings', 'ready_today')) {
                $table->boolean('ready_today')->default(true)->after('is_urgent');
            }
            if (! Schema::hasColumn('listings', 'mediator_assisted')) {
                $table->boolean('mediator_assisted')->default(false)->after('ready_today');
            }
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            if (Schema::hasColumn('listings', 'mediator_assisted')) {
                $table->dropColumn('mediator_assisted');
            }
            if (Schema::hasColumn('listings', 'ready_today')) {
                $table->dropColumn('ready_today');
            }
        });
    }
};
