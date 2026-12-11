<?php

namespace Tests\Feature;

use App\Http\Controllers\DienstenController;
use App\Models\Occasion;
use App\Models\User;
use App\Support\Bedrijfsgegevens;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    private const PAGINAS = ['/', '/over-ons', '/tankstation', '/taxi-verhuur', '/occasions', '/contact', '/privacy'];

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'https://www.autobedrijfoverbeek.nl']);
    }

    private function kop(TestResponse $response): array
    {
        $html = $response->getContent();
        preg_match('/<title>(.*?)<\/title>/s', $html, $titel);
        preg_match('/<meta name="description" content="([^"]*)"/', $html, $beschrijving);
        preg_match('/<link rel="canonical" href="([^"]*)"/', $html, $canonical);
        preg_match('/<meta name="robots" content="([^"]*)"/', $html, $robots);
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $jsonld);

        return [
            'titel'        => html_entity_decode($titel[1] ?? ''),
            'beschrijving' => html_entity_decode($beschrijving[1] ?? ''),
            'canonical'    => $canonical[1] ?? null,
            'robots'       => $robots[1] ?? null,
            'jsonld'       => isset($jsonld[1]) ? json_decode($jsonld[1], true) : null,
        ];
    }

    public function test_elke_pagina_heeft_een_unieke_titel_beschrijving_en_canonical(): void
    {
        Occasion::create(['merk' => 'Toyota', 'model' => 'Yaris', 'status' => 'te_koop']);
        $urls = array_merge(self::PAGINAS, array_map(fn ($slug) => "/diensten/$slug", DienstenController::slugs()));
        $titels = $beschrijvingen = [];

        foreach ($urls as $url) {
            $head = $this->kop($this->get($url)->assertOk());

            $this->assertNotSame('', $head['titel'], "$url heeft geen title");
            $this->assertGreaterThan(50, mb_strlen($head['beschrijving']), "$url heeft geen goede meta description");
            $this->assertSame('https://www.autobedrijfoverbeek.nl'.($url === '/' ? '/' : $url), $head['canonical'], "$url canonical");
            $this->assertStringNotContainsStringIgnoringCase('garage', $head['titel'].$head['beschrijving']);
            $titels[$url] = $head['titel'];
            $beschrijvingen[$url] = $head['beschrijving'];
        }

        $this->assertSame(count($urls), count(array_unique($titels)), 'dubbele titles: '.json_encode(array_diff_assoc($titels, array_unique($titels))));
        $this->assertSame(count($urls), count(array_unique($beschrijvingen)), 'dubbele descriptions');
    }

    public function test_canonical_negeert_filters_en_trackingparameters(): void
    {
        Occasion::create(['merk' => 'Toyota', 'model' => 'Yaris', 'status' => 'te_koop']);
        $this->assertSame('https://www.autobedrijfoverbeek.nl/occasions', $this->kop($this->get('/occasions?sorteer=prijs-laag&utm_source=x'))['canonical']);
    }

    public function test_bedrijfsgegevens_als_geldige_json_ld_die_meelopen_met_het_beheer(): void
    {
        $jsonld = $this->kop($this->get('/'))['jsonld'];

        $this->assertSame('https://schema.org', $jsonld['@context']);
        $bedrijf = $jsonld['@graph'][0];
        $this->assertSame('AutoRepair', $bedrijf['@type']);
        $this->assertSame('Dorpsstraat 4-6', $bedrijf['address']['streetAddress']);
        $this->assertSame(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], $bedrijf['openingHoursSpecification'][0]['dayOfWeek']);
        $this->assertSame('GasStation', $bedrijf['department'][0]['@type']);

        // Onbemand dag en nacht open: het tankstation is dan in de JSON-LD 24 uur open
        $this->actingAs(User::factory()->create());
        $this->put('/beheer/bedrijfsgegevens', array_replace_recursive(Bedrijfsgegevens::standaard(), [
            'telefoon' => '0314 999 888',
            'openingstijden' => ['tankstation_onbemand' => ['dagen' => array_fill_keys(array_keys(Bedrijfsgegevens::DAGEN), ['status' => '24uur'])]],
        ]))->assertSessionHasNoErrors();

        $bedrijf = $this->kop($this->get('/'))['jsonld']['@graph'][0];
        $this->assertSame('+31 314 999 888', $bedrijf['telephone']);
        // Bemand en onbemand staan los in de JSON-LD
        $tijden = collect($bedrijf['department'][0]['openingHoursSpecification']);
        $this->assertCount(5, $tijden->firstWhere('closes', '17:00')['dayOfWeek']);
        $this->assertSame('23:59', $tijden->firstWhere('opens', '00:00')['closes']);
        $this->assertCount(7, $tijden->firstWhere('opens', '00:00')['dayOfWeek']);
    }

    public function test_taxi_is_een_eigen_dienst_en_geen_afdeling(): void
    {
        $graph = $this->kop($this->get('/taxi-verhuur'))['jsonld']['@graph'];

        $this->assertSame(['GasStation'], array_column($graph[0]['department'], '@type'));
        $this->assertSame('TaxiService', $graph[1]['@type']);
    }

    public function test_leeg_occasion_overzicht_wel_in_google_met_inruil_zoekopdracht_en_taggle(): void
    {
        $this->get('/occasions')->assertOk()
            ->assertDontSee('noindex', false)
            ->assertSee('Inruil mogelijk')
            ->assertSee('Wij zoeken voor u')
            ->assertSee('https://www.taggle.nl/632279', false);

        $this->assertStringContainsString('/occasions<', $this->get('/sitemap.xml')->getContent());
    }

    public function test_sitemap_en_robots_zonder_sessie_en_live_domein_nooit_geblokkeerd(): void
    {
        $this->get('/sitemap.xml')->assertCookieMissing(config('session.cookie'))->assertHeader('Cache-Control', 'max-age=3600, public');

        // APP_ENV staat hier niet op production, maar het live domein mag nooit geblokkeerd worden
        $this->get('https://www.autobedrijfoverbeek.nl/robots.txt')->assertSee('Sitemap:')->assertDontSee('Disallow: /');
    }

    public function test_oude_jimdo_systeempaginas_zijn_weg_en_rare_dienst_urls_geven_404(): void
    {
        $this->get('/login')->assertStatus(410)->assertSee('Foutcode 410');
        $this->get('/j/withdrawal')->assertStatus(410);
        $this->get('/diensten/apk.title')->assertNotFound();
    }

    public function test_dienstpagina_heeft_service_schema(): void
    {
        $graph = $this->kop($this->get('/diensten/apk'))['jsonld']['@graph'];

        $this->assertSame('Service', $graph[1]['@type']);
        $this->assertSame('APK-keuring', $graph[1]['name']);
    }

    public function test_occasion_json_ld_en_indexering_per_status(): void
    {
        $teKoop = Occasion::create(['merk' => 'Toyota', 'model' => 'Yaris', 'status' => 'te_koop', 'prijs' => 9950, 'bouwjaar' => 2019]);
        $verkocht = Occasion::create(['merk' => 'Ford', 'model' => 'Fiesta', 'status' => 'verkocht']);

        $head = $this->kop($this->get(route('occasions.show', $teKoop)));
        $this->assertNull($head['robots']);
        $this->assertStringContainsString('Toyota Yaris (2019) te koop', $head['titel']);
        $auto = collect($head['jsonld']['@graph'])->firstWhere('@type', 'Car');
        $this->assertSame('https://schema.org', $head['jsonld']['@context']);
        $this->assertSame(9950, $auto['offers']['price']);
        $this->assertSame('https://schema.org/InStock', $auto['offers']['availability']);
        $kruimelpad = collect($head['jsonld']['@graph'])->firstWhere('@type', 'BreadcrumbList');
        $this->assertSame([1, 2, 3], array_column($kruimelpad['itemListElement'], 'position'));
        $this->assertLessThanOrEqual(60, mb_strlen($head['titel']));

        $head = $this->kop($this->get(route('occasions.show', $verkocht)));
        $this->assertSame('noindex, follow', $head['robots']);
        $this->assertNull($head['canonical']);
        $this->assertStringContainsString('Ford Fiesta verkocht', $head['titel']);
    }

    public function test_sitemap_bevat_alleen_indexeerbare_paginas(): void
    {
        $teKoop = Occasion::create(['merk' => 'Toyota', 'model' => 'Yaris', 'status' => 'te_koop']);
        Occasion::create(['merk' => 'Opel', 'model' => 'Corsa', 'status' => 'concept']);
        $verkocht = Occasion::create(['merk' => 'Ford', 'model' => 'Fiesta', 'status' => 'verkocht']);

        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();
        $urls = [];
        foreach (simplexml_load_string($xml)->url as $url) {
            $urls[] = (string) $url->loc;
        }

        $this->assertContains('https://www.autobedrijfoverbeek.nl/', $urls);
        $this->assertContains('https://www.autobedrijfoverbeek.nl/diensten/apk', $urls);
        $this->assertContains('https://www.autobedrijfoverbeek.nl/contact', $urls);
        $this->assertContains('https://www.autobedrijfoverbeek.nl'.route('occasions.show', $teKoop, false), $urls);
        $this->assertNotContains('https://www.autobedrijfoverbeek.nl'.route('occasions.show', $verkocht, false), $urls);
        $this->assertCount(7 + count(DienstenController::slugs()) + 1, $urls);
    }

    public function test_robots_txt_blokkeert_alles_behalve_de_live_site(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /')->assertDontSee('Sitemap:');

        $this->app['env'] = 'production';
        $this->get('/robots.txt')->assertOk()
            ->assertSee('Sitemap: https://www.autobedrijfoverbeek.nl/sitemap.xml')
            ->assertDontSee('Disallow: /');
    }

    public function test_nederlandse_404_pagina_zonder_indexering(): void
    {
        $response = $this->get('/deze-pagina-bestaat-niet')->assertNotFound()->assertSee('Deze pagina bestaat niet (meer)');

        $this->assertSame('noindex, follow', $this->kop($response)['robots']);
        $response->assertDontSee('id="stemPopup"', false);
    }

    public function test_oude_online_agenda_gaat_naar_de_afspraaklink(): void
    {
        $this->get('/online-agenda')->assertRedirect('https://www.plan-it-online.com/frontend?ID=1496');
    }

    public function test_contactpagina_toont_gegevens_en_openingstijden(): void
    {
        $this->get('/contact')->assertOk()
            ->assertSee('0314 381 674')
            ->assertSee('Werkplaats &amp; verkoop', false)
            ->assertSee('Tankstation bemand')
            ->assertSee('Tankstation onbemand');

        $this->get('/')->assertSee('href="'.route('privacy').'"', false)->assertSee('href="'.route('contact').'"', false);
    }

    public function test_geen_externe_lettertypes_of_scripts_meer(): void
    {
        foreach (self::PAGINAS as $url) {
            $this->get($url)->assertDontSee('fonts.googleapis.com')->assertDontSee('unpkg.com')->assertDontSee('cdnjs.cloudflare.com');
        }
    }
}
