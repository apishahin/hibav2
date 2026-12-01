<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The handover desk (manage_requests_claims_handovers_hiba) needs the giver's
 * two decisions — approved / declined — in addition to the original
 * pending / accepted / withdrawn set. `status` is a plain string column, so no
 * schema change is required; this migration only documents the value set and
 * normalises the one legacy value that overlaps.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('requests')->where('status', 'accepted')->update(['status' => 'approved']);
    }

    public function down(): void
    {
        DB::table('requests')->where('status', 'approved')->update(['status' => 'accepted']);
    }
};
