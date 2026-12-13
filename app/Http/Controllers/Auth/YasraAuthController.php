<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class YasraAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->homeRoute());
        }

        return view('login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'L\'adresse email est requise.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'password.required' => 'Le mot de passe est requis.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && $user->isLocked()) {
            $this->recordAttempt($user->id, $credentials['email'], $request->ip(), false);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Compte temporairement verrouillé suite à plusieurs tentatives échouées. Réessayez dans 10 minutes.']);
        }

        if ($user && ! $user->isActive()) {
            $this->recordAttempt($user->id, $credentials['email'], $request->ip(), false);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Votre compte est désactivé. Contactez un administrateur.']);
        }

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            $this->recordAttempt($user?->id, $credentials['email'], $request->ip(), false);

            if ($user) {
                $attempts = $user->failed_login_attempts + 1;
                $user->failed_login_attempts = $attempts;
                if ($attempts >= 5) {
                    $user->locked_until = now()->addMinutes(10);
                }
                $user->save();

                if ($user->isLocked()) {
                    return back()
                        ->withInput($request->only('email'))
                        ->withErrors(['email' => 'Compte temporairement verrouillé suite à plusieurs tentatives échouées. Réessayez dans 10 minutes.']);
                }
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Identifiants incorrects.']);
        }

        $user->failed_login_attempts = 0;
        $user->locked_until = null;
        $user->last_login_at = now();
        $user->save();

        $this->recordAttempt($user->id, $user->email, $request->ip(), true);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route($user->homeRoute()));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function recordAttempt(?int $userId, string $email, ?string $ip, bool $success): void
    {
        LoginAttempt::create([
            'user_id' => $userId,
            'email' => $email,
            'ip_address' => $ip,
            'success' => $success,
            'attempted_at' => now(),
        ]);
    }
}
