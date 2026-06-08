<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Config;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (\Illuminate\Support\Facades\Schema::hasTable('system_settings')) {
            $settings = SystemSetting::pluck('value', 'key')->toArray();

            Config::set('app.name', $settings['app_name'] ?? config('app.name'));
            Config::set('app.url', $settings['app_url'] ?? config('app.url'));
            Config::set('app.timezone', $settings['app_timezone'] ?? config('app.timezone'));

            Config::set('mail.mailers.smtp.host', $settings['mail_host'] ?? config('mail.mailers.smtp.host'));
            Config::set('mail.mailers.smtp.port', $settings['mail_port'] ?? config('mail.mailers.smtp.port'));
            Config::set('mail.mailers.smtp.username', $settings['mail_username'] ?? config('mail.mailers.smtp.username'));
            Config::set('mail.from.address', $settings['mail_from_address'] ?? config('mail.from.address'));
            Config::set('mail.from.name', $settings['mail_from_name'] ?? config('mail.from.name'));

            if (!empty($settings['mail_encryption']) && $settings['mail_encryption'] !== 'null') {
                Config::set('mail.mailers.smtp.encryption', $settings['mail_encryption']);
            } else {
                Config::set('mail.mailers.smtp.encryption', null);
            }

            Config::set('session.driver', $settings['session_driver'] ?? config('session.driver'));
            Config::set('session.lifetime', $settings['session_lifetime'] ?? config('session.lifetime'));

            Config::set('cache.default', $settings['cache_store'] ?? config('cache.default'));
            Config::set('queue.default', $settings['queue_connection'] ?? config('queue.default'));

            Config::set('filesystems.disks.google.root_folder_id', $settings['google_drive_root_folder_id'] ?? env('GOOGLE_DRIVE_ROOT_FOLDER_ID'));
        }
    }
}
