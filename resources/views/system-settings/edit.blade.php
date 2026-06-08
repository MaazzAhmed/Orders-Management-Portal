@extends('layouts.master_layout')
@section('title', 'System Settings')

@section('content')
    <style>
        .settings-card {
            border-radius: 14px;
            border: 1px solid #eef0f4;
            background: #fff;
        }

        .settings-section-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #111827;
        }

        .settings-section-desc {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .setting-label {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 8px;
        }

        .setting-help {
            font-size: 12px;
            color: #6b7280;
            margin-top: 6px;
        }

        .settings-warning {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #9a3412;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 14px;
            margin-bottom: 20px;
        }
    </style>

    <div class="main-content-container overflow-hidden">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            @include('layouts.breadcrumbs')

            <div>
                <button type="submit" form="systemSettingsForm" class="btn btn-primary text-white">
                    Save Settings
                </button>
            </div>
        </div>

        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        position: "top-end",
                        icon: "success",
                        title: @json(session('success')),
                        showConfirmButton: false,
                        timer: 2200,
                        toast: true
                    });
                });
            </script>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="systemSettingsForm" action="{{ route('system-settings.update') }}" method="POST">
            @csrf

            <div class="settings-warning">
                <strong>Important:</strong>
                APP_KEY, database username/password, AWS secret keys, and other sensitive server keys should not be edited
                from this panel.
            </div>

            <div class="row">
                {{-- App Settings --}}
                <div class="col-lg-12">
                    <div class="card settings-card p-20 mb-4">
                        <h3 class="settings-section-title">Application Settings</h3>
                        <p class="settings-section-desc">
                            Manage basic application name, URL, and timezone.
                        </p>

                        <div class="row">
                            <div class="col-lg-4 mb-20">
                                <label class="setting-label">App Name</label>
                                <input type="text" name="app_name" class="form-control"
                                    value="{{ old('app_name', $settings['app_name'] ?? config('app.name')) }}" required>
                                <div class="setting-help">Example: MMECloud</div>
                            </div>

                            <div class="col-lg-4 mb-20">
                                <label class="setting-label">App URL</label>
                                <input type="url" name="app_url" class="form-control"
                                    value="{{ old('app_url', $settings['app_url'] ?? config('app.url')) }}" required>
                                <div class="setting-help">Example: https://yourdomain.com</div>
                            </div>

                            <div class="col-lg-4 mb-20">
                                <label class="setting-label">Timezone</label>
                                <select name="app_timezone" class="form-control form-select" required>
                                    @php
                                        $selectedTimezone = old(
                                            'app_timezone',
                                            $settings['app_timezone'] ?? config('app.timezone'),
                                        );
                                        $timezones = [
                                            'Asia/Karachi',
                                            'UTC',
                                            'Europe/London',
                                            'America/New_York',
                                            'Australia/Sydney',
                                            'Asia/Dubai',
                                        ];
                                    @endphp

                                    @foreach ($timezones as $timezone)
                                        <option value="{{ $timezone }}"
                                            {{ $selectedTimezone === $timezone ? 'selected' : '' }}>
                                            {{ $timezone }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="setting-help">Your current timezone should be Asia/Karachi.</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Mail Settings --}}
                <div class="col-lg-12">
                    <div class="card settings-card p-20 mb-4">
                        <h3 class="settings-section-title">Mail Settings</h3>
                        <p class="settings-section-desc">
                            Manage SMTP details for outgoing system emails.
                        </p>

                        <div class="row">
                            <div class="col-lg-4 mb-20">
                                <label class="setting-label">Mail Host</label>
                                <input type="text" name="mail_host" class="form-control"
                                    value="{{ old('mail_host', $settings['mail_host'] ?? config('mail.mailers.smtp.host')) }}">
                            </div>

                            <div class="col-lg-2 mb-20">
                                <label class="setting-label">Mail Port</label>
                                <input type="number" name="mail_port" class="form-control"
                                    value="{{ old('mail_port', $settings['mail_port'] ?? config('mail.mailers.smtp.port')) }}">
                            </div>

                            <div class="col-lg-3 mb-20">
                                <label class="setting-label">Mail Encryption</label>
                                @php
                                    $selectedEncryption = old(
                                        'mail_encryption',
                                        $settings['mail_encryption'] ?? config('mail.mailers.smtp.encryption'),
                                    );
                                @endphp
                                <select name="mail_encryption" class="form-control form-select">
                                    <option value="ssl" {{ $selectedEncryption === 'ssl' ? 'selected' : '' }}>SSL
                                    </option>
                                    <option value="tls" {{ $selectedEncryption === 'tls' ? 'selected' : '' }}>TLS
                                    </option>
                                    <option value="null"
                                        {{ $selectedEncryption === 'null' || $selectedEncryption === null ? 'selected' : '' }}>
                                        None</option>
                                </select>
                            </div>

                            <div class="col-lg-3 mb-20">
                                <label class="setting-label">Mail Username</label>
                                <input type="text" name="mail_username" class="form-control"
                                    value="{{ old('mail_username', $settings['mail_username'] ?? config('mail.mailers.smtp.username')) }}">
                            </div>

                            <div class="col-lg-4 mb-20">
                                <label class="setting-label">Mail Password</label>
                                <input type="password" name="mail_password" class="form-control" value=""
                                    placeholder="Leave blank to keep existing password" autocomplete="new-password">
                                <div class="setting-help">Leave blank if you do not want to change password.</div>
                            </div>

                            <div class="col-lg-4 mb-20">
                                <label class="setting-label">Mail From Address</label>
                                <input type="email" name="mail_from_address" class="form-control"
                                    value="{{ old('mail_from_address', $settings['mail_from_address'] ?? config('mail.from.address')) }}">
                            </div>

                            <div class="col-lg-4 mb-20">
                                <label class="setting-label">Mail From Name</label>
                                <input type="text" name="mail_from_name" class="form-control"
                                    value="{{ old('mail_from_name', $settings['mail_from_name'] ?? config('mail.from.name')) }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- System Behaviour --}}
                <div class="col-lg-12">
                    <div class="card settings-card p-20 mb-4">
                        <h3 class="settings-section-title">System Behaviour</h3>
                        <p class="settings-section-desc">
                            Manage session, cache, and queue settings.
                        </p>

                        <div class="row">
                            <div class="col-lg-3 mb-20">
                                <label class="setting-label">Session Driver</label>
                                @php
                                    $selectedSession = old(
                                        'session_driver',
                                        $settings['session_driver'] ?? config('session.driver'),
                                    );
                                @endphp
                                <select name="session_driver" class="form-control form-select" required>
                                    @foreach (['database', 'file', 'cookie', 'redis'] as $driver)
                                        <option value="{{ $driver }}"
                                            {{ $selectedSession === $driver ? 'selected' : '' }}>
                                            {{ ucfirst($driver) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-3 mb-20">
                                <label class="setting-label">Session Lifetime</label>
                                <input type="number" name="session_lifetime" class="form-control"
                                    value="{{ old('session_lifetime', $settings['session_lifetime'] ?? config('session.lifetime')) }}"
                                    required>
                                <div class="setting-help">In minutes.</div>
                            </div>

                            <div class="col-lg-3 mb-20">
                                <label class="setting-label">Cache Store</label>
                                @php
                                    $selectedCache = old(
                                        'cache_store',
                                        $settings['cache_store'] ?? config('cache.default'),
                                    );
                                @endphp
                                <select name="cache_store" class="form-control form-select" required>
                                    @foreach (['database', 'file', 'redis', 'array'] as $store)
                                        <option value="{{ $store }}"
                                            {{ $selectedCache === $store ? 'selected' : '' }}>
                                            {{ ucfirst($store) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-3 mb-20">
                                <label class="setting-label">Queue Connection</label>
                                @php
                                    $selectedQueue = old(
                                        'queue_connection',
                                        $settings['queue_connection'] ?? config('queue.default'),
                                    );
                                @endphp
                                <select name="queue_connection" class="form-control form-select" required>
                                    @foreach (['sync', 'database', 'redis'] as $queue)
                                        <option value="{{ $queue }}"
                                            {{ $selectedQueue === $queue ? 'selected' : '' }}>
                                            {{ ucfirst($queue) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Google Drive Settings --}}
                <div class="col-lg-12">
                    <div class="card settings-card p-20 mb-4">
                        <h3 class="settings-section-title">Google Drive Settings</h3>
                        <p class="settings-section-desc">
                            Manage Google Drive root folder ID used for order files.
                        </p>

                        <div class="row">
                            <div class="col-lg-6 mb-20">
                                <label class="setting-label">Google Drive Root Folder ID</label>
                                <input type="text" name="google_drive_root_folder_id" class="form-control"
                                    value="{{ old('google_drive_root_folder_id', $settings['google_drive_root_folder_id'] ?? env('GOOGLE_DRIVE_ROOT_FOLDER_ID')) }}">
                                <div class="setting-help">
                                    Example: 1Ck8HQt9fZE-7g-5HK3rLjSSmqqDnm0dY
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="col-lg-12">
                    <div class="d-flex justify-content-end gap-2 mb-4">
                        <button type="reset" class="btn btn-danger text-white">
                            Reset
                        </button>

                        <button type="submit" class="btn btn-primary text-white">
                            Save Settings
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
