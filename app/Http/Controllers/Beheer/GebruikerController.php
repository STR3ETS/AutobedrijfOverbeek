<?php

namespace App\Http\Controllers\Beheer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class GebruikerController extends Controller
{
    public function index()
    {
        return view('beheer.gebruikers', ['gebruikers' => User::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $gegevens = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
        ], [], [
            'name'     => 'naam',
            'password' => 'wachtwoord',
        ]);

        $gebruiker = User::create($gegevens);

        return back()->with('melding', "{$gebruiker->name} kan nu inloggen.");
    }

    public function update(Request $request, User $gebruiker)
    {
        $gegevens = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email,'.$gebruiker->id],
            'password' => ['nullable', Password::min(8)],
        ], [], [
            'name'     => 'naam',
            'password' => 'wachtwoord',
        ]);

        $gebruiker->fill(array_filter($gegevens))->save();

        return back()->with('melding', 'Gegevens van '.$gebruiker->name.' opgeslagen.');
    }

    public function destroy(Request $request, User $gebruiker)
    {
        if ($gebruiker->is($request->user())) {
            return back()->with('fout', 'Je kunt jezelf niet verwijderen.');
        }

        $gebruiker->delete();

        return back()->with('melding', "{$gebruiker->name} is verwijderd.");
    }
}
