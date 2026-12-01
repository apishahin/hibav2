<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('ward_id')->nullable()->constrained('wards')->nullOnDelete();
            $table->string('phone_proxy_token')->unique()->nullable(); // Masked phone proxy (0 phone exposed)
            $table->unsignedInteger('karma_points')->default(0);        // 445 Karma
            $table->unsignedInteger('xp_points')->default(0);           // 85 / 100 XP
            $table->string('civic_tier')->default('Silver');            // Bronze, Silver, Gold, Platinum
            $table->unsignedTinyInteger('dignity_score')->default(100); // 100% Dignified
            $table->unsignedInteger('gifts_given_count')->default(0);
            $table->unsignedInteger('duas_received_count')->default(0);
            $table->decimal('waste_diverted_kg', 8, 2)->default(0.00);  // 19.5 kg
            $table->boolean('is_active_mediator')->default(false);
            $table->string('mediator_license_id')->nullable();          // HIB-MED-2024-DH15
            $table->timestamp('mediator_verified_at')->nullable();

            // Presentation / authorisation fields required by the existing UI
            $table->string('role')->default('member');                  // member, steward, admin (super_admin)
            $table->string('avatar_initial')->nullable();               // Bangla glyph used in avatar circles
            $table->string('area')->nullable();                         // Mirpur 10, Dhanmondi 27 ...
            $table->string('phone')->nullable();                        // private, never rendered publicly
            $table->text('bio')->nullable();
            $table->string('trust_label')->nullable();                  // "Top Giver ⭐ • 42 shared"
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['ward_id']);
            $table->dropColumn([
                'ward_id', 'phone_proxy_token', 'karma_points', 'xp_points',
                'civic_tier', 'dignity_score', 'gifts_given_count', 'duas_received_count',
                'waste_diverted_kg', 'is_active_mediator', 'mediator_license_id', 'mediator_verified_at',
                'role', 'avatar_initial', 'area', 'phone', 'bio', 'trust_label',
            ]);
        });
    }
};
