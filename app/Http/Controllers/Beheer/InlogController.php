<?php

namespace App\Http\Controllers\Beheer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InlogController extends Controller
{
    public function create()
    {
        return view('beheer.inloggen');
    }

    public function store(Request $request)
    {
        $gegevens = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $sleutel = 'inloggen:'.Str::lower($gegevens['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($sleutel, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Te veel pogingen. Probeer het over '.ceil(RateLimiter::availableIn($sleutel) / 60).' minuut opnieuw.',
            ]);
        }

        if (! Auth::attempt($gegevens, $request->boolean('onthouden'))) {
            RateLimiter::hit($sleutel, 300);

            throw ValidationException::withMessages([
                'email' => 'Deze combinatie van e-mailadres en wachtwoord is onbekend.',
            ]);
        }

        RateLimiter::clear($sleutel);
        $request->session()->regenerate();

        return redirect()->intended(route('beheer.occasions.index'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beheer.inloggen');
    }
}
