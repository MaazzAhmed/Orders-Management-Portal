<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    private function getSessionUser(): ?User
    {
        $id = session('2fa_user_id');
        if (!$id) return null;
        return User::find($id);
    }

    public function showMethodSelect()
    {
        if (!session('2fa_user_id')) {
            return redirect()->route('login');
        }

        $user = $this->getSessionUser();
        return view('auth.two-factor.method-select', [
            'googleSetupDone' => $user && $user->google2fa_confirmed,
        ]);
    }

    public function selectMethod(Request $request)
    {
        $request->validate([
            'method' => ['required', 'in:email,google'],
        ]);

        $user = $this->getSessionUser();

        if (!$user) {
            return redirect()->route('login');
        }

        // Session mein method store karo — is login ke liye
        session(['2fa_method' => $request->method]);

        if ($request->method === 'email') {
            $this->sendEmailOtp($user);
            return redirect()->route('2fa.verify');
        }

        // Google method
        if (!$user->google2fa_confirmed) {
            // Pehli baar Google use kar raha hai — setup karwao
            return redirect()->route('2fa.google.setup');
        }

        return redirect()->route('2fa.verify');
    }

    // ─── Google Setup ─────────────────────────────────────────────────────
    public function showGoogleSetup()
    {
        $user = $this->getSessionUser();

        if (!$user) {
            return redirect()->route('login');
        }

        $google = new Google2FA();

        // Secret nahi hai to banao
        if (!$user->google2fa_secret) {
            $user->update([
                'google2fa_secret' => $google->generateSecretKey(),
            ]);
        }

        $secret = $user->google2fa_secret;

        // QR URL
        $qrUrl = $google->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        // QR SVG
        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );
        $qrSvg = (new Writer($renderer))->writeString($qrUrl);

        return view('auth.two-factor.google-setup', compact('secret', 'qrSvg'));
    }

    public function confirmGoogleSetup(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $user = $this->getSessionUser();

        if (!$user) {
            return redirect()->route('login');
        }

        $google = new Google2FA();
        $valid  = $google->verifyKey($user->google2fa_secret, $request->code);

        if (!$valid) {
            return back()->withErrors(['code' => 'Invalid code. Please try again.']);
        }

        $user->update(['google2fa_confirmed' => true]);

        return redirect()->route('2fa.verify');
    }

    // ─── Verify Page ──────────────────────────────────────────────────────
    public function showVerify()
    {
        $user   = $this->getSessionUser();
        $method = session('2fa_method');

        if (!$user || !$method) {
            return redirect()->route('login');
        }

        return view('auth.two-factor.verify', compact('method'));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        $user   = $this->getSessionUser();
        $method = session('2fa_method');

        if (!$user || !$method) {
            return redirect()->route('login');
        }

        // ── Email OTP check ──
        if ($method === 'email') {
            if (
                $user->two_factor_code !== $request->code ||
                !$user->two_factor_expires_at ||
                now()->isAfter($user->two_factor_expires_at)
            ) {
                return back()->withErrors([
                    'code' => 'Invalid or expired OTP. Please try again.',
                ]);
            }

            // OTP clear karo
            $user->update([
                'two_factor_code'       => null,
                'two_factor_expires_at' => null,
            ]);
        }

        // ── Google Authenticator check ──
        if ($method === 'google') {
            $google = new Google2FA();
            $valid  = $google->verifyKey(
                $user->google2fa_secret,
                $request->code
            );

            if (!$valid) {
                return back()->withErrors([
                    'code' => 'Invalid authenticator code. Please try again.',
                ]);
            }
        }

        // ── Sab theek — login karo ──
        $remember = session('2fa_remember', false);

        // 2FA session clear karo
        session()->forget(['2fa_user_id', '2fa_method', '2fa_remember']);

        // Last login update
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        Auth::loginUsingId($user->id, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    // ─── Resend OTP ───────────────────────────────────────────────────────
    public function resendOtp()
    {
        $user = $this->getSessionUser();

        if (!$user) {
            return redirect()->route('login');
        }

        $this->sendEmailOtp($user);

        return back()->with('resent', 'A new OTP has been sent to your email.');
    }

    // ─── Helper: Email OTP ────────────────────────────────────────────────
    private function sendEmailOtp(User $user): void
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'two_factor_code'       => $otp,
            'two_factor_expires_at' => now()->addMinutes(5),
        ]);

    //         Log::info('2FA OTP Generated', [
    //     'user_id' => $user->id,
    //     'email'   => $user->email,
    //     'otp'     => $otp,
    //     'ip'      => request()->ip(),
    // ]);


        // Mail::send([], [], function ($message) use ($user, $otp) {
        //     $message
        //         ->to($user->email)
        //         ->subject(config('app.name') . ' — Your Login OTP')
        //         ->html("
        //             <div style='font-family:sans-serif;max-width:480px;margin:auto;padding:32px;'>
        //                 <h2 style='color:#1e3a6e;margin-bottom:8px;'>Login Verification</h2>
        //                 <p style='color:#555;margin-bottom:24px;'>
        //                     Use this code to complete your login.<br>
        //                     <strong>Expires in 5 minutes.</strong>
        //                 </p>
        //                 <div style='background:#f0f4ff;border-radius:12px;padding:24px;text-align:center;margin-bottom:24px;'>
        //                     <span style='font-size:40px;font-weight:700;letter-spacing:14px;color:#2e7dfa;'>
        //                         {$otp}
        //                     </span>
        //                 </div>
        //                 <p style='color:#999;font-size:12px;'>
        //                     If you didn't attempt to login, please secure your account immediately.
        //                 </p>
        //             </div>
        //         ");
        // });
    }
}
