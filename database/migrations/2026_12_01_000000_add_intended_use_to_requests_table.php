<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * recipient_gift_claim_from_whatsapp_link asks the neighbour one optional
 * question — who the gift is for. It is nullable because the design marks it
 * "(Optional)" and nothing may block a dignified claim.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            if (! Schema::hasColumn('requests', 'intended_use')) {
                $table->string('intended_use', 20)->nullable()->after('message');
            }
        });
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            if (Schema::hasColumn('requests', 'intended_use')) {
                $table->dropColumn('intended_use');
            }
        });
    }
};
