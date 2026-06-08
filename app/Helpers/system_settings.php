<?php

use App\Models\SystemSetting;

if (!function_exists('system_setting')) {
    function system_setting(string $key, mixed $default = null): mixed
    {
        static $settings = null;

        if ($settings === null) {
            $settings = SystemSetting::pluck('value', 'key')->toArray();
        }

        return $settings[$key] ?? $default;
    }
}
