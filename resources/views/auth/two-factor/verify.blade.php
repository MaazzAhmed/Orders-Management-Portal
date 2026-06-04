<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MME Cloud — Enter Code</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet" />
    @include('auth.two-factor._styles')
</head>

<body>
    <div class="scene"></div>
    <div class="grid"></div>
    <div class="orb o1"></div>
    <div class="orb o2"></div>
    <div class="orb o3"></div>

    <div class="wrapper">
        <div class="card" style="grid-template-columns:1fr;max-width:440px;min-height:auto;">
            <div class="right" style="padding:48px 44px;">

                {{-- Icon + Title --}}
                <div style="text-align:center;margin-bottom:28px;">
                    <div
                        style="width:60px;height:60px;border-radius:18px;background:rgba(46,125,250,0.12);border:1px solid rgba(46,125,250,0.25);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                        @if ($method === 'email')
                            <svg width="26" height="26" fill="none" stroke="#7ab6ff" stroke-width="2"
                                stroke-linecap="round" viewBox="0 0 24 24">
                                <rect x="2" y="4" width="20" height="16" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        @else
                            <svg width="26" height="26" fill="none" stroke="#7ab6ff" stroke-width="2"
                                stroke-linecap="round" viewBox="0 0 24 24">
                                <rect x="5" y="2" width="14" height="20" rx="2" />
                                <circle cx="12" cy="17" r="1" fill="#7ab6ff" />
                            </svg>
                        @endif
                    </div>
                    <div class="form-title">
                        {{ $method === 'email' ? 'Check Your Email' : 'Authenticator Code' }}
                    </div>
                    <div class="form-sub" style="margin-top:6px;">
                        @if ($method === 'email')
                            Enter the 6-digit OTP we sent to your email
                       @php
                            $email = optional(\App\Models\User::find(session('2fa_user_id')))->email;

                            if ($email) {
                                [$name, $domain] = explode('@', $email);
                                $maskedName = substr($name, 0, 4) . str_repeat('*', max(strlen($name) - 2, 0));
                                $maskedEmail = $maskedName . '@' . $domain;
                            }
                        @endphp
                        {{ $maskedEmail ?? '' }}
                        @else
                            Enter the 6-digit code from your Google Authenticator app
                        @endif
                    </div>
                </div>

                @if (session('resent'))
                    <div class="alert-success-box" style="margin-bottom:16px;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" width="16" height="16">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                        {{ session('resent') }}
                    </div>
                @endif

                <form action="{{ route('2fa.verify.submit') }}" method="POST" id="verifyForm">
                    @csrf

                    {{-- 6 Box OTP input --}}
                    <div style="display:flex;gap:8px;justify-content:center;margin-bottom:20px;">
                        @for ($i = 0; $i < 6; $i++)
                            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="otp-box"
                                style="width:46px;height:54px;text-align:center;
                                      font-size:1.4rem;font-weight:700;
                                      background:rgba(255,255,255,0.07);
                                      border:1px solid rgba(255,255,255,0.14);
                                      border-radius:12px;color:white;outline:none;
                                      font-family:'Outfit',sans-serif;
                                      transition:border-color 0.2s,box-shadow 0.2s;" />
                        @endfor
                    </div>

                    <input type="hidden" name="code" id="fullCode" />

                    @error('code')
                        <div class="alert-error-box" style="margin-bottom:16px;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" width="16" height="16">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror

                    <button type="submit" class="btn-login" id="verifyBtn">
                        Verify & Login
                    </button>

                </form>

                {{-- Bottom links --}}
                <div style="display:flex;justify-content:center;align-items:center;gap:16px;margin-top:16px;">
                    @if ($method === 'email')
                        <form action="{{ route('2fa.resend') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit"
                                style="background:none;border:none;color:rgba(120,180,255,0.75);
                                   font-size:0.78rem;cursor:pointer;
                                   font-family:'Plus Jakarta Sans',sans-serif;
                                   transition:color 0.2s;"
                                onmouseover="this.style.color='#00c2ff'"
                                onmouseout="this.style.color='rgba(120,180,255,0.75)'">
                                Resend OTP
                            </button>
                        </form>
                        <span style="color:rgba(255,255,255,0.15);">•</span>
                    @endif
                    <a href="{{ route('2fa.method') }}"
                        style="font-size:0.78rem;color:rgba(120,180,255,0.55);text-decoration:none;
                          transition:color 0.2s;"
                        onmouseover="this.style.color='#00c2ff'"
                        onmouseout="this.style.color='rgba(120,180,255,0.55)'">
                        Change method
                    </a>
                    <span style="color:rgba(255,255,255,0.15);">•</span>
                    <a href="{{ route('login') }}"
                        style="font-size:0.78rem;color:rgba(120,180,255,0.55);text-decoration:none;
                          transition:color 0.2s;"
                        onmouseover="this.style.color='#00c2ff'"
                        onmouseout="this.style.color='rgba(120,180,255,0.55)'">
                        Back to login
                    </a>
                </div>

            </div>
        </div>
    </div>

    <script>
        const boxes = document.querySelectorAll('.otp-box');
        const hidden = document.getElementById('fullCode');
        const form = document.getElementById('verifyForm');

        boxes.forEach((box, i) => {
            box.addEventListener('input', e => {
                e.target.value = e.target.value.replace(/\D/g, '');
                if (e.target.value && i < boxes.length - 1) boxes[i + 1].focus();
                syncAndSubmit();
            });

            box.addEventListener('keydown', e => {
                if (e.key === 'Backspace' && !box.value && i > 0) {
                    boxes[i - 1].focus();
                }
            });

            box.addEventListener('focus', () => {
                box.style.borderColor = 'rgba(46,125,250,0.65)';
                box.style.boxShadow = '0 0 0 3px rgba(46,125,250,0.14)';
            });

            box.addEventListener('blur', () => {
                box.style.borderColor = 'rgba(255,255,255,0.14)';
                box.style.boxShadow = 'none';
            });
        });

        // Paste support
        boxes[0].addEventListener('paste', e => {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData)
                .getData('text').replace(/\D/g, '').slice(0, 6);
            [...pasted].forEach((ch, i) => {
                if (boxes[i]) boxes[i].value = ch;
            });
            syncAndSubmit();
            const next = Math.min(pasted.length, boxes.length - 1);
            boxes[next].focus();
        });

        function syncAndSubmit() {
            const code = [...boxes].map(b => b.value).join('');
            hidden.value = code;
            if (code.length === 6) {
                setTimeout(() => form.submit(), 100);
            }
        }
    </script>
    @include('auth.two-factor._base-script')
</body>

</html>
