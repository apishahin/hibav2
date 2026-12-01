<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Backing tables for the Civic Honors & Mediator Kit screen
 * (civic_certificate_handover_mediator_card_modal).
 *
 * The design prints the neighbour's name in Bangla as well as English, and
 * shows a pre-filled registered address plus a dispatched claim with a
 * tracking code, so three things the schema lacked are added here:
 *   - users.name_bn              Bangla name for the certificate / ID card
 *   - delivery_addresses         the "Registered Dhanmondi Address" block
 *   - civic_claims               one row per claimed physical honour
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name_bn')->nullable()->after('name');
        });

        Schema::create('delivery_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label')->default('Home');       // Home, Office ...
            $table->string('line1');                        // House 42, Road 12/A
            $table->string('area')->nullable();             // Dhanmondi R/A
            $table->string('city')->default('Dhaka');
            $table->string('postcode')->nullable();         // 1209
            $table->boolean('is_default')->default(true);
            $table->timestamps();
        });

        Schema::create('civic_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('certificate');  // certificate, mediator_card
            $table->string('reference');                     // DH-GOLD-2026-0012
            $table->string('name_format')->default('both');  // both, bn, en
            $table->string('claim_method')->default('courier'); // courier, hub
            $table->string('status')->default('pending');    // pending, dispatched, collected
            $table->string('tracking_code')->nullable();     // DH-9082
            $table->timestamp('claimed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('civic_claims');
        Schema::dropIfExists('delivery_addresses');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('name_bn');
        });
    }
};
