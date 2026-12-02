<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * v2 screen 32 — "চলমান বিবাদ ও অভিযোগ" needs a case a mediator can own,
 * comment on and close. abuse_reports only records the member's side, so this
 * table holds the mediator's working state: who is handling it, what happened,
 * and the reason attached to a member flag.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('moderation_cases', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();              // CASE-0001
            $table->foreignId('abuse_report_id')->nullable()->constrained('abuse_reports')->nullOnDelete();
            $table->foreignId('reported_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('opened_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type')->default('dispute');          // dispute | member_flag | hub_report
            $table->string('status')->default('open');           // open | investigating | closed
            $table->string('decision')->nullable();              // no_breach | warned | suspended | referred
            $table->text('reason');                              // mandatory, mediator's words
            $table->text('notes')->nullable();                   // decision note when closing
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('moderation_cases');
    }
};
