<?php

namespace App\Support;

use App\Models\Occasion;

/**
 * Schema.org JSON-LD. Staat bewust in PHP en niet in Blade: Blade leest '@context' als eigen directive.
 * Alle gegevens komen uit wat ook zichtbaar op de site staat (Bedrijfsgegevens, occasions, diensten).
 */
class GestructureerdeData
{
    private const WEEKDAGEN = [
        'ma' => 'Monday', 'di' => 'Tuesday', 'wo' => 'Wednesday', 'do' => 'Thursday',
        'vr' => 'Friday', 'za' => 'Saturday', 'zo' => 'Sunday',
    ];

    public static function organisatieId(): string
    {
        return Seo::url('/').'#organisatie';
    }

    /** Het bedrijf zelf, met het tankstation en het personenvervoer als afdelingen. */
    public static function organisatie(Bedrijfsgegevens $bedrijf): array
    {
        $adres = [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $bedrijf->straat(),
            'postalCode'      => $bedrijf->postcode(),
            'addressLocality' => $bedrijf->plaats(),
            'addressCountry'  => 'NL',
        ];
        $tankstation = self::samengevoegd($bedrijf->alles()['openingstijden'], ['tankstation_bemand', 'tankstation_onbemand']);

        return array_filter([
            '@type'     => 'AutoRepair',
            '@id'       => self::organisatieId(),
            'name'      => 'Autobedrijf Overbeek',
            'url'       => Seo::url('/'),
            'logo'      => Seo::url('/assets/logo-overbeek-zwart.png'),
            'image'     => Seo::url('/assets/under-car.jpg'),
            'telephone' => $bedrijf->telefoon(),
            'email'     => $bedrijf->email(),
            'address'   => $adres,
            'openingHoursSpecification' => self::openingstijden($bedrijf->alles()['openingstijden']['werkplaats']['dagen']),
            'sameAs'    => array_values(array_filter([$bedrijf->facebook()])),
            'department' => [
                array_filter([
                    '@type'     => 'GasStation',
                    'name'      => 'Tankstation Overbeek',
                    'url'       => Seo::url('/tankstation'),
                    'telephone' => $bedrijf->telefoon(),
                    'address'   => $adres,
                    'openingHoursSpecification' => self::openingstijden($tankstation),
                ]),
                [
                    '@type'     => 'TaxiService',
                    'name'      => 'Overbeek Personenvervoer',
                    'url'       => Seo::url('/taxi-verhuur'),
                    'provider'  => ['@id' => self::organisatieId()],
                ],
            ],
        ]);
    }

    public static function dienst(string $naam, string $url): array
    {
        return [
            '@type'       => 'Service',
            'name'        => $naam,
            'serviceType' => $naam,
            'url'         => $url,
            'provider'    => ['@id' => self::organisatieId()],
        ];
    }

    public static function occasion(Occasion $occasion, string $titel, string $url): array
    {
        return array_filter([
            '@type' => 'Car',
            'name'  => $titel,
            'url'   => $url,
            'brand' => ['@type' => 'Brand', 'name' => $occasion->merk],
            'model' => $occasion->model,
            'vehicleModelDate' => $occasion->bouwjaar ? (string) $occasion->bouwjaar : null,
            'fuelType' => $occasion->brandstof,
            'vehicleTransmission' => $occasion->transmissie,
            'color' => $occasion->kleur,
            'mileageFromOdometer' => $occasion->kilometerstand !== null
                ? ['@type' => 'QuantitativeValue', 'value' => $occasion->kilometerstand, 'unitCode' => 'KMT']
                : null,
            'image' => $occasion->fotos->map(fn ($foto) => Seo::url($foto->url()))->all() ?: null,
            'offers' => $occasion->prijs ? [
                '@type'         => 'Offer',
                'price'         => $occasion->prijs,
                'priceCurrency' => 'EUR',
                'url'           => $url,
                'availability'  => $occasion->status === 'te_koop' ? 'https://schema.org/InStock' : 'https://schema.org/SoldOut',
                'seller'        => ['@id' => self::organisatieId()],
            ] : null,
        ]);
    }

    /** @param  array<string, string>  $kruimels  naam => url, in volgorde */
    public static function kruimelpad(array $kruimels): array
    {
        $positie = 0;

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($kruimels)->map(fn ($url, $naam) => [
                '@type'    => 'ListItem',
                'position' => ++$positie,
                'name'     => $naam,
                'item'     => $url,
            ])->values()->all(),
        ];
    }

    /** Eén <script type="application/ld+json">-inhoud met alle items in een @graph. */
    public static function json(array ...$items): string
    {
        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => array_values(array_filter($items))],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
        );
    }

    /** Dagen met dezelfde tijden samen in één OpeningHoursSpecification. */
    private static function openingstijden(array $dagen): array
    {
        $groepen = [];
        foreach ($dagen as $dag => $tijden) {
            [$open, $dicht] = match ($tijden['status']) {
                'gesloten' => [null, null],
                '24uur'    => ['00:00', '23:59'],
                default    => [$tijden['van'], $tijden['tot'] === '00:00' ? '23:59' : $tijden['tot']],
            };
            if ($open !== null) {
                $groepen["$open-$dicht"] ??= ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => [], 'opens' => $open, 'closes' => $dicht];
                $groepen["$open-$dicht"]['dayOfWeek'][] = self::WEEKDAGEN[$dag];
            }
        }

        return array_values($groepen);
    }

    /** Wanneer je kunt tanken: bemand of onbemand, per dag de vroegste opening en laatste sluiting. */
    private static function samengevoegd(array $openingstijden, array $groepen): array
    {
        $dagen = [];
        foreach (array_keys(self::WEEKDAGEN) as $dag) {
            $open = collect($groepen)->map(fn ($groep) => $openingstijden[$groep]['dagen'][$dag])
                ->reject(fn ($tijden) => $tijden['status'] === 'gesloten');

            $dagen[$dag] = match (true) {
                $open->isEmpty()                                  => ['status' => 'gesloten'],
                $open->contains(fn ($t) => $t['status'] === '24uur') => ['status' => '24uur'],
                default => [
                    'status' => 'open',
                    'van'    => $open->min('van'),
                    'tot'    => $open->contains(fn ($t) => $t['tot'] === '00:00') ? '00:00' : $open->max('tot'),
                ],
            };
        }

        return $dagen;
    }
}
