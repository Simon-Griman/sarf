<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\TwoFactorAuthentication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();

        if ($user->two_factor_enabled) {
            Auth::guard('web')->logout();
            $request->session()->put('two_factor_challenge', [
                'user_id' => $user->id,
                'remember' => $request->boolean('remember'),
            ]);
            $request->session()->regenerate();

            return redirect()->route('two-factor.challenge');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home', absolute: false));
    }

    public function challenge(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('two_factor_challenge')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    public function verifyTwoFactor(Request $request, TwoFactorAuthentication $twoFactor): RedirectResponse
    {
        $challenge = $request->session()->get('two_factor_challenge');

        if (! is_array($challenge) || empty($challenge['user_id'])) {
            return redirect()->route('login');
        }

        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $key = 'two-factor:'.Str::transliterate($challenge['user_id'].'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'code' => __('Demasiados intentos. Espere antes de volver a intentarlo.'),
            ]);
        }

        $user = \App\Models\User::query()->find($challenge['user_id']);

        if (! $user || ! $user->two_factor_enabled || ! $user->two_factor_secret
            || ! $twoFactor->verify($user->two_factor_secret, $request->string('code')->toString())) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'code' => __('El código de autenticación no es válido.'),
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->forget('two_factor_challenge');
        Auth::guard('web')->login($user, (bool) $challenge['remember']);
        $request->session()->regenerate();

        return redirect()->intended(route('home', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
