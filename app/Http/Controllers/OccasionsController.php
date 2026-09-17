<?php

namespace App\Http\Controllers;

use App\Models\Occasion;
use Illuminate\Http\Request;

class OccasionsController extends Controller
{
    private const SORTERINGEN = [
        'nieuwste'   => 'Nieuwste eerst',
        'prijs-laag' => 'Prijs laag - hoog',
        'prijs-hoog' => 'Prijs hoog - laag',
        'km-laag'    => 'Kilometerstand laag - hoog',
        'bouwjaar'   => 'Bouwjaar nieuw - oud',
    ];

    public function index(Request $request)
    {
        $sortering = array_key_exists($request->query('sorteer'), self::SORTERINGEN) ? $request->query('sorteer') : 'nieuwste';

        $occasions = Occasion::zichtbaar()
            ->with('hoofdfoto')
            ->when($request->query('merk'), fn ($q, $merk) => $q->where('merk', $merk))
            ->when($request->query('brandstof'), fn ($q, $brandstof) => $q->where('brandstof', $brandstof))
            ->tap(fn ($q) => match ($sortering) {
                'prijs-laag' => $q->orderByRaw('prijs is null')->orderBy('prijs'),
                'prijs-hoog' => $q->orderByDesc('prijs'),
                'km-laag'    => $q->orderByRaw('kilometerstand is null')->orderBy('kilometerstand'),
                'bouwjaar'   => $q->orderByDesc('bouwjaar'),
                default      => $q->orderByDesc('uitgelicht')->orderByDesc('gepubliceerd_op'),
            })
            ->get();

        return view('occasions.index', [
            'occasions'    => $occasions,
            'merken'       => Occasion::zichtbaar()->distinct()->orderBy('merk')->pluck('merk'),
            'brandstoffen' => Occasion::zichtbaar()->whereNotNull('brandstof')->distinct()->orderBy('brandstof')->pluck('brandstof'),
            'sorteringen'  => self::SORTERINGEN,
            'sortering'    => $sortering,
        ]);
    }

    public function show(Request $request, Occasion $occasion)
    {
        // Concepten zijn alleen als voorbeeld zichtbaar voor ingelogde medewerkers
        abort_if($occasion->status === 'concept' && ! $request->user(), 404);

        // Oude of verkeerd getypte links doorsturen naar de juiste URL
        if ($request->route()->originalParameter('occasion') !== $occasion->getRouteKey()) {
            return redirect()->route('occasions.show', $occasion, 301);
        }

        $occasion->load('fotos');

        $meer = Occasion::zichtbaar()
            ->with('hoofdfoto')
            ->whereKeyNot($occasion->id)
            ->orderByRaw('merk = ? desc', [$occasion->merk])
            ->latest('gepubliceerd_op')
            ->limit(4)
            ->get();

        return view('occasions.show', compact('occasion', 'meer'));
    }
}
