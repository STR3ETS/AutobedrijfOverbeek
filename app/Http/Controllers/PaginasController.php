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
        // Bijv. "ma t/m za 7:30 – 19:00", zodat de zoekresultaat-tekst meeloopt met de openingstijden uit het beheer
        $bemand = collect($bedrijf->samenvatting('tankstation_bemand'))
            ->map(fn ($regel) => mb_strtolower($regel['dagen']).' '.$regel['tijden'])
            ->implode(', ');

        return view('pages.tankstation', [
            'tankdagen'        => $bedrijf->dagenPerWeek('tankstation_bemand', 'tankstation_onbemand'),
            'metaBeschrijving' => 'Tanken aan de Dorpsstraat in Hummelo: benzine en diesel'.($bemand ? ", bemand $bemand" : '').'. In de shop o.a. motorolie, AdBlue, ruitenwissers en autolampen.',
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
