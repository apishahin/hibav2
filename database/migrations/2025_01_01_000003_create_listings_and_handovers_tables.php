<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // hb-842-910 for WhatsApp direct claim
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('safe_hub_id')->nullable()->constrained('safe_hubs')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();      // Bengali description
            $table->string('category');                   // winter_warmth, books_study, kids_baby ...
            $table->string('condition');                  // like_new, gently_used, needs_tlc
            $table->json('photo_paths');
            $table->string('claim_status')->default('available'); // available, claimed, completed, cancelled
            $table->decimal('item_weight_kg', 6, 2)->default(1.0);
            $table->timestamps();

            // Fields the existing discovery card / filters already display
            $table->string('area')->nullable();                    // Mirpur 10
            $table->string('area_key')->nullable();                // mirpur (matches the UI area <select> values)
            $table->decimal('distance_km', 5, 2)->default(0);      // 1.2 km away
            $table->string('handover_mode')->default('pickup');    // pickup, courier
            $table->string('badge_primary')->nullable();           // 100% FREE GIFT
            $table->string('badge_secondary')->nullable();         // Urgent Seasonal / Education First
            $table->string('badge_secondary_tone')->default('secondary'); // secondary|primary
            $table->string('badge_secondary_icon')->nullable();    // dot marker for "Urgent Seasonal"
            $table->boolean('is_urgent')->default(false);
            $table->unsignedInteger('duas_count')->default(0);
            $table->integer('sort_weight')->default(0);
            $table->timestamp('published_at')->nullable();
        });

        Schema::create('handovers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained('listings')->cascadeOnDelete();
            $table->foreignId('donor_id')->constrained('users');
            $table->foreignId('recipient_id')->nullable()->constrained('users');
            $table->foreignId('mediator_id')->nullable()->constrained('users');
            $table->foreignId('safe_hub_id')->constrained('safe_hubs');
            $table->string('micro_spot_decal')->default('#04'); // Table #4 Rain Canopy
            $table->dateTime('scheduled_at');
            $table->string('verification_pin', 6);              // 724916
            $table->string('qr_auth_token', 64)->unique();      // Offline SHA-256 match token
            $table->string('status')->default('scheduled');     // scheduled, in_progress, verified, cancelled
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('gratitude_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('handover_id')->nullable()->constrained('handovers')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users');
            $table->foreignId('recipient_id')->constrained('users');
            $table->text('note_text');
            $table->string('kindness_token')->default('beli_garland'); // beli_garland, chai_cup, green_sprout
            $table->string('voice_dua_url')->nullable();
            $table->boolean('is_public')->default(true);
            $table->timestamps();

            // Required by the stories / gratitude wall screens
            $table->string('author_initial')->nullable();
            $table->string('credit_line')->nullable();   // "Received Classroom Supplies from Zulfiqar A."
            $table->unsignedTinyInteger('stars')->default(5);
            $table->string('kindness_label')->nullable(); // Beli Garland, Chai Cup, Green Sprout
            $table->string('avatar_tone')->default('primary'); // circle colour: primary | secondary
        });

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('eyebrow');                 // Urgent Winter Aid
            $table->string('eyebrow_bn');
            $table->string('title');
            $table->text('summary');
            $table->string('cta_label');
            $table->string('icon')->default('ac_unit');
            $table->string('tone')->default('winter');  // drives card accents
            $table->unsignedInteger('goal_count')->default(0);
            $table->unsignedInteger('raised_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
        Schema::dropIfExists('gratitude_notes');
        Schema::dropIfExists('handovers');
        Schema::dropIfExists('listings');
    }
};
