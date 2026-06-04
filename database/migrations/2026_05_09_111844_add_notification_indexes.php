<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::table('order_chat_notifications', function (Blueprint $table) {
        $table->index(['receiver_id', 'is_seen', 'created_at'], 'chat_notify_receiver_seen_created_idx');
    });

    Schema::table('notifications', function (Blueprint $table) {
        $table->index(['notifiable_type', 'notifiable_id', 'read_at', 'created_at'], 'notifications_user_read_created_idx');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_chat_notifications', function (Blueprint $table) {
        $table->dropIndex('chat_notify_receiver_seen_created_idx');
    });

    Schema::table('notifications', function (Blueprint $table) {
        $table->dropIndex('notifications_user_read_created_idx');
    });

    }
};
