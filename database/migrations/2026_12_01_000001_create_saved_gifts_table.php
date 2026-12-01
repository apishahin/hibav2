<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Saved gifts" (saved_gifts_bookmarks_saved_hiba).
 *
 * The design is a private, per-member bookmark list ("১০০% ব্যক্তিগত তালিকা").
 * There is no bookmark table in the original schema, so this adds the smallest
 * one that satisfies the screen: who saved which listing, and when.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saved_gifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->boolean('alerts_enabled')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'listing_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_gifts');
    }
};
