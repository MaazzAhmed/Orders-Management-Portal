<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;


class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    // Google 2FA confirm karo
public function confirmGoogle2FA(Request $request): RedirectResponse
{
    $request->validate([
        'code' => ['required', 'string', 'size:6'],
    ]);

    $user   = $request->user();
    $google = new Google2FA();

    // Secret — ya DB mein hai ya session mein (naya generate hua tha)
    $secret = $user->google2fa_secret ?? session('temp_google_secret');

    if (!$secret) {
        return back()->withErrors(['code' => 'Setup expired. Please refresh.']);
    }

    $valid = $google->verifyKey($secret, $request->code);

    if (!$valid) {
        return back()->withErrors(['code' => 'Invalid code. Please try again.']);
    }

    // Save karo
    $user->update([
        'google2fa_secret'    => $secret,
        'google2fa_confirmed' => true,
    ]);

    session()->forget('temp_google_secret');

    return back()->with('ga_success', 'Google Authenticator activated successfully!');
}

// Google 2FA disable karo
public function disableGoogle2FA(Request $request): RedirectResponse
{
    $request->user()->update([
        'google2fa_secret'    => null,
        'google2fa_confirmed' => false,
    ]);

    return back()->with('status', 'Google Authenticator has been disabled.');
}

}
