<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $email = 'info@autobedrijfoverbeek.nl';

        if (User::where('email', $email)->exists()) {
            $this->command?->info("Gebruiker {$email} bestaat al, wachtwoord is niet gewijzigd.");

            return;
        }

        // Geen vast wachtwoord in de code: er wordt eenmalig een willekeurig wachtwoord getoond
        $wachtwoord = Str::password(16, symbols: false);

        User::create([
            'name'     => 'Autobedrijf Overbeek',
            'email'    => $email,
            'password' => $wachtwoord,
        ]);

        $this->command?->warn("Inloggen op /beheer met {$email} en wachtwoord: {$wachtwoord}");
        $this->command?->warn('Bewaar dit wachtwoord goed of wijzig het direct via Gebruikers.');
    }
}
