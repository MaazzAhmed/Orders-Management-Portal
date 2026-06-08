<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $settings = [
            [
                'key' => 'app_name',
                'value' => env('APP_NAME', 'MMECloud'),
                'type' => 'text',
            ],
            [
                'key' => 'app_url',
                'value' => env('APP_URL', 'http://localhost'),
                'type' => 'text',
            ],
            [
                'key' => 'app_timezone',
                'value' => env('APP_TIMEZONE', 'Asia/Karachi'),
                'type' => 'select',
            ],
            [
                'key' => 'mail_host',
                'value' => env('MAIL_HOST'),
                'type' => 'text',
            ],
            [
                'key' => 'mail_port',
                'value' => env('MAIL_PORT', 465),
                'type' => 'number',
            ],
            [
                'key' => 'mail_username',
                'value' => env('MAIL_USERNAME'),
                'type' => 'text',
            ],
            [
                'key' => 'mail_from_address',
                'value' => env('MAIL_FROM_ADDRESS'),
                'type' => 'email',
            ],
            [
                'key' => 'mail_from_name',
                'value' => env('MAIL_FROM_NAME', env('APP_NAME')),
                'type' => 'text',
            ],
            [
                'key' => 'mail_encryption',
                'value' => env('MAIL_ENCRYPTION', 'ssl'),
                'type' => 'select',
            ],
            [
                'key' => 'session_driver',
                'value' => env('SESSION_DRIVER', 'database'),
                'type' => 'select',
            ],
            [
                'key' => 'session_lifetime',
                'value' => env('SESSION_LIFETIME', 120),
                'type' => 'number',
            ],
            [
                'key' => 'cache_store',
                'value' => env('CACHE_STORE', 'database'),
                'type' => 'select',
            ],
            [
                'key' => 'queue_connection',
                'value' => env('QUEUE_CONNECTION', 'sync'),
                'type' => 'select',
            ],
            [
                'key' => 'google_drive_root_folder_id',
                'value' => env('GOOGLE_DRIVE_ROOT_FOLDER_ID'),
                'type' => 'text',
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
