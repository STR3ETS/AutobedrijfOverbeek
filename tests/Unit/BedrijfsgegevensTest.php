<?php

namespace Tests\Unit;

use App\Support\Bedrijfsgegevens;
use PHPUnit\Framework\TestCase;

class BedrijfsgegevensTest extends TestCase
{
    private function werkplaats(array $dagen): Bedrijfsgegevens
    {
        return new Bedrijfsgegevens(['openingstijden' => ['werkplaats' => ['dagen' => $dagen]]]);
    }

    public function test_opeenvolgende_dagen_met_dezelfde_tijden_worden_samengevoegd(): void
    {
        $bedrijf = $this->werkplaats([
            'wo' => ['status' => 'gesloten'],
            'zo' => ['status' => '24uur'],
        ]);

        $this->assertSame([
            ['dagen' => 'Ma en di', 'tijden' => '7:30 – 18:00'],
            ['dagen' => 'Do en vr', 'tijden' => '7:30 – 18:00'],
            ['dagen' => 'Za', 'tijden' => '7:30 – 15:00'],
            ['dagen' => 'Zo', 'tijden' => '24 uur geopend'],
        ], $bedrijf->samenvatting('werkplaats'));
    }

    public function test_standaard_samenvatting_en_dagen_per_week(): void
    {
        $bedrijf = new Bedrijfsgegevens([]);

        $this->assertSame([
            ['dagen' => 'Ma t/m vr', 'tijden' => '7:30 – 18:00'],
            ['dagen' => 'Za', 'tijden' => '7:30 – 15:00'],
        ], $bedrijf->samenvatting('werkplaats'));
        $this->assertSame('elke dag', $bedrijf->dagenPerWeek('tankstation_bemand', 'tankstation_onbemand'));
        $this->assertSame('6 dagen per week', $bedrijf->dagenPerWeek('tankstation_bemand'));
        $this->assertSame([['dagen' => 'Dagelijks', 'tijden' => '7:30 – 21:00']], $bedrijf->samenvatting('tankstation_onbemand'));
    }

    public function test_tijden_en_links_worden_netjes_opgemaakt(): void
    {
        $bedrijf = new Bedrijfsgegevens([
            'telefoon' => '+31 (0)314 - 381 674',
            'openingstijden' => ['werkplaats' => ['dagen' => ['ma' => ['status' => 'open', 'van' => '08:05', 'tot' => '12:30']]]],
        ]);

        $this->assertSame('tel:+31314381674', $bedrijf->telefoonLink());
        $this->assertSame(['dag' => 'Maandag', 'status' => 'open', 'tijden' => '8:05 – 12:30'], $bedrijf->openingstijden('werkplaats')[0]);
        $this->assertSame(['dag' => 'Zondag', 'status' => 'gesloten', 'tijden' => 'Gesloten'], $bedrijf->openingstijden('werkplaats')[6]);
        $this->assertStringStartsWith('https://maps.google.com/?q=Dorpsstraat+4-6%2C+6999+AC+Hummelo', $bedrijf->routeUrl());
    }

    public function test_alles_dicht_geeft_geen_dagen_per_week(): void
    {
        $dicht = array_fill_keys(array_keys(Bedrijfsgegevens::DAGEN), ['status' => 'gesloten', 'van' => null, 'tot' => null]);
        $bedrijf = new Bedrijfsgegevens(['openingstijden' => ['tankstation_onbemand' => ['dagen' => $dicht]]]);

        $this->assertSame('', $bedrijf->dagenPerWeek('tankstation_onbemand'));
        $this->assertFalse($bedrijf->toonOpeningstijden('tankstation_onbemand'));
    }
}
