<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_chat_notifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_chat_id')
                ->constrained('order_chats')
                ->cascadeOnDelete();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('sender_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('receiver_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->boolean('is_seen')->default(false);
            $table->timestamp('seen_at')->nullable();

            $table->timestamps();

            $table->unique(['order_chat_id', 'receiver_id']);
            $table->index(['order_id', 'receiver_id', 'is_seen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_chat_notifications');
    }
};
