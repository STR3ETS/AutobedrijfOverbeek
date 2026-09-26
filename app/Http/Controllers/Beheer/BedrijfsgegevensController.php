<?php

namespace App\Http\Controllers\Beheer;

use App\Http\Controllers\Controller;
use App\Http\Requests\BedrijfsgegevensRequest;
use App\Support\Bedrijfsgegevens;

class BedrijfsgegevensController extends Controller
{
    public function edit(Bedrijfsgegevens $bedrijf)
    {
        return view('beheer.bedrijfsgegevens', ['gegevens' => $bedrijf->alles()]);
    }

    public function update(BedrijfsgegevensRequest $request, Bedrijfsgegevens $bedrijf)
    {
        $bedrijf->opslaan($request->validated());

        return back()->with('melding', 'Contactgegevens en openingstijden opgeslagen. Ze staan direct op de website.');
    }
}
