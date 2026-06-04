<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MME Cloud — Setup Authenticator</title>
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

                <div style="text-align:center;margin-bottom:24px;">
                    <div class="form-title">Setup Google Authenticator</div>
                    <div class="form-sub" style="margin-top:6px;">
                        One-time setup — scan this QR code with your authenticator app
                    </div>
                </div>

                {{-- Steps --}}
                <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px;">
                    @foreach (['Download Google Authenticator or Authy', 'Scan the QR code below', 'Enter the 6-digit code to confirm'] as $step => $text)
                        <div
                            style="display:flex;align-items:center;gap:10px;font-size:0.8rem;color:rgba(255,255,255,0.5);">
                            <div
                                style="width:20px;height:20px;border-radius:50%;background:rgba(46,125,250,0.2);border:1px solid rgba(46,125,250,0.3);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:0.65rem;color:#7ab6ff;font-weight:700;">
                                {{ $step + 1 }}
                            </div>
                            {{ $text }}
                        </div>
                    @endforeach
                </div>

                {{-- QR Code --}}
                <div style="display:flex;justify-content:center;margin-bottom:20px;">
                    <div
                        style="background:white;padding:16px;border-radius:16px;display:inline-block;box-shadow:0 0 30px rgba(46,125,250,0.2);">
                        {!! $qrSvg !!}
                    </div>
                </div>

                {{-- Manual Key --}}
                <div
                    style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:10px;padding:12px 16px;text-align:center;margin-bottom:24px;">
                    <div
                        style="font-size:0.68rem;color:rgba(255,255,255,0.35);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:6px;">
                        Can't scan? Enter this key manually
                    </div>
                    <div
                        style="font-family:'Outfit',sans-serif;font-size:1.05rem;font-weight:600;letter-spacing:5px;color:rgba(255,255,255,0.8);">
                        {{ $secret }}
                    </div>
                </div>

                <form action="{{ route('2fa.google.confirm') }}" method="POST">
                    @csrf
                    <div class="field">
                        <label>Enter 6-digit code from your app</label>
                        <div class="inp-wrap">
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke-width="2"
                                stroke-linecap="round">
                                <rect x="5" y="2" width="14" height="20" rx="2" />
                                <circle cx="12" cy="17" r="1" />
                            </svg>
                            <input type="text" name="code" maxlength="6" inputmode="numeric" placeholder="000000"
                                autocomplete="off"
                                style="letter-spacing:8px;font-size:1.2rem;font-weight:600;text-align:center;" />
                        </div>
                        @error('code')
                            <span class="err-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-login">Verify & Continue</button>
                </form>

            </div>
        </div>
    </div>
    @include('auth.two-factor._base-script')
</body>

</html>
