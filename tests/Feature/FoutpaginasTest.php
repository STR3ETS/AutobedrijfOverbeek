<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FoutpaginasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->get('/_fout/crash', fn () => throw new \RuntimeException('geheime foutmelding'));
        Route::middleware('web')->get('/_fout/{code}', fn (int $code) => abort($code));
    }

    public static function foutcodes(): array
    {
        return [
            '403 geen toegang'     => [403, 'Geen toegang'],
            '404 niet gevonden'    => [404, 'Deze pagina bestaat niet (meer)'],
            '419 pagina verlopen'  => [419, 'Pagina verlopen'],
            '429 te veel'          => [429, 'Even geduld'],
            '418 vangnet 4xx'      => [418, 'Deze pagina kan niet worden getoond'],
            '500 serverfout'       => [500, 'Er ging iets mis aan onze kant'],
            '503 onderhoud'        => [503, 'We zijn even bezig met onderhoud'],
            '502 vangnet 5xx'      => [502, 'Er ging iets mis aan onze kant'],
        ];
    }

    /** @dataProvider foutcodes */
    public function test_nederlandse_foutpagina_per_code(int $code, string $kop): void
    {
        $this->get("/_fout/$code")
            ->assertStatus($code)
            ->assertSee($kop)
            ->assertSee("Foutcode $code")
            ->assertSee('<meta name="robots" content="noindex', false)
            ->assertDontSee('id="stemPopup"', false);
    }

    public function test_onverwachte_fout_toont_geen_details_en_werkt_zonder_database(): void
    {
        config(['app.debug' => false]);
        Schema::drop('instellingen');

        $this->get('/_fout/crash')
            ->assertStatus(500)
            ->assertSee('Er ging iets mis aan onze kant')
            ->assertSee('0314 381 674')
            ->assertDontSee('geheime foutmelding')
            ->assertDontSee('RuntimeException');
    }
}
