<?php

namespace App\Http\Controllers\Beheer;

use App\Http\Controllers\Controller;
use App\Models\Occasion;
use App\Services\RdwService;
use App\Support\Kenteken;
use RuntimeException;

class RdwController extends Controller
{
    public function __invoke(string $kenteken, RdwService $rdw)
    {
        $kenteken = Kenteken::normaliseer($kenteken);

        try {
            $resultaat = $rdw->zoek($kenteken);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 503);
        }

        if (! $resultaat) {
            return response()->json(['message' => 'Kenteken '.Kenteken::opmaken($kenteken).' is niet gevonden bij de RDW.'], 404);
        }

        $bestaand = Occasion::where('kenteken', $kenteken)->first();

        return response()->json([
            'kenteken'       => Kenteken::opmaken($kenteken),
            'velden'         => $resultaat['velden'],
            'waarschuwingen' => $resultaat['waarschuwingen'],
            'bestaand'       => $bestaand ? [
                'id'    => $bestaand->id,
                'titel' => $bestaand->titel(),
                'url'   => route('beheer.occasions.edit', $bestaand),
            ] : null,
        ]);
    }
}
