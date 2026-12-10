<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Notifications\SystemNotification;
use App\Services\TwoFactorAuthentication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $pendingSecret = $request->session()->get('two_factor_pending_secret');
        $otpUri = null;
        $qrCode = null;

        if (is_string($pendingSecret)) {
            $otpUri = app(TwoFactorAuthentication::class)->otpUri(
                $pendingSecret,
                $request->user()->email,
            );
            $qrCode = base64_encode(
                QrCode::format('png')->size(220)->margin(1)->generate($otpUri)
            );
        }

        return view('profile.edit', [
            'user' => $request->user(),
            'pendingTwoFactorSecret' => $pendingSecret,
            'twoFactorOtpUri' => $otpUri,
            'twoFactorQrCode' => $qrCode,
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

        User::query()
            ->whereKeyNot($request->user()->getKey())
            ->each(function (User $recipient) use ($request): void {
                $recipient->notify(new SystemNotification(
                    title: 'Perfil actualizado',
                    message: $request->user()->name.' actualizó su perfil.',
                    icon: 'info',
                ));
            });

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
}
