<?php

namespace App\Http\Controllers;

use App\Support\Bedrijfsgegevens;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PaginasController extends Controller
{
    public function overOns()
    {
        return view('pages.over-ons');
    }

    public function tankstation(Bedrijfsgegevens $bedrijf)
    {
        // Bijv. "dagelijks 7:30 – 21:00", zodat de zoekresultaat-tekst meeloopt met de openingstijden uit het beheer
        $tijden = fn (string $groep) => collect($bedrijf->samenvatting($groep))
            ->map(fn ($regel) => mb_strtolower($regel['dagen']).' '.$regel['tijden'])
            ->implode(', ');
        $open = $tijden('tankstation_onbemand') ?: $tijden('tankstation_bemand');

        return view('pages.tankstation', [
            'tankdagen'        => $bedrijf->dagenPerWeek('tankstation_bemand', 'tankstation_onbemand'),
            'metaBeschrijving' => 'Tanken aan de Dorpsstraat in Hummelo: benzine en diesel'.($open ? ", open $open" : '').'. Met shop voor motorolie, AdBlue, ruitenwissers en meer.',
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function taxiVerhuur()
    {
        return view('pages.taxi-verhuur');
    }
}
