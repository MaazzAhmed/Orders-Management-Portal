use App\Models\OrderChat;
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('order_chats', function (Blueprint $table) {
            $table->foreignId('reply_to_id')
                ->nullable()
                ->after('sender_id')
                ->constrained('order_chats')
                ->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::table('order_chats', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\OrderChat::class, 'reply_to_id');
            $table->dropColumn('reply_to_id');
        });
    }
};
