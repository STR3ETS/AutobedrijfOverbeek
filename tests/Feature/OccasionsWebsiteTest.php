<?php

namespace Tests\Feature;

use App\Models\Occasion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OccasionsWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_alleen_zichtbare_occasions_op_de_website(): void
    {
        Occasion::create(['merk' => 'Citroën', 'model' => 'C3 Aircross', 'status' => 'te_koop', 'prijs' => 13750, 'kilometerstand' => 88273, 'bouwjaar' => 2019]);
        Occasion::create(['merk' => 'Toyota', 'model' => 'Yaris', 'status' => 'gereserveerd']);
        Occasion::create(['merk' => 'Opel', 'model' => 'Corsa', 'status' => 'concept']);
        Occasion::create(['merk' => 'Ford', 'model' => 'Fiesta', 'status' => 'verkocht']);

        $this->get('/')->assertOk()->assertSee('Citroën C3 Aircross')->assertSee('€ 13.750')->assertSee('88.273')
            ->assertSee('Toyota Yaris')->assertDontSee('Opel Corsa')->assertDontSee('Ford Fiesta');

        $this->get('/occasions')->assertOk()->assertSee('Citroën C3 Aircross')->assertSee('Gereserveerd')
            ->assertDontSee('Opel Corsa')->assertDontSee('Ford Fiesta');

        $this->get('/occasions?merk=Toyota')->assertOk()->assertSee('Toyota Yaris')->assertDontSee('Citroën C3 Aircross');
    }

    public function test_occasions_in_het_menu_gaat_naar_eigen_pagina_met_knop_naar_taggle(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('href="'.route('occasions.index').'"', false)
            ->assertSee('href="https://www.taggle.nl/632279" target="_blank" rel="noopener"', false);

        $this->get('/occasions')->assertOk()->assertSee('href="https://www.taggle.nl/632279" target="_blank" rel="noopener"', false);
    }

    public function test_detailpagina(): void
    {
        $occasion = Occasion::create([
            'merk' => 'Citroën', 'model' => 'C3 Aircross', 'uitvoering' => '1.2 PureTech S&S Shine', 'status' => 'te_koop',
            'kenteken' => 'AB123C', 'vermogen_kw' => 81, 'opties' => "Airco\nNavigatie", 'omschrijving' => 'Mooie auto <script>',
        ]);
        $andere = Occasion::create(['merk' => 'Toyota', 'model' => 'Yaris', 'status' => 'te_koop']);

        $this->assertSame("{$occasion->id}-citroen-c3-aircross-12-puretech-ss-shine", $occasion->getRouteKey());

        $this->get(route('occasions.show', $occasion))
            ->assertOk()
            ->assertSee('1.2 PureTech S&amp;S Shine', false)
            ->assertSee('110 pk (81 kW)')
            ->assertSee('AB-123-C')
            ->assertSee('Navigatie')
            ->assertSee('Mooie auto &lt;script&gt;', false)
            ->assertSee('Toyota Yaris');

        $this->get('/occasions/'.$occasion->id.'-oude-naam')->assertRedirect(route('occasions.show', $occasion))->assertStatus(301);
        $this->get('/occasions/999-bestaat-niet')->assertNotFound();
    }

    public function test_verkochte_occasion_blijft_bereikbaar(): void
    {
        $occasion = Occasion::create(['merk' => 'Ford', 'model' => 'Fiesta', 'status' => 'verkocht']);

        $this->get(route('occasions.show', $occasion))->assertOk()->assertSee('helaas verkocht');
    }

    public function test_concept_alleen_zichtbaar_voor_ingelogde_medewerkers(): void
    {
        $occasion = Occasion::create(['merk' => 'Opel', 'model' => 'Corsa', 'status' => 'concept']);

        $this->get(route('occasions.show', $occasion))->assertNotFound();

        $this->actingAs(User::factory()->create())
            ->get(route('occasions.show', $occasion))->assertOk()->assertSee('nog niet gepubliceerd');
    }
}
