<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Every login can cost an SMS/OTP, so a member should never be signed out just
 * because they were away. The user row now remembers whether they asked to stay
 * signed in, and the login form preselects it.
 *
 * Laravel's own `remember` token still works when the box is ticked; when it is
 * not, the session lifetime policy (8 hours, refreshed on activity) applies.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'stay_signed_in')) {
                $table->boolean('stay_signed_in')->default(true)->after('suspended_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('stay_signed_in');
        });
    }
};
