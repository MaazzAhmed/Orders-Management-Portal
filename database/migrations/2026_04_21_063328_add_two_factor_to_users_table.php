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
            // Sirf Google ka secret — permanent store hoga
            $table->string('google2fa_secret')->nullable()->after('last_login_ip');
            // Google setup hua ya nahi
            $table->boolean('google2fa_confirmed')->default(false)->after('google2fa_secret');
            // Email OTP — temporary, har baar naya
            $table->string('two_factor_code', 6)->nullable()->after('google2fa_confirmed');
            $table->timestamp('two_factor_expires_at')->nullable()->after('two_factor_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'google2fa_secret',
                'google2fa_confirmed',
                'two_factor_code',
                'two_factor_expires_at',
            ]);

        });
    }
};
