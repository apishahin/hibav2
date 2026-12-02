<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * v2 screen 51 (API অ্যাক্সেস ও টোকেন).
 *
 * A token is issued once and only its SHA-256 hash is stored, so a database read
 * can never recover a usable token. `prefix` is the only part that stays
 * readable — it is what the list screen shows so a steward can tell two tokens
 * apart. Revoking keeps the row (an audit needs the history) and stamps
 * revoked_at, which the API middleware rejects immediately.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('prefix', 12)->index();
            $table->string('token_hash', 64)->unique();
            $table->json('abilities');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->string('revoked_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_tokens');
    }
};
