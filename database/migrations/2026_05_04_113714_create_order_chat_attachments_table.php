<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_chat_attachments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_chat_id')
                ->constrained('order_chats')
                ->cascadeOnDelete();

            $table->string('file_name');
            $table->string('file_name_user')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('file_url')->nullable();
            $table->string('file_path')->nullable();
            $table->string('drive_file_id')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_chat_attachments');
    }
};
