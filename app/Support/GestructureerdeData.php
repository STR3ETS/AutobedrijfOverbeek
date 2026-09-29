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

    /** Het bedrijf zelf, met het tankstation als afdeling. */
    public static function organisatie(Bedrijfsgegevens $bedrijf): array
    {
        $openingstijden = $bedrijf->alles()['openingstijden'];
        $adres = [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $bedrijf->straat(),
            'postalCode'      => $bedrijf->postcode(),
            'addressLocality' => $bedrijf->plaats(),
            'addressCountry'  => 'NL',
        ];

        return array_filter([
            '@type'     => 'AutoRepair',
            '@id'       => self::organisatieId(),
            'name'      => 'Autobedrijf Overbeek',
            'url'       => Seo::url('/'),
            'logo'      => Seo::url('/assets/logo-overbeek-zwart.png'),
            'image'     => Seo::url('/assets/foto/autobedrijf-overbeek-werkplaats.jpg'),
            'telephone' => self::telefoon($bedrijf),
            'email'     => $bedrijf->email(),
            'address'   => $adres,
            'openingHoursSpecification' => self::openingstijden($openingstijden['werkplaats']['dagen']),
            'sameAs'    => array_values(array_filter([$bedrijf->facebook()])),
            'department' => [
                array_filter([
                    '@type'     => 'GasStation',
                    'name'      => 'Tankstation Overbeek',
                    'url'       => Seo::url('/tankstation'),
                    'telephone' => self::telefoon($bedrijf),
                    'address'   => $adres,
                    // Bemand en onbemand los, zodat een gat tussen beide niet als open wordt gepubliceerd
                    'openingHoursSpecification' => array_merge(
                        self::openingstijden($openingstijden['tankstation_bemand']['dagen']),
                        self::openingstijden($openingstijden['tankstation_onbemand']['dagen']),
                    ),
                ]),
            ],
        ]);
    }

    /** Personenvervoer is een dienst van het bedrijf, geen afdeling. */
    public static function taxi(): array
    {
        return [
            '@type'    => 'TaxiService',
            'name'     => 'Overbeek Personenvervoer',
            'url'      => Seo::url('/taxi-verhuur'),
            'provider' => ['@id' => self::organisatieId()],
        ];
    }

    /** Met landcode, zoals Google dat voor bedrijfsgegevens vraagt: "0314 381 674" wordt "+31 314 381 674". */
    private static function telefoon(Bedrijfsgegevens $bedrijf): string
    {
        $nummer = str_replace('(0)', '', $bedrijf->telefoon());

        return str_starts_with($nummer, '0') ? '+31 '.substr($nummer, 1) : $nummer;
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
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect(array_keys($kruimels))->map(fn ($naam, $index) => [
                '@type'    => 'ListItem',
                'position' => $index + 1,
                'name'     => $naam,
                'item'     => $kruimels[$naam],
            ])->all(),
        ];
    }

    /** Eén <script type="application/ld+json">-inhoud met alle items in een @graph. */
    public static function json(array ...$items): string
    {
        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => array_values(array_filter($items))],
            // Ongeldige tekens (bijv. uit geplakte tekst) vervangen i.p.v. een lege JSON-LD
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE
        ) ?: '{}';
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
}
