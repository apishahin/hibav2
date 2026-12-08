<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ধাপ A5 — a real record of what a steward did.
 *
 * Until now the "Audit trail" screen was derived from two side effects: an `admin_settings` row
 * keeps `updated_by`, and a resolved abuse report keeps `handled_by`. That covered exactly two
 * of the forty-four things a steward can do. Suspending an account, approving a listing, editing
 * a hub, deleting a campaign, revoking an API token — none of it left any trace, so the answer
 * to "who did this?" was "we don't know".
 *
 * This table is append-only in intent (nothing in the app updates or deletes a row) and stores
 * both *what changed* and *how it looked before*, because "listing approved" is not enough when
 * the question is usually "what did it say before someone changed it?".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_events', function (Blueprint $table) {
            $table->id();

            // Who. Nullable on purpose: a scheduled command has no user, and an event with no
            // actor is still worth keeping ("the chase ran at 03:15").
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('actor_name')->nullable();     // kept even if the account is deleted
            $table->string('actor_role')->nullable();

            // What. `action` is a short machine word (suspend, approve, update), `subject_type`
            // the model class in lower case, `subject_id` its key, `subject_label` what a person
            // would call it — so the screen does not have to re-load deleted rows to say what it
            // was.
            $table->string('action', 40);
            $table->string('subject_type', 60)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('subject_label')->nullable();

            // How it looked before and after: only the attributes that changed, so a settings
            // save does not store the whole table and a role change stores one word.
            $table->json('changes')->nullable();

            // Where it came from — the honest answer to "was this a person or a script?".
            $table->string('route', 120)->nullable();
            $table->string('ip', 45)->nullable();

            $table->timestamp('created_at')->nullable();

            $table->index(['created_at']);
            $table->index(['subject_type', 'subject_id']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_events');
    }
};
