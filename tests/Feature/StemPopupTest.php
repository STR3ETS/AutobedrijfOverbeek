<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class StemPopupTest extends TestCase
{
    use RefreshDatabase;

    private const POPUP = 'id="stemPopup"';

    protected function setUp(): void
    {
        parent::setUp();

        // Echte sessies (database + cookie), net als in de browser.
        config(['session.driver' => 'database']);
        $this->travelTo(Carbon::parse('2026-10-01 12:00', 'Europe/Amsterdam'));
    }

    /**
     * Request als nieuwe bezoeker, of als dezelfde bezoeker door het sessiecookie mee te sturen.
     */
    private function bezoek(string $url, ?string $sessieCookie = null): TestResponse
    {
        // Anders houdt de test de sessie tussen requests in het geheugen vast.
        $this->app['session']->forgetDrivers();
        $this->app->forgetInstance('session.store');
        $this->unencryptedCookies = $sessieCookie ? [config('session.cookie') => $sessieCookie] : [];

        return $this->get($url);
    }

    private function sessieCookie(TestResponse $response): string
    {
        return $response->getCookie(config('session.cookie'), false)->getValue();
    }

    public function test_popup_verschijnt_eenmalig_per_bezoek(): void
    {
        $eerste = $this->bezoek('/over-ons')->assertOk()
            ->assertSee(self::POPUP, false)
            ->assertSee('https://www.actronics.nl/stem', false)
            ->assertSee('/assets/qr-stem.svg', false);
        $cookie = $this->sessieCookie($eerste);

        $this->bezoek('/', $cookie)->assertOk()->assertDontSee(self::POPUP, false);
        $this->bezoek('/diensten/apk', $cookie)->assertOk()->assertDontSee(self::POPUP, false);

        // een andere bezoeker krijgt hem wel
        $this->bezoek('/diensten/apk')->assertOk()->assertSee(self::POPUP, false);
    }

    public function test_popup_verschijnt_op_elke_landingspagina(): void
    {
        foreach (['/', '/over-ons', '/tankstation', '/taxi-verhuur', '/occasions', '/diensten/apk'] as $pagina) {
            $this->bezoek($pagina)->assertOk()->assertSee(self::POPUP, false);
        }
    }

    public function test_popup_loopt_tot_en_met_20_oktober(): void
    {
        $this->travelTo(Carbon::parse('2026-10-20 23:59', 'Europe/Amsterdam'));
        $this->bezoek('/')->assertSee(self::POPUP, false);

        $this->travelTo(Carbon::parse('2026-10-21 00:00', 'Europe/Amsterdam'));
        $this->bezoek('/')->assertDontSee(self::POPUP, false);
    }

    public function test_popup_is_altijd_te_openen_met_stempopup_in_de_url(): void
    {
        $cookie = $this->sessieCookie($this->bezoek('/')->assertSee(self::POPUP, false));

        $this->bezoek('/', $cookie)->assertDontSee(self::POPUP, false);
        $this->bezoek('/?stempopup', $cookie)->assertSee(self::POPUP, false);
        $this->bezoek('/tankstation?stempopup=1', $cookie)->assertSee(self::POPUP, false);
    }

    public function test_popup_niet_in_beheer(): void
    {
        $inloggen = $this->bezoek('/beheer/inloggen')->assertOk()->assertDontSee(self::POPUP, false);

        // beheer telt niet als gezien: op de website verschijnt hij daarna gewoon
        $this->bezoek('/', $this->sessieCookie($inloggen))->assertSee(self::POPUP, false);
    }
}
