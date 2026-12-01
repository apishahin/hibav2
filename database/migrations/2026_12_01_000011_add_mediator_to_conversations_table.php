<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The coordination thread in live_coordination_handover_confirmation_hiba also
 * carries the on-duty civic mediator, who introduces themselves before the
 * handover. That is a third participant, not a second donor.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (! Schema::hasColumn('conversations', 'mediator_id')) {
                $table->foreignId('mediator_id')->nullable()->after('recipient_id')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (Schema::hasColumn('conversations', 'mediator_id')) {
                $table->dropConstrainedForeignId('mediator_id');
            }
        });
    }
};
