<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Abuse / gavel queue. Backs the "Abuse Reports" steward screen, which had a
 * sidebar entry but no screen in the design export.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abuse_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('listing_id')->nullable()->constrained('listings')->nullOnDelete();
            $table->foreignId('reported_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reference')->unique();          // e.g. RPT-4412
            $table->string('reason');                        // spam | unsafe_item | no_show | harassment | fake_listing
            $table->text('detail')->nullable();
            $table->string('severity')->default('medium');   // low | medium | high
            $table->string('status')->default('open');       // open | reviewing | resolved | dismissed
            $table->string('resolution_note')->nullable();
            $table->string('handled_by')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'severity']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abuse_reports');
    }
};
