<?php

namespace Tests\Feature;

use App\Models\Occasion;
use App\Models\OccasionFoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class BeheerOccasionsTest extends TestCase
{
    use RefreshDatabase;

    private function fakeRdw(): void
    {
        Http::fake([
            'opendata.rdw.nl/resource/m9d7-ebf2.json?kenteken=JHP11F' => Http::response([[
                'kenteken' => 'JHP11F', 'voertuigsoort' => 'Personenauto', 'merk' => 'BMW', 'handelsbenaming' => '550E XDRIVE',
                'vervaldatum_apk' => '20290206', 'inrichting' => 'sedan', 'aantal_zitplaatsen' => '5', 'eerste_kleur' => 'ZWART',
                'aantal_cilinders' => '6', 'cilinderinhoud' => '2998', 'massa_rijklaar' => '2230', 'maximum_trekken_massa_geremd' => '2000',
                'datum_eerste_toelating' => '20250206', 'aantal_deuren' => '4', 'openstaande_terugroepactie_indicator' => 'Ja',
                'tellerstandoordeel' => 'Geen oordeel', 'export_indicator' => 'Nee', 'taxi_indicator' => 'Nee',
            ]]),
            'opendata.rdw.nl/resource/8ys7-d773.json?kenteken=JHP11F' => Http::response([
                ['kenteken' => 'JHP11F', 'brandstof_omschrijving' => 'Elektriciteit', 'netto_max_vermogen_elektrisch' => '145.00', 'klasse_hybride_elektrisch_voertuig' => 'OVC-HEV'],
                ['kenteken' => 'JHP11F', 'brandstof_omschrijving' => 'Benzine', 'nettomaximumvermogen' => '230.00', 'klasse_hybride_elektrisch_voertuig' => 'OVC-HEV'],
            ]),
            'opendata.rdw.nl/*' => Http::response([]),
        ]);
    }

    public function test_seeder_maakt_beheerder_eenmalig_aan(): void
    {
        $this->seed();
        $wachtwoord = User::sole()->password;

        $this->seed();

        $gebruiker = User::sole();
        $this->assertSame('info@autobedrijfoverbeek.nl', $gebruiker->email);
        $this->assertSame($wachtwoord, $gebruiker->password);
    }

    public function test_gasten_worden_naar_inloggen_gestuurd(): void
    {
        $this->get('/beheer/occasions')->assertRedirect(route('beheer.inloggen'));
        $this->get('/beheer')->assertRedirect(route('beheer.inloggen'));
    }

    public function test_inloggen_met_juiste_en_onjuiste_gegevens(): void
    {
        $gebruiker = User::factory()->create(['password' => 'geheim123']);

        $this->post('/beheer/inloggen', ['email' => $gebruiker->email, 'password' => 'fout'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/beheer/inloggen', ['email' => $gebruiker->email, 'password' => 'geheim123'])
            ->assertRedirect(route('beheer.occasions.index'));
        $this->assertAuthenticatedAs($gebruiker);
    }

    public function test_inloggen_wordt_geblokkeerd_na_te_veel_pogingen(): void
    {
        $gebruiker = User::factory()->create(['password' => 'geheim123']);

        foreach (range(1, 5) as $poging) {
            $this->post('/beheer/inloggen', ['email' => $gebruiker->email, 'password' => 'fout']);
        }

        $this->post('/beheer/inloggen', ['email' => $gebruiker->email, 'password' => 'geheim123'])
            ->assertSessionHasErrors(['email' => 'Te veel pogingen. Probeer het over 5 minuut opnieuw.']);
        $this->assertGuest();
    }

    public function test_beheerpaginas_laden(): void
    {
        $occasion = Occasion::create(['merk' => 'Volkswagen', 'model' => 'Golf', 'status' => 'te_koop', 'kenteken' => 'AB123C']);
        $this->actingAs(User::factory()->create());

        $this->get('/beheer/occasions')->assertOk()->assertSee('Volkswagen Golf')->assertSee('AB-123-C');
        $this->get('/beheer/occasions?status=verkocht')->assertOk()->assertDontSee('Volkswagen Golf');
        $this->get('/beheer/occasions?zoek=ab-123')->assertOk()->assertSee('Volkswagen Golf');
        $this->get('/beheer/occasions/nieuw')->assertOk()->assertSee('Gegevens ophalen')->assertDontSee('Uitgelicht');
        $this->get(route('beheer.occasions.edit', $occasion))->assertOk()->assertSee('Wijzigingen opslaan');
        $this->get('/beheer/gebruikers')->assertOk();
    }

    public function test_kenteken_opzoeken_vult_gegevens_in(): void
    {
        $this->fakeRdw();
        $this->actingAs(User::factory()->create());

        $this->getJson('/beheer/rdw/jhp-11-f')
            ->assertOk()
            ->assertJsonPath('kenteken', 'JHP-11-F')
            ->assertJsonPath('velden.merk', 'BMW')
            ->assertJsonPath('velden.model', '550E Xdrive')
            ->assertJsonPath('velden.bouwjaar', 2025)
            ->assertJsonPath('velden.brandstof', 'Plug-in hybride')
            ->assertJsonPath('velden.vermogen_kw', 230)
            ->assertJsonPath('velden.carrosserie', 'Sedan')
            ->assertJsonPath('velden.kleur', 'Zwart')
            ->assertJsonPath('velden.apk_tot', '2029-02-06')
            ->assertJsonPath('velden.gewicht', 2230)
            ->assertJsonPath('waarschuwingen.0', 'Er staat een terugroepactie open voor dit voertuig.')
            ->assertJsonPath('bestaand', null);
    }

    public function test_onbekend_kenteken_geeft_melding(): void
    {
        $this->fakeRdw();
        $this->actingAs(User::factory()->create());

        $this->getJson('/beheer/rdw/XX999X')->assertNotFound()->assertJsonPath('message', 'Kenteken XX-999-X is niet gevonden bij de RDW.');
    }

    public function test_kenteken_opzoeken_meldt_bestaande_occasion(): void
    {
        $this->fakeRdw();
        $bestaand = Occasion::create(['merk' => 'BMW', 'model' => '550e', 'kenteken' => 'JHP11F']);
        $this->actingAs(User::factory()->create());

        $this->getJson('/beheer/rdw/JHP11F')->assertOk()->assertJsonPath('bestaand.id', $bestaand->id);
    }

    public function test_occasion_plaatsen_met_vooraf_geuploade_fotos(): void
    {
        Storage::fake('public');
        $this->fakeRdw();
        $this->actingAs(User::factory()->create());
        $token = (string) Str::uuid();

        $this->getJson('/beheer/rdw/JHP11F')->assertOk();

        $eerste = $this->post('/beheer/fotos', ['foto' => UploadedFile::fake()->image('voor.jpg', 3000, 2000), 'upload_token' => $token])
            ->assertCreated()->json('id');
        $tweede = $this->post('/beheer/fotos', ['foto' => UploadedFile::fake()->image('achter.png', 800, 600), 'upload_token' => $token])
            ->assertCreated()->json('id');

        $antwoord = $this->post('/beheer/occasions', [
            'kenteken'       => 'jhp-11-f',
            'status'         => 'te_koop',
            'merk'           => 'BMW',
            'model'          => '550e xDrive',
            'prijs'          => '€ 64.950',
            'kilometerstand' => '12.345 km',
            'transmissie'    => 'Automaat',
            'opties'         => "Navigatie\n\nTrekhaak\n",
            'upload_token'   => $token,
            'fotos'          => [$tweede, $eerste],
        ]);

        $occasion = Occasion::sole();
        $antwoord->assertRedirect(route('beheer.occasions.edit', $occasion));

        $this->assertSame('JHP11F', $occasion->kenteken);
        $this->assertSame(64950, $occasion->prijs);
        $this->assertSame(12345, $occasion->kilometerstand);
        $this->assertNotNull($occasion->gepubliceerd_op);
        $this->assertSame('BMW', $occasion->rdw_data['voertuig']['merk']);
        $this->assertSame(['Navigatie', 'Trekhaak'], $occasion->optieLijst());
        $this->assertSame([$tweede, $eerste], $occasion->fotos->pluck('id')->all());
        $this->assertNull($occasion->fotos->first()->upload_token);

        [$breedte] = getimagesizefromstring(Storage::disk('public')->get(OccasionFoto::find($eerste)->pad));
        $this->assertSame(1920, $breedte);
        Storage::disk('public')->assertExists(OccasionFoto::find($eerste)->thumb_pad);
    }

    public function test_dubbel_kenteken_wordt_geweigerd(): void
    {
        Occasion::create(['merk' => 'BMW', 'model' => '550e', 'kenteken' => 'JHP11F']);
        $this->actingAs(User::factory()->create());

        $this->post('/beheer/occasions', ['kenteken' => 'JHP-11-F', 'status' => 'te_koop', 'merk' => 'BMW', 'model' => 'X'])
            ->assertSessionHasErrors(['kenteken' => 'Dit kenteken staat al in het systeem.']);
    }

    public function test_verplichte_velden_geven_nederlandse_melding(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/beheer/occasions', ['status' => 'te_koop'])
            ->assertSessionHasErrors(['merk' => 'Merk is verplicht.']);
    }

    public function test_status_snel_wijzigen(): void
    {
        $occasion = Occasion::create(['merk' => 'Kia', 'model' => 'Picanto', 'status' => 'concept']);
        $this->actingAs(User::factory()->create());

        $this->assertNull($occasion->gepubliceerd_op);

        $this->patch(route('beheer.occasions.status', $occasion), ['status' => 'verkocht'])->assertRedirect();
        $occasion->refresh();
        $this->assertSame('verkocht', $occasion->status);
        $this->assertNotNull($occasion->verkocht_op);

        $this->patch(route('beheer.occasions.status', $occasion), ['status' => 'te_koop']);
        $occasion->refresh();
        $this->assertNull($occasion->verkocht_op);
        $this->assertNotNull($occasion->gepubliceerd_op);
    }

    public function test_verwijderen_ruimt_fotos_op(): void
    {
        Storage::fake('public');
        $occasion = Occasion::create(['merk' => 'Kia', 'model' => 'Picanto']);
        $this->actingAs(User::factory()->create());

        $fotoId = $this->post('/beheer/fotos', ['foto' => UploadedFile::fake()->image('a.jpg'), 'occasion_id' => $occasion->id])
            ->assertCreated()->json('id');
        $foto = OccasionFoto::find($fotoId);
        Storage::disk('public')->assertExists($foto->pad);

        $this->delete(route('beheer.occasions.destroy', $occasion))->assertRedirect(route('beheer.occasions.index'));

        $this->assertDatabaseCount('occasions', 0);
        $this->assertDatabaseCount('occasion_fotos', 0);
        Storage::disk('public')->assertMissing([$foto->pad, $foto->thumb_pad]);
    }

    public function test_ongeldige_foto_wordt_geweigerd(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->postJson('/beheer/fotos', ['foto' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'), 'upload_token' => (string) Str::uuid()])
            ->assertUnprocessable()
            ->assertJsonPath('errors.foto.0', 'Alleen JPG, PNG of WebP foto\'s zijn toegestaan.');
    }

    public function test_jezelf_verwijderen_kan_niet(): void
    {
        $gebruiker = User::factory()->create();
        $collega = User::factory()->create();
        $this->actingAs($gebruiker);

        $this->delete(route('beheer.gebruikers.destroy', $gebruiker))->assertSessionHas('fout');
        $this->assertModelExists($gebruiker);

        $this->delete(route('beheer.gebruikers.destroy', $collega))->assertSessionHas('melding');
        $this->assertModelMissing($collega);
    }

    public function test_gebruiker_toevoegen(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/beheer/gebruikers', ['name' => 'Jan', 'email' => 'jan@example.com', 'password' => 'welkom123'])
            ->assertSessionHasNoErrors();

        $this->post('/beheer/uitloggen');
        $this->post('/beheer/inloggen', ['email' => 'jan@example.com', 'password' => 'welkom123'])
            ->assertRedirect(route('beheer.occasions.index'));
    }
}
