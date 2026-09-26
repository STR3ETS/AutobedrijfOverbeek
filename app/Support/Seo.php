<?php

namespace App\Support;

/**
 * Absolute URL's op het canonieke domein (APP_URL), voor canonical, sitemap en Open Graph.
 * In productie moet APP_URL dus https://www.autobedrijfoverbeek.nl zijn.
 */
class Seo
{
    public static function url(string $pad = '/'): string
    {
        $pad = '/'.ltrim(parse_url($pad, PHP_URL_PATH) ?? '', '/');

        return rtrim(config('app.url'), '/').($pad === '/' ? '/' : $pad);
    }

    /** De huidige pagina zonder querystring en zonder /index.php, zodat filters en utm-links geen duplicaten worden. */
    public static function canonical(): string
    {
        return self::url(request()->path());
    }
}
