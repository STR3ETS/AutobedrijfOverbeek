<?php

namespace App\Services;

use App\Support\Kenteken;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Haalt voertuiggegevens op uit de open data van de RDW (geen API-sleutel nodig).
 */
class RdwService
{
    private const VOERTUIGEN_URL = 'https://opendata.rdw.nl/resource/m9d7-ebf2.json';
    private const BRANDSTOF_URL  = 'https://opendata.rdw.nl/resource/8ys7-d773.json';

    /** Merken die niet netjes als "Hoofdletter + kleine letters" geschreven worden. */
    private const MERKEN = [
        'BMW' => 'BMW', 'MG' => 'MG', 'DS' => 'DS', 'BYD' => 'BYD', 'MINI' => 'MINI', 'SEAT' => 'SEAT',
        'CITROEN' => 'Citroën', 'LYNK & CO' => 'Lynk & Co', 'KIA' => 'Kia', 'SSANGYONG' => 'SsangYong',
    ];

    /** Afkortingen die in typenamen in hoofdletters horen te blijven. */
    private const AFKORTINGEN = ['GTI', 'GTD', 'GTE', 'TDI', 'TSI', 'TFSI', 'CDI', 'AMG', 'RS', 'GT', 'GTS', 'SW', 'EV', 'XL', 'AWD', 'HDI', 'DCI', 'SUV', 'ST'];

    /**
     * @return array{velden: array<string, mixed>, waarschuwingen: list<string>, rdw: array}|null
     *
     * @throws RuntimeException als de RDW niet bereikbaar is
     */
    public function zoek(string $kenteken): ?array
    {
        $kenteken = Kenteken::normaliseer($kenteken);

        if (strlen($kenteken) < 4 || strlen($kenteken) > 8) {
            return null;
        }

        $cacheKey = "rdw:{$kenteken}";

        if ($gevonden = Cache::get($cacheKey)) {
            return $gevonden;
        }

        [$voertuigen, $brandstoffen] = Http::pool(fn ($pool) => [
            $pool->timeout(8)->acceptJson()->get(self::VOERTUIGEN_URL, ['kenteken' => $kenteken]),
            $pool->timeout(8)->acceptJson()->get(self::BRANDSTOF_URL, ['kenteken' => $kenteken]),
        ]);

        if (! $voertuigen instanceof Response || $voertuigen->failed()) {
            throw new RuntimeException('De RDW is op dit moment niet bereikbaar.');
        }

        $voertuig = $voertuigen->json()[0] ?? null;

        if (! $voertuig) {
            return null;
        }

        $brandstof = $brandstoffen instanceof Response && $brandstoffen->successful() ? $brandstoffen->json() : [];

        $resultaat = [
            'velden'         => $this->velden($voertuig, $brandstof),
            'waarschuwingen' => $this->waarschuwingen($voertuig),
            'rdw'            => ['voertuig' => $voertuig, 'brandstof' => $brandstof],
        ];

        Cache::put($cacheKey, $resultaat, now()->addHours(12));

        return $resultaat;
    }

    private function velden(array $v, array $brandstof): array
    {
        $merk = $this->merk($v['merk'] ?? '');
        $eersteToelating = $this->datum($v['datum_eerste_toelating'] ?? null);

        return array_filter([
            'kenteken'               => $v['kenteken'] ?? null,
            'merk'                   => $merk,
            'model'                  => $this->model($v['handelsbenaming'] ?? '', $v['merk'] ?? ''),
            'bouwjaar'               => $eersteToelating ? (int) substr($eersteToelating, 0, 4) : null,
            'datum_eerste_toelating' => $eersteToelating,
            'brandstof'              => $this->brandstof($brandstof),
            'carrosserie'            => $this->carrosserie($v['inrichting'] ?? null),
            'kleur'                  => $this->kleur($v['eerste_kleur'] ?? null),
            'aantal_deuren'          => $this->getal($v['aantal_deuren'] ?? null),
            'aantal_zitplaatsen'     => $this->getal($v['aantal_zitplaatsen'] ?? null),
            'vermogen_kw'            => $this->vermogen($brandstof),
            'cilinderinhoud'         => $this->getal($v['cilinderinhoud'] ?? null),
            'aantal_cilinders'       => $this->getal($v['aantal_cilinders'] ?? null),
            'gewicht'                => $this->getal($v['massa_rijklaar'] ?? null),
            'trekgewicht_geremd'     => $this->getal($v['maximum_trekken_massa_geremd'] ?? null),
            'energielabel'           => $v['zuinigheidsclassificatie'] ?? null,
            'apk_tot'                => $this->datum($v['vervaldatum_apk'] ?? null),
        ], fn ($waarde) => $waarde !== null && $waarde !== '');
    }

    private function waarschuwingen(array $v): array
    {
        $waarschuwingen = [];

        if (($v['openstaande_terugroepactie_indicator'] ?? '') === 'Ja') {
            $waarschuwingen[] = 'Er staat een terugroepactie open voor dit voertuig.';
        }

        if (str_contains(strtolower($v['tellerstandoordeel'] ?? ''), 'onlogisch')) {
            $waarschuwingen[] = 'De RDW beoordeelt de tellerstand als onlogisch.';
        }

        if (($v['export_indicator'] ?? '') === 'Ja') {
            $waarschuwingen[] = 'Dit voertuig staat geregistreerd als geëxporteerd.';
        }

        if (($v['taxi_indicator'] ?? '') === 'Ja') {
            $waarschuwingen[] = 'Dit voertuig is als taxi geregistreerd (geweest).';
        }

        if (($v['voertuigsoort'] ?? 'Personenauto') !== 'Personenauto') {
            $waarschuwingen[] = 'Voertuigsoort volgens RDW: '.$v['voertuigsoort'].'.';
        }

        return $waarschuwingen;
    }

    private function merk(string $merk): string
    {
        $merk = trim($merk);

        return self::MERKEN[strtoupper($merk)]
            ?? Str::of(strtolower($merk))->title()->toString();
    }

    /** "VOLKSWAGEN GOLF GTI" → "Golf GTI", "C3 AIRCROSS" → "C3 Aircross" */
    private function model(string $handelsbenaming, string $merk): string
    {
        $model = trim($handelsbenaming);

        if ($merk !== '' && Str::startsWith(strtoupper($model), strtoupper($merk).' ')) {
            $model = trim(substr($model, strlen($merk)));
        }

        return collect(preg_split('/\s+/', $model))
            ->filter()
            ->map(function (string $woord) {
                $hoofdletters = strtoupper($woord);

                if (preg_match('/\d/', $woord) || in_array($hoofdletters, self::AFKORTINGEN, true)) {
                    return $hoofdletters;
                }

                return Str::of(strtolower($woord))->ucfirst()->toString();
            })
            ->implode(' ');
    }

    /** RDW levert per brandstof een regel; een hybride heeft er twee. */
    private function brandstof(array $regels): ?string
    {
        $soorten = collect($regels)->pluck('brandstof_omschrijving')->filter()->unique()->values();

        if ($soorten->isEmpty()) {
            return null;
        }

        $hybrideKlasse = collect($regels)->pluck('klasse_hybride_elektrisch_voertuig')->filter()->first();

        if ($soorten->contains('Elektriciteit') && $soorten->count() > 1) {
            return $hybrideKlasse === 'OVC-HEV' ? 'Plug-in hybride' : 'Hybride';
        }

        if ($hybrideKlasse === 'NOVC-HEV') {
            return 'Hybride';
        }

        foreach (['LPG', 'CNG', 'Waterstof'] as $gas) {
            if ($soorten->contains($gas)) {
                return $gas;
            }
        }

        return match ($soorten->first()) {
            'Elektriciteit' => 'Elektrisch',
            'Benzine'       => 'Benzine',
            'Diesel'        => 'Diesel',
            default         => $soorten->first(),
        };
    }

    private function vermogen(array $regels): ?int
    {
        $kw = collect($regels)
            ->flatMap(fn ($regel) => [
                $regel['nettomaximumvermogen'] ?? null,
                $regel['netto_max_vermogen_elektrisch'] ?? null,
            ])
            ->filter(fn ($waarde) => is_numeric($waarde) && $waarde > 0)
            ->map(fn ($waarde) => (int) round((float) $waarde))
            ->max();

        return $kw ?: null;
    }

    private function carrosserie(?string $inrichting): ?string
    {
        if (! $inrichting || $inrichting === 'Niet geregistreerd') {
            return null;
        }

        return match (strtolower($inrichting)) {
            'mpv'            => 'MPV',
            'stationwagen'   => 'Stationwagen',
            'terreinvoertuig' => 'SUV / Terreinwagen',
            'coupe'          => 'Coupé',
            default          => Str::ucfirst(strtolower($inrichting)),
        };
    }

    private function kleur(?string $kleur): ?string
    {
        if (! $kleur || $kleur === 'Niet geregistreerd' || $kleur === 'DIVERSEN') {
            return null;
        }

        return Str::ucfirst(strtolower($kleur));
    }

    private function datum(?string $waarde): ?string
    {
        if (! $waarde || ! preg_match('/^(\d{4})(\d{2})(\d{2})$/', $waarde, $m)) {
            return null;
        }

        return "{$m[1]}-{$m[2]}-{$m[3]}";
    }

    private function getal(mixed $waarde): ?int
    {
        return is_numeric($waarde) && (int) $waarde > 0 ? (int) $waarde : null;
    }
}
