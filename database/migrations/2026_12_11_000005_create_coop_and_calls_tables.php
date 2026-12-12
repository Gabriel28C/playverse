<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coop_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('host_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('game_id')->constrained()->restrictOnDelete();
            $table->string('title', 120);
            $table->text('description');
            $table->string('platform', 30);
            $table->string('skill_level', 20)->default('casual');
            $table->timestamp('scheduled_at');
            $table->unsignedSmallInteger('max_players')->default(4);
            $table->boolean('voice_chat')->default(true);
            $table->string('room')->unique();
            $table->string('status', 20)->default('open');
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['scheduled_at', 'status']);
        });

        Schema::create('coop_session_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coop_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();

            $table->unique(['coop_session_id', 'user_id']);
        });

        Schema::create('calls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caller_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recipient_id')->constrained('users')->cascadeOnDelete();
            $table->string('room')->unique();
            $table->string('status', 20)->default('ringing');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();

            $table->index(['recipient_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calls');
        Schema::dropIfExists('coop_session_members');
        Schema::dropIfExists('coop_sessions');
    }
};
