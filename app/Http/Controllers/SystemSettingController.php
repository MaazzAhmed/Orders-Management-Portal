<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;

class SystemSettingController extends Controller
{
    public function edit()
    {
        $settings = SystemSetting::pluck('value', 'key')->toArray();

        return view('system-settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:100'],
            'app_url' => ['required', 'url', 'max:255'],
            'app_timezone' => ['required', 'string', 'max:100'],

            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'numeric'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_from_address' => ['nullable', 'email', 'max:255'],
            'mail_from_name' => ['nullable', 'string', 'max:255'],
            'mail_encryption' => ['nullable', 'in:ssl,tls,null'],

            'session_driver' => ['required', 'in:file,database,cookie,redis'],
            'session_lifetime' => ['required', 'integer', 'min:1', 'max:10080'],

            'cache_store' => ['required', 'in:file,database,redis,array'],
            'queue_connection' => ['required', 'in:sync,database,redis'],

            'google_drive_root_folder_id' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            if ($key === 'mail_password' && blank($value)) {
                continue;
            }

            SystemSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'type' => $this->settingType($key),
                ]
            );
        }

        /*
         | Optional: .env bhi update karwana ho to ye safe selected keys update karega.
         | Sensitive empty passwords overwrite nahi honge.
         */
        $envUpdates = [
            'APP_NAME' => $validated['app_name'],
            'APP_URL' => $validated['app_url'],
            'APP_TIMEZONE' => $validated['app_timezone'],

            'MAIL_HOST' => $validated['mail_host'] ?? '',
            'MAIL_PORT' => $validated['mail_port'] ?? '',
            'MAIL_USERNAME' => $validated['mail_username'] ?? '',
            'MAIL_FROM_ADDRESS' => $validated['mail_from_address'] ?? '',
            'MAIL_FROM_NAME' => $validated['mail_from_name'] ?? '',
            'MAIL_ENCRYPTION' => $validated['mail_encryption'] ?? '',

            'SESSION_DRIVER' => $validated['session_driver'],
            'SESSION_LIFETIME' => $validated['session_lifetime'],

            'CACHE_STORE' => $validated['cache_store'],
            'QUEUE_CONNECTION' => $validated['queue_connection'],

            'GOOGLE_DRIVE_ROOT_FOLDER_ID' => $validated['google_drive_root_folder_id'] ?? '',
        ];

        if (!blank($request->mail_password)) {
            $envUpdates['MAIL_PASSWORD'] = $request->mail_password;
        }


        $envChanged = $this->updateEnvFile($envUpdates);

        Config::set('app.name', $validated['app_name']);
        Config::set('app.url', $validated['app_url']);
        Config::set('app.timezone', $validated['app_timezone']);

        if (!blank($request->mail_password)) {
            Config::set('mail.mailers.smtp.password', $request->mail_password);
        }

        
        if ($envChanged) {
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
        }

        return back()->with('success', 'System settings updated successfully.');
    }

    private function settingType(string $key): string
    {
        return match ($key) {
            'mail_port', 'session_lifetime' => 'number',
            'mail_from_address' => 'email',
            'app_timezone',
            'mail_encryption',
            'session_driver',
            'cache_store',
            'queue_connection' => 'select',
            default => 'text',
        };
    }

    private function updateEnvFile(array $data): bool
    {
        $envPath = base_path('.env');

        if (!file_exists($envPath) || !is_writable($envPath)) {
            return false;
        }

        $envLines = file($envPath, FILE_IGNORE_NEW_LINES);
        $changed = false;

        foreach ($data as $key => $value) {
            $formattedValue = $this->formatEnvValue($value);
            $newLine = $key . '=' . $formattedValue;

            $found = false;

            foreach ($envLines as $index => $line) {
                if (Str::startsWith($line, $key . '=')) {
                    $found = true;

                    // Same value hai to line ko touch mat karo
                    if ($envLines[$index] !== $newLine) {
                        $envLines[$index] = $newLine;
                        $changed = true;
                    }

                    break;
                }
            }

            if (!$found) {
                $envLines[] = $newLine;
                $changed = true;
            }
        }

        if ($changed) {
            file_put_contents($envPath, implode(PHP_EOL, $envLines) . PHP_EOL, LOCK_EX);
        }

        return $changed;
    }

    private function formatEnvValue($value): string
    {
        if ($value === null) {
            return 'null';
        }

        $value = trim((string) $value);

        if ($value === '') {
            return '""';
        }

        if (strtolower($value) === 'null') {
            return 'null';
        }

        $value = str_replace('\\', '\\\\', $value);
        $value = str_replace('"', '\"', $value);

        return '"' . $value . '"';
    }
}
