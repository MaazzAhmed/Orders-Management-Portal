<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Sequential order ID: #00001, #00002, #00003 ...
            $table->string('order_id', 20)->nullable()->unique()->after('id');
        });

        // // Agar pehle se koi orders hain toh unhe bhi sequential ID assign karo
        // $orders = DB::table('orders')->orderBy('id')->get();
        // $counter = 1;
        // foreach ($orders as $order) {
        //     $orderId = '#' . str_pad($counter, 5, '0', STR_PAD_LEFT);
        //     DB::table('orders')->where('id', $order->id)->update(['order_id' => $orderId]);
        //     $counter++;
        // }

        // Ab not nullable kar do
        // Schema::table('orders', function (Blueprint $table) {
        //     $table->string('order_id', 20)->nullable(false)->change();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('order_id');
        });
    }
};
