<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('game_listings', function (Blueprint $table) {
            $table->timestamp('starts_at')->nullable();
            $table->unsignedSmallInteger('player_slots')->nullable();
            $table->boolean('instant_booking')->default(false);
            $table->boolean('auto_title')->default(false);
            $table->string('skill_level')->nullable();
        });

        Schema::table('applicants', function (Blueprint $table) {
            $table->timestamp('accepted_at')->nullable();
            $table->index(['game_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropIndex(['game_id', 'user_id']);
            $table->dropColumn('accepted_at');
        });

        Schema::table('game_listings', function (Blueprint $table) {
            $table->dropColumn(['starts_at', 'player_slots', 'instant_booking', 'auto_title', 'skill_level']);
        });
    }
};
