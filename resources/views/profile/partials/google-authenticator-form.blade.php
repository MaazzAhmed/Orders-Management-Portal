<?php
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

$user   = auth()->user();
$google = new Google2FA();

// Secret nahi hai to generate karo (save nahi hoga abhi)
$secret = $user->google2fa_secret;
if (!$secret) {
    $secret = $google->generateSecretKey();
    // Temporary session mein store karo
    session(['temp_google_secret' => $secret]);
} else {
    session(['temp_google_secret' => $secret]);
}

// QR code banao
$qrUrl = $google->getQRCodeUrl(config('app.name'), $user->email, $secret);
$renderer = new ImageRenderer(new RendererStyle(180), new SvgImageBackEnd());
$qrSvg    = (new Writer($renderer))->writeString($qrUrl);
?>

<div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
    <div class="max-w-xl">

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
            <h2 style="font-size:1rem;font-weight:600;color:#111827;">
                Google Authenticator
            </h2>
            {{-- Status badge --}}
            @if($user->google2fa_confirmed)
                <span id="ga-status-badge"
                      style="display:inline-flex;align-items:center;gap:6px;
                             padding:3px 10px;border-radius:20px;font-size:0.72rem;
                             font-weight:600;background:#dcfce7;color:#15803d;">
                    <span style="width:6px;height:6px;border-radius:50%;
                                 background:#16a34a;display:inline-block;"></span>
                    Active
                </span>
            @else
                <span id="ga-status-badge"
                      style="display:inline-flex;align-items:center;gap:6px;
                             padding:3px 10px;border-radius:20px;font-size:0.72rem;
                             font-weight:600;background:#fef9c3;color:#854d0e;">
                    <span style="width:6px;height:6px;border-radius:50%;
                                 background:#ca8a04;display:inline-block;"></span>
                    Not configured
                </span>
            @endif
        </div>

        <p style="font-size:0.82rem;color:#6b7280;margin-bottom:20px;">
            @if($user->google2fa_confirmed)
                Google Authenticator is active on your account. 
                You can disable it or re-setup below.
            @else
                Add an extra layer of security. Once configured, 
                you can use it as a login verification method.
            @endif
        </p>

        {{-- ─── NOT CONFIGURED STATE ─────────────────────────────── --}}
        <div id="ga-setup-section" 
             style="{{ $user->google2fa_confirmed ? 'display:none;' : '' }}">

            {{-- Steps --}}
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px;">
                @foreach([
                    'Download Google Authenticator or Authy from your app store',
                    'Scan the QR code below with the app',
                    'Enter the 6-digit code to confirm setup',
                ] as $i => $step)
                    <div style="display:flex;align-items:flex-start;gap:10px;
                                font-size:0.8rem;color:#6b7280;">
                        <div style="width:20px;height:20px;border-radius:50%;
                                    background:#eff6ff;border:1px solid #bfdbfe;
                                    display:flex;align-items:center;justify-content:center;
                                    flex-shrink:0;font-size:0.65rem;
                                    color:#3b82f6;font-weight:700;margin-top:1px;">
                            {{ $i + 1 }}
                        </div>
                        {{ $step }}
                    </div>
                @endforeach
            </div>

            {{-- QR Code --}}
            <div style="display:flex;justify-content:center;margin-bottom:16px;">
                <div style="background:white;padding:14px;border-radius:12px;
                            border:1px solid #e5e7eb;display:inline-block;">
                    {!! $qrSvg !!}
                </div>
            </div>

            {{-- Manual Key --}}
            <div style="background:#f8fafc;border:1px solid #e2e8f0;
                        border-radius:8px;padding:12px;text-align:center;
                        margin-bottom:20px;">
                <div style="font-size:0.68rem;color:#94a3b8;
                            letter-spacing:0.08em;text-transform:uppercase;
                            margin-bottom:6px;">
                    Manual entry key
                </div>
                <div id="secret-key"
                     style="font-family:monospace;font-size:0.95rem;
                            font-weight:700;letter-spacing:4px;color:#334155;
                            cursor:pointer;user-select:all;"
                     onclick="copySecret()"
                     title="Click to copy">
                    {{ $secret }}
                </div>
                <div id="copy-hint"
                     style="font-size:0.68rem;color:#94a3b8;margin-top:4px;">
                    Click key to copy
                </div>
            </div>

            {{-- Confirm Form --}}
            <form id="ga-confirm-form" 
                  action="{{ route('profile.google2fa.confirm') }}" 
                  method="POST">
                @csrf

                <div style="margin-bottom:12px;">
                    <label style="display:block;font-size:0.75rem;font-weight:600;
                                  color:#374151;margin-bottom:6px;">
                        Enter 6-digit code from app
                    </label>
                    <div style="display:flex;gap:8px;align-items:center;">
                        {{-- 6 boxes --}}
                        <div style="display:flex;gap:6px;" id="otp-boxes">
                            @for($i = 0; $i < 6; $i++)
                                <input type="text" maxlength="1"
                                       inputmode="numeric" pattern="[0-9]*"
                                       class="ga-otp-box"
                                       style="width:40px;height:46px;
                                              text-align:center;font-size:1.2rem;
                                              font-weight:700;border:1.5px solid #d1d5db;
                                              border-radius:8px;outline:none;
                                              font-family:monospace;
                                              transition:border-color 0.2s,box-shadow 0.2s;
                                              color:#111827;"/>
                            @endfor
                        </div>
                    </div>
                    <input type="hidden" name="code" id="ga-full-code"/>

                    @error('code')
                        <p style="color:#dc2626;font-size:0.75rem;margin-top:6px;">
                            {{ $message }}
                        </p>
                    @enderror

                    @if(session('ga_success'))
                        <p style="color:#16a34a;font-size:0.75rem;margin-top:6px;">
                            {{ session('ga_success') }}
                        </p>
                    @endif
                </div>

                <div style="display:flex;gap:10px;align-items:center;">
                    <button type="submit" id="ga-confirm-btn"
                            style="padding:9px 20px;background:#4f46e5;
                                   color:white;border:none;border-radius:8px;
                                   font-size:0.85rem;font-weight:600;
                                   cursor:pointer;transition:background 0.2s;"
                            onmouseover="this.style.background='#4338ca'"
                            onmouseout="this.style.background='#4f46e5'">
                        Activate
                    </button>

                    <span id="ga-confirm-msg"
                          style="font-size:0.78rem;color:#16a34a;display:none;">
                        Verified!
                    </span>
                </div>
            </form>
        </div>

        {{-- ─── CONFIGURED STATE ──────────────────────────────────── --}}
        <div id="ga-active-section"
             style="{{ !$user->google2fa_confirmed ? 'display:none;' : '' }}">

            <div style="display:flex;align-items:center;gap:12px;
                        padding:14px 16px;background:#f0fdf4;
                        border:1px solid #bbf7d0;border-radius:10px;
                        margin-bottom:16px;">
                <svg width="20" height="20" fill="none" stroke="#16a34a"
                     stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
                <div>
                    <div style="font-size:0.85rem;font-weight:600;color:#15803d;">
                        Protected
                    </div>
                    <div style="font-size:0.75rem;color:#4ade80;color:#166534;">
                        Your account is secured with Google Authenticator
                    </div>
                </div>
            </div>

            {{-- Disable button --}}
            <form action="{{ route('profile.google2fa.disable') }}" 
                  method="POST" 
                  onsubmit="return confirm('Disable Google Authenticator? You will only be able to use Email OTP.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        style="padding:9px 20px;background:white;
                               color:#dc2626;border:1.5px solid #fca5a5;
                               border-radius:8px;font-size:0.85rem;
                               font-weight:600;cursor:pointer;
                               transition:all 0.2s;"
                        onmouseover="this.style.background='#fef2f2'"
                        onmouseout="this.style.background='white'">
                    Disable Google Authenticator
                </button>
            </form>

        </div>

    </div>
</div>

<script>
// ─── OTP Boxes Logic ──────────────────────────────────────────────────────
const gaBoxes  = document.querySelectorAll('.ga-otp-box');
const gaHidden = document.getElementById('ga-full-code');

gaBoxes.forEach((box, i) => {
    box.addEventListener('input', e => {
        e.target.value = e.target.value.replace(/\D/g, '');
        if (e.target.value && i < gaBoxes.length - 1) gaBoxes[i + 1].focus();
        syncGaCode();
    });

    box.addEventListener('keydown', e => {
        if (e.key === 'Backspace' && !box.value && i > 0) {
            gaBoxes[i - 1].focus();
        }
    });

    box.addEventListener('focus', () => {
        box.style.borderColor = '#6366f1';
        box.style.boxShadow   = '0 0 0 3px rgba(99,102,241,0.15)';
    });

    box.addEventListener('blur', () => {
        box.style.borderColor = '#d1d5db';
        box.style.boxShadow   = 'none';
    });
});

// Paste support
gaBoxes[0]?.addEventListener('paste', e => {
    e.preventDefault();
    const pasted = (e.clipboardData || window.clipboardData)
        .getData('text').replace(/\D/g, '').slice(0, 6);
    [...pasted].forEach((ch, i) => { if (gaBoxes[i]) gaBoxes[i].value = ch; });
    syncGaCode();
    gaBoxes[Math.min(pasted.length, gaBoxes.length - 1)]?.focus();
});

function syncGaCode() {
    gaHidden.value = [...gaBoxes].map(b => b.value).join('');
}

// ─── Copy Secret ──────────────────────────────────────────────────────────
function copySecret() {
    const key  = document.getElementById('secret-key').innerText.trim();
    const hint = document.getElementById('copy-hint');
    navigator.clipboard.writeText(key).then(() => {
        hint.textContent = 'Copied!';
        hint.style.color = '#16a34a';
        setTimeout(() => {
            hint.textContent = 'Click key to copy';
            hint.style.color = '#94a3b8';
        }, 2000);
    });
}
</script>