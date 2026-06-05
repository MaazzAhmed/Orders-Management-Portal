<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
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
    $user = $request->user();

    $data = $request->validated();

    // Security: email kisi surat update nahi hogi
    unset($data['email']);

    if ($request->hasFile('profile_image')) {
        if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
            Storage::disk('public')->delete($user->profile_image);
        }

        $data['profile_image'] = $request->file('profile_image')->store('profile-images', 'public');
    }

    $user->update($data);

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
