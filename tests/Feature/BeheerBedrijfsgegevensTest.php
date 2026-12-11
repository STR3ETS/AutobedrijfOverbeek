<?php

namespace Tests\Feature;

use App\Models\Instelling;
use App\Models\User;
use App\Support\Bedrijfsgegevens;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeheerBedrijfsgegevensTest extends TestCase
{
    use RefreshDatabase;

    /** Het formulier zoals het nu is ingevuld, met eventuele wijzigingen. */
    private function formulier(array $wijzigingen = []): array
    {
        return array_replace_recursive(Bedrijfsgegevens::standaard(), $wijzigingen);
    }

    public function test_gasten_worden_naar_inloggen_gestuurd(): void
    {
        $this->get('/beheer/bedrijfsgegevens')->assertRedirect(route('beheer.inloggen'));
        $this->put('/beheer/bedrijfsgegevens', $this->formulier())->assertRedirect(route('beheer.inloggen'));
        $this->assertSame(0, Instelling::count());
    }

    public function test_website_toont_standaardgegevens_zolang_er_niets_is_opgeslagen(): void
    {
        $this->get('/over-ons')->assertOk()
            ->assertSee('href="tel:0314381674"', false)
            ->assertSee('0314 381 674')
            ->assertSee('mailto:info@autobedrijfoverbeek.nl', false)
            ->assertSee('KVK: 09025949')
            ->assertSee('Ma t/m vr: 7:30 – 18:00')
            ->assertSee('Za: 7:30 – 15:00')
            ->assertSee('Ma t/m vr: 8:00 – 17:00')
            ->assertSee('Dagelijks: 7:30 – 21:00')
            ->assertSee('https://www.plan-it-online.com/frontend?ID=1496', false)
            ->assertSee('Tankstation onbemand');

        $this->get('/tankstation')->assertOk()
            ->assertSee('elke dag geopend')
            ->assertSee('Bemand')
            ->assertSee('Onbemand')
            ->assertSee('Voor hulp bij tanken en contant betalen');
    }

    public function test_beheerpagina_toont_huidige_gegevens(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/beheer/bedrijfsgegevens')->assertOk()
            ->assertSee('value="0314 381 674"', false)
            ->assertSee('Openingstijden tankstation onbemand')
            ->assertSee('Contact &amp; openingstijden', false);
    }

    public function test_wijzigingen_staan_direct_op_de_website(): void
    {
        $this->actingAs(User::factory()->create());

        $gesloten = ['status' => 'gesloten'];
        $heleDag = ['status' => '24uur'];

        $this->put('/beheer/bedrijfsgegevens', $this->formulier([
            'telefoon'     => '0314 999 888',
            'email'        => 'balie@example.nl',
            'afspraak_url' => 'https://example.nl/afspraak',
            'occasions_url' => 'https://www.taggle.nl/123456',
            'openingstijden' => [
                // tijden van een gesloten dag worden genegeerd, ook als ze nog zijn meegestuurd
                'werkplaats'           => ['dagen' => ['za' => $gesloten], 'opmerking' => 'Op feestdagen gesloten'],
                'tankstation_onbemand' => ['dagen' => array_fill_keys(array_keys(Bedrijfsgegevens::DAGEN), $heleDag)],
            ],
        ]))->assertSessionHasNoErrors()->assertRedirect()->assertSessionHas('melding');

        $this->get('/')->assertOk()
            ->assertSee('href="tel:0314999888"', false)
            ->assertSee('0314 999 888')
            ->assertSee('mailto:balie@example.nl', false)
            ->assertSee('https://example.nl/afspraak', false)
            ->assertSee('https://www.taggle.nl/123456', false)
            ->assertDontSee('taggle.nl/632279')
            ->assertDontSee('0314 381 674')
            ->assertDontSee('plan-it-online.com')
            ->assertDontSee('Za: 7:30 – 15:00')
            ->assertSee('Op feestdagen gesloten')
            ->assertSee('Tankstation onbemand')
            ->assertSee('Dagelijks: 24 uur geopend');

        $this->get('/tankstation')->assertOk()
            ->assertSee('elke dag geopend')
            ->assertSee('Onbemand')
            ->assertSee('24 uur geopend');

        $this->get('/diensten/apk')->assertOk()->assertSee('https://example.nl/afspraak', false);
    }

    public function test_open_tot_middernacht_kan_met_00_00(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put('/beheer/bedrijfsgegevens', $this->formulier([
            'openingstijden' => ['tankstation_onbemand' => ['dagen' => ['wo' => ['status' => 'open', 'van' => '06:00', 'tot' => '00:00']]]],
        ]))->assertSessionHasNoErrors();

        $this->get('/tankstation')->assertOk()->assertSee('Onbemand')->assertSee('6:00 – 24:00');
    }

    public function test_lege_facebook_en_kvk_worden_niet_getoond(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put('/beheer/bedrijfsgegevens', $this->formulier(['facebook' => '', 'kvk' => '']))->assertSessionHasNoErrors();

        $this->get('/')->assertDontSee('facebook.com/autobedrijfoverbeek')->assertDontSee('KVK:');
    }

    public function test_ongeldige_invoer_wordt_niet_opgeslagen(): void
    {
        $this->actingAs(User::factory()->create());
        $maandag = 'openingstijden.werkplaats.dagen.ma';

        $this->from('/beheer/bedrijfsgegevens')->put('/beheer/bedrijfsgegevens', $this->formulier([
            'email'        => 'info@autobedrijf',
            'afspraak_url' => 'http://onveilig.nl',
            'telefoon'     => '---',
            'kvk'          => '0902594',
            'openingstijden' => [
                'werkplaats'         => ['dagen' => ['ma' => ['van' => null], 'di' => ['van' => '18:00', 'tot' => '08:00']]],
                'tankstation_bemand' => ['dagen' => ['wo' => ['status' => 'soms']]],
            ],
        ]))
            ->assertRedirect('/beheer/bedrijfsgegevens')
            ->assertSessionHasErrors([
                'email', 'afspraak_url', 'telefoon',
                'kvk' => 'Het KVK-nummer bestaat uit 8 cijfers.',
                "$maandag.van",
                'openingstijden.werkplaats.dagen.di.tot' => 'De sluitingstijd moet na de openingstijd liggen. Open tot middernacht? Kies 00:00.',
                'openingstijden.tankstation_bemand.dagen.wo.status',
            ]);

        $this->assertSame(0, Instelling::count());
    }
}
