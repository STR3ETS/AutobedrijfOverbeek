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
        return view('pages.tankstation', [
            'tankdagen' => $bedrijf->dagenPerWeek('tankstation_bemand', 'tankstation_onbemand'),
        ]);
    }

    public function taxiVerhuur()
    {
        return view('pages.taxi-verhuur');
    }
}
