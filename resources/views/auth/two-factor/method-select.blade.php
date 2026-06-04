<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MME Cloud — Verify Identity</title>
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
        <div class="card" style="grid-template-columns:1fr;max-width:460px;min-height:auto;">
            <div class="right" style="padding:48px 44px;">

                <div style="text-align:center;margin-bottom:32px;">
                    <div
                        style="width:60px;height:60px;border-radius:18px;background:rgba(46,125,250,0.12);border:1px solid rgba(46,125,250,0.25);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                        <svg width="26" height="26" fill="none" stroke="#7ab6ff" stroke-width="2"
                            stroke-linecap="round" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                    </div>
                    <div class="form-title">Verify Your Identity</div>
                    <div class="form-sub" style="margin-top:6px;">Choose how you want to verify this login</div>
                </div>

                <form action="{{ route('2fa.method.select') }}" method="POST">
                    @csrf

                    <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:28px;">

                        {{-- Email OTP --}}
                        <label style="cursor:pointer;">
                            <input type="radio" name="method" value="email" id="m-email" style="display:none;"
                                class="m-radio">
                            <div class="m-card" id="card-email">
                                <div class="m-icon">
                                    <svg width="20" height="20" fill="none" stroke="#7ab6ff" stroke-width="2"
                                        stroke-linecap="round" viewBox="0 0 24 24">
                                        <rect x="2" y="4" width="20" height="16" rx="2" />
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                    </svg>
                                </div>
                                <div style="flex:1;">
                                    <div style="font-size:0.9rem;font-weight:600;color:rgba(255,255,255,0.92);">Email
                                        OTP</div>
                                    <div style="font-size:0.75rem;color:rgba(255,255,255,0.42);margin-top:3px;">6-digit
                                        code sent to your email · expires in 5 mins</div>
                                </div>
                                <div class="m-check">
                                    <svg width="13" height="13" fill="none" stroke="white" stroke-width="2.5"
                                        viewBox="0 0 24 24">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </div>
                            </div>
                        </label>

                        {{-- Google Authenticator --}}
<label style="cursor:{{ $googleSetupDone ? 'pointer' : 'not-allowed' }};">
    <input type="radio" name="method" value="google" id="m-google"
           style="display:none;" class="m-radio"
           {{ !$googleSetupDone ? 'disabled' : '' }}>
    <div class="m-card {{ !$googleSetupDone ? 'm-card-disabled' : '' }}" 
         id="card-google">
        <div class="m-icon">
            <svg width="20" height="20" fill="none" 
                 stroke="{{ $googleSetupDone ? '#7ab6ff' : 'rgba(255,255,255,0.2)' }}" 
                 stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24">
                <rect x="5" y="2" width="14" height="20" rx="2"/>
                <circle cx="12" cy="17" r="1" 
                        fill="{{ $googleSetupDone ? '#7ab6ff' : 'rgba(255,255,255,0.2)' }}"/>
            </svg>
        </div>
        <div style="flex:1;">
            <div style="font-size:0.9rem;font-weight:600;
                        color:{{ $googleSetupDone ? 'rgba(255,255,255,0.92)' : 'rgba(255,255,255,0.25)' }};">
                Google Authenticator
                @if(!$googleSetupDone)
                    <span style="font-size:0.65rem;background:rgba(255,255,255,0.06);
                                 border:1px solid rgba(255,255,255,0.1);
                                 color:rgba(255,255,255,0.3);
                                 padding:2px 8px;border-radius:20px;
                                 margin-left:6px;vertical-align:middle;">
                        Not configured
                    </span>
                @endif
            </div>
            <div style="font-size:0.75rem;margin-top:3px;
                        color:{{ $googleSetupDone ? 'rgba(255,255,255,0.42)' : 'rgba(255,255,255,0.2)' }};">
                @if($googleSetupDone)
                    Use the code from your authenticator app
                @else
                    Setup from your profile after login
                @endif
            </div>
        </div>
        <div class="m-check" style="{{ !$googleSetupDone ? 'opacity:0.2;' : '' }}">
            <svg width="13" height="13" fill="none" stroke="white" 
                 stroke-width="2.5" viewBox="0 0 24 24">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>
    </div>
</label>

                        @error('method')
                            <div class="alert-error-box" style="margin-bottom:16px;">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn-login">Continue</button>

                </form>

                <div style="text-align:center;margin-top:16px;">
                    <a href="{{ route('login') }}"
                        style="font-size:0.78rem;color:rgba(120,180,255,0.6);text-decoration:none;">
                        Back to login
                    </a>
                </div>

            </div>
        </div>
    </div>

    <style>
        .m-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.04);
            transition: border-color 0.2s, background 0.2s;
        }

        .m-card:hover {
            border-color: rgba(46, 125, 250, 0.35);
            background: rgba(46, 125, 250, 0.06);
        }

        .m-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            flex-shrink: 0;
            background: rgba(46, 125, 250, 0.12);
            border: 1px solid rgba(46, 125, 250, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .m-check {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            flex-shrink: 0;
            border: 1.5px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            transition: all 0.2s;
        }

        .m-radio:checked+.m-card {
            border-color: rgba(46, 125, 250, 0.7);
            background: rgba(46, 125, 250, 0.1);
        }

        .m-radio:checked+.m-card .m-check {
            background: #2e7dfa;
            border-color: #2e7dfa;
        }
    </style>

    <script>
        // Click on card to select radio
        document.querySelectorAll('.m-card').forEach(card => {
            card.addEventListener('click', () => {
                const forId = card.id.replace('card-', 'm-');
                document.getElementById(forId).checked = true;
            });
        });
    </script>
    @include('auth.two-factor._base-script')
</body>

</html>
