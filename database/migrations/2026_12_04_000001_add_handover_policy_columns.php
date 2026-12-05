<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ধাপ C — a request now ends in a real handover, and a gift now has a deadline.
 *
 * `requests` keeps what the requester asked for (their preferred time and the methods they
 * can manage); `handovers` keeps what the donor actually agreed to (method, spot, note) and
 * the deadline that follows from the chosen date; `listings` keeps the day a gift stops
 * being public when nobody collects it.
 *
 * Every column is additive and nullable/defaulted, so the existing rows keep working.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            // "আমি এই সময়ে নিতে পারব" — a preference, never a commitment.
            $table->dateTime('preferred_at')->nullable()->after('intended_use');
            // Which ways of handing over the requester can manage, as a list.
            $table->json('handover_methods')->nullable()->after('preferred_at');
        });

        Schema::table('handovers', function (Blueprint $table) {
            // hub | direct | courier — the donor's choice, from the methods policy allows.
            $table->string('method')->default('hub')->after('safe_hub_id');
            // The one line a courier or a meeting needs ("metro gate 2, call from the booth").
            $table->text('note')->nullable()->after('method');
            // When this arrangement lapses. Follows the scheduled date, and is the field the
            // nightly check reads — nothing expires on a vibe.
            $table->dateTime('deadline_at')->nullable()->after('scheduled_at');
            $table->unsignedTinyInteger('reschedule_count')->default(0)->after('deadline_at');
            $table->dateTime('reminded_at')->nullable()->after('reschedule_count');
        });

        Schema::table('listings', function (Blueprint $table) {
            // The day an unclaimed gift stops being public. Rolling it forward puts it back.
            $table->dateTime('claim_deadline_at')->nullable()->after('claim_status');
            $table->dateTime('extended_at')->nullable()->after('claim_deadline_at');
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['claim_deadline_at', 'extended_at']);
        });

        Schema::table('handovers', function (Blueprint $table) {
            $table->dropColumn(['method', 'note', 'deadline_at', 'reschedule_count', 'reminded_at']);
        });

        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn(['preferred_at', 'handover_methods']);
        });
    }
};
