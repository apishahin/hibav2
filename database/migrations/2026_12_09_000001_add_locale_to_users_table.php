<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ধাপ O — a member's language, kept with the member.
 *
 * The site already had a language switch in the header, but it only wrote a string into the
 * session: sign out, or open the site on a phone, and the choice was gone. With Bangla now
 * carried through the interface (not only in captions), the preference belongs on the row.
 *
 * `locale` is nullable on purpose. Null means "follow whatever the steward set as the platform
 * default", so a future change to that default still reaches members who never chose — only an
 * explicit choice is sticky.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'locale')) {
                $table->string('locale', 5)->nullable()->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'locale')) {
                $table->dropColumn('locale');
            }
        });
    }
};
