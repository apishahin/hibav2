<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ধাপ A6 — a draft is a row, not a browser tab.
 *
 * The form's "Save Draft" button did not save anything: it ran an alert that said drafts are not
 * stored in this build. Someone who typed a title, a description and picked a hub on a phone, then
 * lost the tab, lost all of it.
 *
 * A draft is kept in its own table rather than as an unpublished `listings` row, deliberately:
 *
 *   · a draft has not been validated, so it may be missing title, category or hub — columns the
 *     listings table requires for every real gift;
 *   · a half-written listing in `listings` would appear in counts, exports and the steward queue
 *     unless every one of those learned to exclude it. A separate table cannot leak.
 *
 * One draft per member (unique user_id): the form asks "continue where you left off", and two
 * half-finished gifts is a question nobody wants to answer.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listing_drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            // The form's own field names and values — nothing here is trusted on the way out.
            $table->json('payload');
            $table->unsignedTinyInteger('step')->default(1);   // which step they were on
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listing_drafts');
    }
};
