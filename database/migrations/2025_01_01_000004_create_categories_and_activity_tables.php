<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();   // winter_warmth
            $table->string('label');            // ❄️ Winter Warmth
            $table->string('label_bn')->nullable();
            $table->string('glyph')->nullable();// emoji shown on the pill
            $table->unsignedInteger('display_count')->default(0); // 342
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->text('message')->nullable();
            $table->string('status')->default('pending'); // pending, accepted, declined, withdrawn
            $table->timestamps();
            $table->unique(['listing_id', 'requester_id']);
        });

        Schema::create('impact_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();     // gifts_shared
            $table->string('label');             // Free Gifts Shared
            $table->string('value');             // 18,420+
            $table->string('caption_bn');        // ১৮,৪২০+ সফল উপহার স্থানান্তর
            $table->string('icon')->default('inventory_2');
            $table->string('tone')->default('primary');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impact_metrics');
        Schema::dropIfExists('requests');
        Schema::dropIfExists('categories');
    }
};
