<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sanctum's own table, plus the two columns a member's phone actually needs.
     *
     * `abilities` is Sanctum's scope list ('member:*' here). `name` is the device label the
     * app sends ("Samsung A54 · Flutter"), so the member can see and revoke one device without
     * touching the others. `revoked_at` is separate from `expires_at` because "I signed out on
     * that phone" and "this token has aged out" are different facts, and the profile screen
     * has to tell them apart.
     */
    public function up(): void
    {
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};
