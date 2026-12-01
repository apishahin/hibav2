<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('giver_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recipient_id')->constrained('users')->cascadeOnDelete();
            // handover_live | request_pending | completed
            $table->string('status')->default('request_pending');
            $table->string('status_label')->nullable();   // "Handover Live • 5:30 PM"
            $table->string('snippet')->nullable();        // last-message preview on the list
            $table->string('meetup_label')->nullable();   // Rabindra Sarobar Main Gate
            $table->string('meetup_detail')->nullable();  // Open, well-lit public spot • 0.6 km away
            $table->dateTime('meetup_at')->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->unsignedInteger('unread_giver')->default(0);
            $table->unsignedInteger('unread_recipient')->default(0);
            $table->timestamps();

            $table->unique(['listing_id', 'giver_id', 'recipient_id']);
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->string('kind')->default('text');   // text | quick_reply | system
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('hiba_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // handover | request | dua | local_need | chat
            $table->string('type')->default('handover');
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('icon')->default('notifications');
            $table->foreignId('listing_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action_label')->nullable();
            $table->string('action_url')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hiba_notifications');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
