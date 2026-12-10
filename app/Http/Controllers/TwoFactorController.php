<?php

namespace App\Http\Controllers;

use App\Services\TwoFactorAuthentication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class TwoFactorController extends Controller
{
    public function enable(Request $request, TwoFactorAuthentication $twoFactor): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Hash::check($request->string('password')->toString(), $request->user()->password)) {
            throw ValidationException::withMessages([
                'password' => __('La contraseña no es correcta.'),
            ]);
        }

        $request->session()->put('two_factor_pending_secret', $twoFactor->generateSecret());

        return redirect()->route('profile.edit')->with('status', 'two-factor-setup');
    }

    public function confirm(Request $request, TwoFactorAuthentication $twoFactor): RedirectResponse
    {
        $secret = $request->session()->get('two_factor_pending_secret');
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        if (! is_string($secret) || ! $twoFactor->verify($secret, $request->string('code')->toString())) {
            throw ValidationException::withMessages([
                'code' => __('El código de autenticación no es válido.'),
            ]);
        }

        $request->user()->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_enabled' => true,
        ])->save();

        $request->session()->forget('two_factor_pending_secret');

        return redirect()->route('profile.edit')->with('status', 'two-factor-enabled');
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Hash::check($request->string('password')->toString(), $request->user()->password)) {
            throw ValidationException::withMessages([
                'password' => __('La contraseña no es correcta.'),
            ]);
        }

        $request->user()->forceFill([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
        ])->save();

        return redirect()->route('profile.edit')->with('status', 'two-factor-disabled');
    }

    public function cancel(Request $request): RedirectResponse
    {
        $request->session()->forget('two_factor_pending_secret');

        return redirect()->route('profile.edit');
    }
}
