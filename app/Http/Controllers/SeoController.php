<?php

namespace App\Http\Controllers;

use App\Models\Occasion;
use App\Support\Seo;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /** Alle indexeerbare pagina's; verkochte en concept-occasions horen er niet in. */
    public function sitemap(): Response
    {
        $paginas = collect(['/', '/over-ons', '/tankstation', '/taxi-verhuur', '/contact', '/privacy', '/occasions'])
            ->merge(collect(DienstenController::slugs())->map(fn ($slug) => route('diensten.show', $slug, false)))
            ->map(fn ($pad) => ['loc' => Seo::url($pad), 'lastmod' => null]);

        $occasions = Occasion::zichtbaar()->latest('gepubliceerd_op')->get()
            ->map(fn ($occasion) => ['loc' => Seo::url(route('occasions.show', $occasion, false)), 'lastmod' => $occasion->updated_at?->toAtomString()]);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($paginas->merge($occasions) as $url) {
            $xml .= '  <url><loc>'.e($url['loc']).'</loc>'.($url['lastmod'] ? '<lastmod>'.$url['lastmod'].'</lastmod>' : '').'</url>'."\n";
        }

        return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /** Alleen de live site mag geïndexeerd worden; een test- of stagingomgeving blokkeert alles. */
    public function robots(): Response
    {
        $inhoud = app()->isProduction()
            ? "User-agent: *\nDisallow:\n\nSitemap: ".Seo::url('/sitemap.xml')."\n"
            : "User-agent: *\nDisallow: /\n";

        return response($inhoud, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
