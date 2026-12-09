<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ধাপ A5 — announcements, and the two side tables that make their promises real.
 *
 * Three tables, not one, and the reason is the same one A6 used for drafts: a counter column is a
 * single number to trust, while events can be re-counted, broken down, and audited. Dismissals are
 * separate again because they are per-visitor facts and most visitors are guests.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);                  // what the steward calls it, never shown
            $table->boolean('is_active')->default(false);
            $table->string('kind', 16)->default('modal');  // modal | banner | sheet | toast
            $table->smallInteger('priority')->default(0);  // higher wins when two are eligible

            $table->string('title_bn', 160)->nullable();
            $table->string('title_en', 160)->nullable();
            $table->text('body_bn')->nullable();
            $table->text('body_en')->nullable();
            $table->string('image', 120)->nullable();

            $table->string('primary_label_bn', 60)->nullable();
            $table->string('primary_label_en', 60)->nullable();
            $table->string('primary_route', 120)->nullable();
            $table->string('secondary_label_bn', 60)->nullable();
            $table->string('secondary_label_en', 60)->nullable();
            $table->string('secondary_route', 120)->nullable();
            $table->string('dismiss_label_bn', 60)->nullable();
            $table->string('dismiss_label_en', 60)->nullable();

            $table->string('audience', 16)->default('everyone');
            $table->json('pages_on')->nullable();         // [] = everywhere (except NEVER_ON)
            $table->json('pages_off')->nullable();

            $table->boolean('first_visit_only')->default(false);
            $table->unsignedSmallInteger('delay_seconds')->default(0);
            $table->unsignedTinyInteger('scroll_percent')->default(0);
            $table->unsignedSmallInteger('frequency_hours')->default(0); // 0 = no cap
            $table->unsignedSmallInteger('max_views')->nullable();       // null = no cap
            $table->boolean('once_per_session')->default(false);

            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'starts_at', 'ends_at']);
        });

        Schema::create('announcement_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('announcement_id')->constrained()->cascadeOnDelete();
            $table->string('type', 16);                   // impression | click | dismiss
            $table->string('token', 64);                  // salted hash of user id, or of the visitor cookie
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('path', 200)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['announcement_id', 'type', 'token']);
            $table->index(['token', 'type']);
        });

        Schema::create('announcement_dismissals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('announcement_id')->constrained()->cascadeOnDelete();
            $table->string('token', 64);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->nullable();

            $table->unique(['announcement_id', 'token']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_dismissals');
        Schema::dropIfExists('announcement_events');
        Schema::dropIfExists('announcements');
    }
};
