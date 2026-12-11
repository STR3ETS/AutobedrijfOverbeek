<?php

namespace App\Support;

use App\Models\Instelling;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Contactgegevens en openingstijden van het bedrijf, aan te passen via het beheer.
 * In alle views beschikbaar als $bedrijf.
 */
class Bedrijfsgegevens
{
    public const DAGEN = [
        'ma' => 'Maandag',
        'di' => 'Dinsdag',
        'wo' => 'Woensdag',
        'do' => 'Donderdag',
        'vr' => 'Vrijdag',
        'za' => 'Zaterdag',
        'zo' => 'Zondag',
    ];

    public const OPENINGSTIJDEN = [
        'werkplaats'           => 'Werkplaats & verkoop',
        // Onbemand eerst: dat zijn de gewone openingstijden, bemand is voor hulp en contant betalen
        'tankstation_onbemand' => 'Tankstation onbemand',
        'tankstation_bemand'   => 'Tankstation bemand',
    ];

    public const STATUSSEN = [
        'open'     => 'Open',
        'gesloten' => 'Gesloten',
        '24uur'    => '24 uur open',
    ];

    private ?array $waarden = null;

    /** @param  array|null  $opgeslagen  alleen voor tests: gebruik deze waarden in plaats van de database */
    public function __construct(private ?array $opgeslagen = null)
    {
    }

    /** Wat er op de site stond voordat het via het beheer aan te passen was. */
    public static function standaard(): array
    {
        $week = function (array $tijden) {
            $dagen = [];
            foreach (array_keys(self::DAGEN) as $dag) {
                $dagen[$dag] = isset($tijden[$dag])
                    ? ['status' => 'open', 'van' => $tijden[$dag][0], 'tot' => $tijden[$dag][1]]
                    : ['status' => 'gesloten', 'van' => null, 'tot' => null];
            }

            return $dagen;
        };
        $werkdagen = fn (string $van, string $tot, array $dagen) => array_fill_keys($dagen, [$van, $tot]);

        return [
            'telefoon'     => '0314 381 674',
            'email'        => 'info@autobedrijfoverbeek.nl',
            'straat'       => 'Dorpsstraat 4-6',
            'postcode'     => '6999 AC',
            'plaats'       => 'Hummelo',
            'kvk'          => '09025949',
            'facebook'     => 'https://www.facebook.com/autobedrijfoverbeek',
            'afspraak_url' => 'https://www.plan-it-online.com/frontend?ID=1496',
            'occasions_url' => 'https://www.taggle.nl/632279',
            'openingstijden' => [
                'werkplaats' => [
                    'dagen'     => $week($werkdagen('07:30', '18:00', ['ma', 'di', 'wo', 'do', 'vr']) + ['za' => ['07:30', '15:00']]),
                    'opmerking' => null,
                ],
                // Bemand = hulp bij tanken en contant betalen
                'tankstation_bemand' => [
                    'dagen'     => $week($werkdagen('08:00', '17:00', ['ma', 'di', 'wo', 'do', 'vr']) + ['za' => ['08:00', '15:00']]),
                    'opmerking' => 'Voor hulp bij tanken en contant betalen',
                ],
                // Tanken met pin kan elke dag, ook op zondag
                'tankstation_onbemand' => [
                    'dagen'     => $week($werkdagen('07:30', '21:00', array_keys(self::DAGEN))),
                    'opmerking' => null,
                ],
            ],
        ];
    }

    public function alles(): array
    {
        return $this->waarden ??= array_replace_recursive(self::standaard(), $this->opgeslagen ??= $this->uitDatabase());
    }

    public function opslaan(array $gegevens): void
    {
        DB::transaction(function () use ($gegevens) {
            foreach ($gegevens as $sleutel => $waarde) {
                Instelling::updateOrCreate(['sleutel' => $sleutel], ['waarde' => $waarde]);
            }
        });

        $this->opgeslagen = $this->waarden = null;
    }

    public function telefoon(): string
    {
        return $this->alles()['telefoon'];
    }

    public function telefoonLink(): string
    {
        // "+31 (0)314 ..." wordt "+31314...": de (0) hoort niet in een internationaal nummer
        return 'tel:'.preg_replace('/[^\d+]/', '', str_replace('(0)', '', $this->telefoon()));
    }

    public function email(): string
    {
        return $this->alles()['email'];
    }

    public function straat(): string
    {
        return $this->alles()['straat'];
    }

    public function postcode(): string
    {
        return $this->alles()['postcode'];
    }

    public function plaats(): string
    {
        return $this->alles()['plaats'];
    }

    public function kvk(): ?string
    {
        return $this->alles()['kvk'];
    }

    public function facebook(): ?string
    {
        return $this->alles()['facebook'];
    }

    public function afspraakUrl(): string
    {
        return $this->alles()['afspraak_url'];
    }

    /** Het volledige occasion-aanbod op Taggle. */
    public function occasionsUrl(): string
    {
        return $this->alles()['occasions_url'];
    }

    public function routeUrl(): string
    {
        return 'https://maps.google.com/?q='.urlencode("{$this->straat()}, {$this->postcode()} {$this->plaats()}");
    }

    /** Alle dagen van de week, bijv. ['dag' => 'Maandag', 'status' => 'open', 'tijden' => '7:30 – 18:00']. */
    public function openingstijden(string $groep): array
    {
        $regels = [];
        foreach ($this->alles()['openingstijden'][$groep]['dagen'] as $dag => $tijden) {
            $regels[] = ['dag' => self::DAGEN[$dag], 'status' => $tijden['status'], 'tijden' => $this->tijden($tijden)];
        }

        return $regels;
    }

    /** Opeenvolgende dagen met dezelfde tijden samengevoegd, gesloten dagen weggelaten: "Ma t/m vr: 7:30 – 18:00". */
    public function samenvatting(string $groep): array
    {
        $reeksen = [];
        foreach ($this->alles()['openingstijden'][$groep]['dagen'] as $dag => $tijden) {
            $tekst = $tijden['status'] === 'gesloten' ? null : $this->tijden($tijden);
            $laatste = array_key_last($reeksen);

            if ($laatste !== null && $reeksen[$laatste]['tijden'] === $tekst) {
                $reeksen[$laatste]['dagen'][] = $dag;
            } else {
                $reeksen[] = ['dagen' => [$dag], 'tijden' => $tekst];
            }
        }

        $kort = fn (string $dag) => mb_substr(self::DAGEN[$dag], 0, 2);

        return collect($reeksen)
            ->whereNotNull('tijden')
            ->map(fn ($reeks) => [
                'dagen' => match (count($reeks['dagen'])) {
                    1       => $kort($reeks['dagen'][0]),
                    2       => $kort($reeks['dagen'][0]).' en '.mb_strtolower($kort($reeks['dagen'][1])),
                    7       => 'Dagelijks',
                    default => $kort($reeks['dagen'][0]).' t/m '.mb_strtolower($kort(end($reeks['dagen']))),
                },
                'tijden' => $reeks['tijden'],
            ])
            ->values()
            ->all();
    }

    public function opmerking(string $groep): ?string
    {
        return $this->alles()['openingstijden'][$groep]['opmerking'] ?? null;
    }

    /** Een blok zonder enkele open dag wordt niet op de website getoond. */
    public function toonOpeningstijden(string $groep): bool
    {
        return collect($this->alles()['openingstijden'][$groep]['dagen'])->contains(fn ($dag) => $dag['status'] !== 'gesloten');
    }

    /** "elke dag" of "6 dagen per week", over de gegeven blokken samen; leeg als alles dicht is. */
    public function dagenPerWeek(string ...$groepen): string
    {
        $open = collect(array_keys(self::DAGEN))->filter(fn ($dag) => collect($groepen)->contains(
            fn ($groep) => $this->alles()['openingstijden'][$groep]['dagen'][$dag]['status'] !== 'gesloten'
        ))->count();

        return match ($open) {
            0       => '',
            7       => 'elke dag',
            1       => '1 dag per week',
            default => "{$open} dagen per week",
        };
    }

    private function tijden(array $dag): string
    {
        $tijd = fn (string $tijd) => (ltrim(substr($tijd, 0, 2), '0') ?: '0').substr($tijd, 2, 3);
        // sluitingstijd 00:00 = open tot middernacht
        $tot = $dag['tot'] === '00:00' ? '24:00' : ($dag['tot'] ?? '');

        return match ($dag['status']) {
            'gesloten' => 'Gesloten',
            '24uur'    => '24 uur geopend',
            default    => $tijd($dag['van']).' – '.$tijd($tot),
        };
    }

    private function uitDatabase(): array
    {
        try {
            return Instelling::pluck('waarde', 'sleutel')->all();
        } catch (QueryException $e) {
            // Bijv. migratie nog niet gedraaid: toon dan de standaardgegevens in plaats van een foutpagina
            report($e);

            return [];
        }
    }
}
