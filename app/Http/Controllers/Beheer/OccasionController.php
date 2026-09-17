<?php

namespace App\Http\Controllers\Beheer;

use App\Http\Controllers\Controller;
use App\Http\Requests\OccasionRequest;
use App\Models\Occasion;
use App\Models\OccasionFoto;
use App\Support\Kenteken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OccasionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $zoek = trim((string) $request->query('zoek'));

        $occasions = Occasion::query()
            ->with('hoofdfoto')
            ->withCount('fotos')
            ->when(array_key_exists($status, Occasion::STATUSSEN), fn ($q) => $q->where('status', $status))
            ->when($zoek !== '', function ($q) use ($zoek) {
                $q->where(fn ($q) => $q
                    ->where('merk', 'like', "%{$zoek}%")
                    ->orWhere('model', 'like', "%{$zoek}%")
                    ->orWhere('uitvoering', 'like', "%{$zoek}%")
                    ->orWhere('kenteken', 'like', '%'.Kenteken::normaliseer($zoek).'%'));
            })
            ->orderByRaw("case status when 'concept' then 0 when 'te_koop' then 1 when 'gereserveerd' then 2 else 3 end")
            ->latest('updated_at')
            ->paginate(25)
            ->withQueryString();

        $aantallen = Occasion::query()
            ->select('status', DB::raw('count(*) as aantal'))
            ->groupBy('status')
            ->pluck('aantal', 'status');

        return view('beheer.occasions.index', compact('occasions', 'aantallen', 'status', 'zoek'));
    }

    public function create()
    {
        // Na een validatiefout dezelfde token houden, zodat al geüploade foto's niet kwijtraken
        $uploadToken = Str::isUuid(old('upload_token')) ? old('upload_token') : (string) Str::uuid();

        return view('beheer.occasions.formulier', [
            'occasion'    => new Occasion(['status' => 'te_koop']),
            'fotos'       => OccasionFoto::whereNull('occasion_id')->where('upload_token', $uploadToken)->orderBy('volgorde')->get(),
            'uploadToken' => $uploadToken,
        ]);
    }

    public function store(OccasionRequest $request)
    {
        $occasion = DB::transaction(function () use ($request) {
            $occasion = new Occasion($request->occasionGegevens());
            $occasion->rdw_data = $this->rdwData($occasion->kenteken);
            $occasion->save();

            $this->koppelFotos($occasion, $request);

            return $occasion;
        });

        return redirect()
            ->route('beheer.occasions.edit', $occasion)
            ->with('melding', $occasion->isZichtbaar() ? 'Occasion opgeslagen en staat nu op de website.' : 'Occasion opgeslagen als '.strtolower($occasion->statusLabel()).'.');
    }

    public function edit(Occasion $occasion)
    {
        return view('beheer.occasions.formulier', [
            'occasion'    => $occasion,
            'fotos'       => $occasion->fotos,
            'uploadToken' => null,
        ]);
    }

    public function update(OccasionRequest $request, Occasion $occasion)
    {
        DB::transaction(function () use ($request, $occasion) {
            $occasion->fill($request->occasionGegevens());

            if ($occasion->isDirty('kenteken') || ! $occasion->rdw_data) {
                $occasion->rdw_data = $this->rdwData($occasion->kenteken);
            }

            $occasion->save();
            $this->koppelFotos($occasion, $request);
        });

        return redirect()->route('beheer.occasions.edit', $occasion)->with('melding', 'Wijzigingen opgeslagen.');
    }

    /** Snel de status wijzigen vanuit het overzicht. */
    public function status(Request $request, Occasion $occasion)
    {
        $request->validate(['status' => ['required', Rule::in(array_keys(Occasion::STATUSSEN))]]);

        $occasion->update(['status' => $request->input('status')]);

        return back()->with('melding', $occasion->titel().' staat nu op "'.$occasion->statusLabel().'".');
    }

    public function destroy(Occasion $occasion)
    {
        $titel = $occasion->titel();
        $occasion->delete();

        return redirect()->route('beheer.occasions.index')->with('melding', "{$titel} is verwijderd.");
    }

    /**
     * Koppelt foto's die vóór het opslaan zijn geüpload en slaat de volgorde op.
     */
    private function koppelFotos(Occasion $occasion, OccasionRequest $request): void
    {
        if ($token = $request->input('upload_token')) {
            OccasionFoto::whereNull('occasion_id')
                ->where('upload_token', $token)
                ->update(['occasion_id' => $occasion->id, 'upload_token' => null]);
        }

        foreach (array_values($request->input('fotos', [])) as $volgorde => $fotoId) {
            OccasionFoto::whereKey($fotoId)
                ->where('occasion_id', $occasion->id)
                ->update(['volgorde' => $volgorde]);
        }
    }

    /** De RDW-gegevens zijn bij het opzoeken van het kenteken al in de cache gezet. */
    private function rdwData(?string $kenteken): ?array
    {
        return $kenteken ? Cache::get("rdw:{$kenteken}")['rdw'] ?? null : null;
    }
}
