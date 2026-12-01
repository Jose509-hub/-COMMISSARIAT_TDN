<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Personnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'matricule' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($credentials['matricule']) . '|' . $request->ip();

        // Vérification du verrouillage de 15 minutes (900 secondes) après 5 échecs
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $secondes = RateLimiter::availableIn($throttleKey);
            $minutes = ceil($secondes / 60);

            return back()
                ->withErrors(['matricule' => "Compte temporairement verrouillé suite à 5 tentatives échouées. Réessayez dans {$minutes} minute(s)."])
                ->onlyInput('matricule');
        }

        // Recherche du personnel via son Matricule PNH et de son compte User associé
        $personnel = Personnel::with('user')
            ->where('matricule', $credentials['matricule'])
            ->first();

        $user = $personnel?->user;

        // RG-01 : Vérifier l'existence du compte, son statut actif et la validité du mot de passe
        if (! $user || ! $user->est_actif || ! Auth::attempt(['id' => $user->id, 'password' => $credentials['password']])) {
            RateLimiter::hit($throttleKey, 900); // 900s = 15 minutes

            // RG-02 : Alerte dans le journal d'audit au 5e échec consécutif
            if (RateLimiter::attempts($throttleKey) === 5) {
                AuditLog::create([
                    'user_id' => $user?->id,
                    'adresse_ip' => $request->ip(),
                    'action' => 'LOGIN_LOCKED',
                    'modele_cible' => 'User',
                    'modele_id' => $user?->id,
                    'anciennes_valeurs' => null,
                    'nouvelles_valeurs' => [
                        'matricule_tente' => $credentials['matricule'],
                        'motif' => 'Verrouillage 15 minutes après 5 tentatives échouées consécutives (RG-02)',
                    ],
                ]);
            }

            $message = ($user && ! $user->est_actif)
                ? 'Ce compte est suspendu ou désactivé (RG-01).'
                : 'Matricule PNH ou mot de passe incorrect.';

            return back()->withErrors(['matricule' => $message])->onlyInput('matricule');
        }

        // Connexion réussie : réinitialisation du compteur d'échecs et régénération de session
        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

        public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(12)->mixedCase()->numbers()->symbols()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Votre mot de passe a été modifié avec succès.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
