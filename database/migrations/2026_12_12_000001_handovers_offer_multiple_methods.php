<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ধাপ A3 — the donor offers several ways to hand over; the recipient picks one.
 *
 * Until now `handovers.method` held a single value, written by the donor at planning time. That
 * forced a decision the donor is not in a position to make: someone who can meet on Saturday *or*
 * leave it at the hub had to guess which one the recipient could manage, and if they guessed
 * wrong the arrangement died at the deadline and the gift went back on the list.
 *
 * So the column becomes two:
 *
 *   · `handover_methods` — the offers. One or more, the donor's gift to the recipient.
 *   · `method`          — the promise. Exactly one, filled the moment the recipient chooses.
 *
 * Until that choice exists the arrangement has no meeting place, so `method` is NULL *by design*
 * — an honest "not settled yet" rather than a default the app invented. Every reader that needs a
 * single method asks `chosenMethod()`, which never invents one.
 *
 * Existing rows are backfilled: whatever each one had chosen becomes its single offer, already
 * settled. Nothing about a planned handover changes behaviour after this migration.
 *
 * ---------------------------------------------------------------- a wrong turn, kept as a note
 *
 * While building this I believed `->change()` had silently dropped the four columns step C added
 * (`note`, `deadline_at`, `reschedule_count`, `reminded_at`) and wrote a hand-rolled table rebuild
 * to avoid it. That belief was wrong: the database I tested on was an old clone from before step C,
 * so those columns had never existed there. Laravel 12's SQLite grammar reads the real table and
 * keeps every column, foreign key and index; the plain `->change()` below is correct on both
 * SQLite and MariaDB. Two tests in HandoverMethodChoiceTest now assert the invariant directly, so
 * the next person does not have to trust either story.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('handovers', function (Blueprint $table) {
            // The offers, as a list of method keys from HandoverPolicy::METHODS.
            $table->json('handover_methods')->nullable()->after('method');
            // When the recipient settled it — a fact worth keeping, and the only place to see
            // whether a choice was made late or on the spot.
            $table->dateTime('method_chosen_at')->nullable()->after('handover_methods');
        });

        // The single choice becomes optional — NULL means "waiting on the recipient".
        Schema::table('handovers', function (Blueprint $table) {
            $table->string('method')->nullable()->default(null)->change();
        });

        // An existing row keeps the method it already agreed on, as a one-item offer.
        DB::table('handovers')->whereNotNull('method')->orderBy('id')->each(function ($row) {
            DB::table('handovers')->where('id', $row->id)->update([
                'handover_methods' => json_encode([$row->method], JSON_UNESCAPED_UNICODE),
            ]);
        });
    }

    public function down(): void
    {
        // Rows that never had a method chosen cannot keep a NULL in the old column, so they get
        // the platform default back — the pre-A3 behaviour, restored exactly.
        DB::table('handovers')->whereNull('method')->update(['method' => 'hub']);

        Schema::table('handovers', function (Blueprint $table) {
            $table->string('method')->nullable(false)->default('hub')->change();
        });

        Schema::table('handovers', function (Blueprint $table) {
            $table->dropColumn(['handover_methods', 'method_chosen_at']);
        });
    }
};
