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
        Schema::table('orders', function (Blueprint $table) {
            $table->index('order_id');
            $table->index('status');
            $table->index('created_at');
            $table->index('department_id');
            $table->index(['status', 'created_at']);
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['order_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['department_id']);
            $table->dropIndex(['status', 'created_at']);
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->dropIndex(['name']);
        });
    }
};
