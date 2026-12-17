<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->foreignId('receiver_id')->nullable()->change();
            $table->foreignId('team_id')->nullable()->constrained()->cascadeOnDelete();
            $table->timestamp('read_at')->nullable();
            $table->uuid('client_token')->nullable();
            $table->unique(['sender_id', 'client_token']);
            $table->index(['sender_id', 'receiver_id', 'id']);
            $table->index(['receiver_id', 'sender_id', 'id']);
            $table->index(['team_id', 'id']);
        });

        Schema::table('team_memberships', function (Blueprint $table) {
            $table->unsignedBigInteger('chat_last_read_id')->default(0);
        });
    }

    public function down(): void
    {
        if (DB::table('chat_messages')->whereNotNull('team_id')->exists()) {
            throw new RuntimeException('Team chat messages must be archived before rolling back.');
        }

        Schema::table('team_memberships', function (Blueprint $table) {
            $table->dropColumn('chat_last_read_id');
        });

        Schema::table('chat_messages', function (Blueprint $table) {
            $table->dropIndex(['sender_id', 'receiver_id', 'id']);
            $table->dropIndex(['receiver_id', 'sender_id', 'id']);
            $table->dropIndex(['team_id', 'id']);
            $table->dropUnique(['sender_id', 'client_token']);
            $table->dropConstrainedForeignId('team_id');
            $table->dropColumn(['read_at', 'client_token']);
            $table->foreignId('receiver_id')->change();
        });
    }
};
