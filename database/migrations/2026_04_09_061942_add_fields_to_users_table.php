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
        Schema::table('users', function (Blueprint $table) {
                    $table->string('username')->unique()->nullable()->after('name');
        $table->foreignId('department_id')
              ->nullable()
              ->after('username')
              ->constrained('departments')
              ->nullOnDelete();
        $table->string('phone_number')->nullable()->after('department_id');
        $table->string('level')->nullable()->after('phone_number');
        $table->string('client_company')->nullable()->after('level');
        $table->enum('status', ['active', 'inactive', 'suspend'])
              ->default('active')->after('client_company');
        $table->enum('gender', ['Male', 'Female'])->nullable()->after('status');
        $table->text('bio')->nullable()->after('gender');
        $table->string('profile_image')->nullable()->after('bio');
        $table->timestamp('last_login_at')->nullable()->after('profile_image');
        $table->string('last_login_ip')->nullable()->after('last_login_at');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
                    $table->dropForeign(['department_id']);
        $table->dropColumn([
            'username', 'department_id', 'phone_number',
            'level', 'client_company', 'status', 'gender',
            'bio', 'profile_image', 'last_login_at', 'last_login_ip',
        ]);

        });
    }
};
