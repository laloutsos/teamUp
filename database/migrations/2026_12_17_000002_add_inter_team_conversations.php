<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_chat_pairs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('first_team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('second_team_id')->constrained('teams')->cascadeOnDelete();
            $table->unique(['first_team_id', 'second_team_id']);
            $table->index('second_team_id');
            $table->timestamps();
        });

        Schema::create('team_chat_pair_reads', function (Blueprint $table) {
            $table->foreignId('team_chat_pair_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('last_read_id');
            $table->primary(['team_chat_pair_id', 'user_id']);
            $table->index('user_id');
        });

        Schema::table('chat_messages', function (Blueprint $table) {
            $table->foreignId('team_chat_pair_id')->nullable()->constrained()->cascadeOnDelete();
            $table->index(['team_chat_pair_id', 'id']);
        });
    }

    public function down(): void
    {
        if (DB::table('chat_messages')->whereNotNull('team_chat_pair_id')->exists()) {
            throw new RuntimeException('Inter-team messages must be archived before rolling back.');
        }

        Schema::table('chat_messages', function (Blueprint $table) {
            $table->dropIndex(['team_chat_pair_id', 'id']);
            $table->dropConstrainedForeignId('team_chat_pair_id');
        });
        Schema::dropIfExists('team_chat_pair_reads');
        Schema::dropIfExists('team_chat_pairs');
    }
};
