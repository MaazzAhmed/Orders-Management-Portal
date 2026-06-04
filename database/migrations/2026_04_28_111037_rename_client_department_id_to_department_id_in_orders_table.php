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
            if (Schema::hasColumn('orders', 'client_department_id')) {
                $table->dropForeign(['client_department_id']);
                $table->renameColumn('client_department_id', 'department_id');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'department_id')) {
                $table->foreign('department_id')
                    ->references('id')
                    ->on('departments')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'department_id')) {
                $table->dropForeign(['department_id']);
                $table->renameColumn('department_id', 'client_department_id');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'client_department_id')) {
                $table->foreign('client_department_id')
                    ->references('id')
                    ->on('departments')
                    ->nullOnDelete();
            }
        });
    }

};
