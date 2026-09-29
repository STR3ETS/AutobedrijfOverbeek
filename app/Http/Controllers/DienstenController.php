<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DienstenController extends Controller
{
    /**
     * Alle diensten + content.
     * - 'video' mag leeg blijven; dan gebruiken we een fallback hero.
     * - 'intro' is de lead onder de H1.
     * - 'wat_title' is de sectietitel links ("Wat controleren we..." / "Wat doen we...").
     * - 'wat_intro' is de korte uitleg rechts.
     * - 'stappen' zijn de 3 tegels (1/2/3).
     * - 'fotos' (optioneel) zijn eigen foto's onder de tegels: [[pad, alt-tekst], ...], formaat 1200x900.
     * - 'meta_title' is de <title> van de pagina (max. 60 tekens, incl. merknaam).
     * - 'meta_description' is de meta description voor zoekmachines (130-155 tekens).
     */
    private const DIENSTEN = [
        // Voorbeelden uit jouw bestanden
        'apk' => [
            'title'            => 'APK-keuring',
            'meta_title'       => 'APK-keuring in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'APK-keuring in Hummelo: we controleren banden, remmen, verlichting, stuur, ophanging en uitstoot, met een rapport en advies. Plan online een afspraak.',
            'video'            => '/assets/hero-bg-apk.mp4',
            'intro'            => 'De APK (Algemene Periodieke Keuring) is wettelijk verplicht en zorgt dat jouw auto veilig en milieuvriendelijk blijft. Bij Autobedrijf Overbeek voeren we de keuring snel en vakkundig uit.',
            'wat_title'        => "Wat controleren we\n tijdens de APK?",
            'wat_intro'        => 'Tijdens de APK-keuring controleren we jouw auto op alle essentiële punten voor veiligheid en milieuvriendelijkheid. Zo weet je zeker dat je weer veilig de weg op kunt.',
            'stappen'          => [
                ['title' => 'Visuele controle', 'desc' => "Banden, remmen, lichten en\n carrosserie"],
                ['title' => 'Technische keuring', 'desc' => "Stuur, ophanging, uitstoot\n en onderstel"],
                ['title' => 'Rapport & advies', 'desc' => 'Resultaat + eventuele reparatie-aanbeveling'],
            ],
        ],
        'onderhoud' => [
            'title'            => 'Onderhoudsbeurt',
            'meta_title'       => 'Kleine of grote onderhoudsbeurt in Hummelo | Overbeek',
            'meta_description' => 'Een kleine of grote onderhoudsbeurt in Hummelo, afgestemd op uw auto en kilometerstand: olie en filters, vloeistoffen, accutest en technisch nazicht.',
            'video'            => '/assets/hero-bg-onderhoudsbeurt.mp4',
            'intro'            => 'Periodiek onderhoud voorkomt verrassingen en verlengt de levensduur van jouw auto.',
            'wat_title'        => "Wat doen we bij\n onderhoud?",
            'wat_intro'        => 'Afhankelijk van jouw auto en kilometerstand stemmen we een kleine of grote beurt af.',
            'stappen'          => [
                ['title' => 'Olie & filters vervangen', 'desc' => "Nieuwe olie, lucht-, olie- en\n interieurfilter"],
                ['title' => 'Vloeistoffen & accu checken', 'desc' => 'Bijvullen koel-, rem- en ruitenvloeistof + accutest'],
                ['title' => 'Algemeen technisch nazicht', 'desc' => 'Banden, remmen, verlichting, uitlaat en storingstest'],
            ],
        ],

        // Overige diensten (nieuw)
        'olie-en-filters' => [
            'title'            => 'Olie & filters vervangen',
            'meta_title'       => 'Olie verversen & filters vervangen | Overbeek Hummelo',
            'meta_description' => 'Olie verversen en filters vervangen in Hummelo: motorolie volgens fabrieksspecificatie, olie-, lucht- en interieurfilter waar nodig en een lekkagecheck.',
            'video'            => '/assets/hero-bg-olie.mp4',
            'intro'            => 'Schone olie en filters beschermen je motor en zorgen voor optimale prestaties.',
            'wat_title'        => "Wat vervangen we\n en waarom?",
            'wat_intro'        => 'We verversen de motorolie en vervangen benodigde filters. Zo blijft je motor schoon en zuinig.',
            'stappen'          => [
                ['title' => 'Motorolie verversen', 'desc' => 'Specifiek type/viscositeit volgens fabrieksspecificaties'],
                ['title' => 'Filters vervangen', 'desc' => 'Oliefilter, luchtfilter en interieurfilter waar nodig'],
                ['title' => 'Controle en reset', 'desc' => 'Onderhoudsindicator reset + lekkagecheck'],
            ],
        ],
        'bandenservice' => [
            'title'            => 'Bandenservice',
            'meta_title'       => 'Bandenservice in Hummelo: wisselen & balanceren | Overbeek',
            'meta_description' => 'Bandenservice in Hummelo: we wisselen en balanceren uw wielen en controleren profiel, slijtage en bandenspanning. Uitlijnen doen we indien nodig.',
            'video'            => '/assets/hero-bg-banden.mp4',
            'intro'            => 'Grip, comfort en veiligheid beginnen bij goede banden.',
            'wat_title'        => "Wat hoort bij onze\n bandenservice?",
            'wat_intro'        => 'We wisselen, balanceren en controleren profieldiepte en bandenspanning. Uitlijnen indien nodig.',
            'stappen'          => [
                ['title' => 'Wisselen & balanceren', 'desc' => 'Wielen (de)monteren en nauwkeurig balanceren'],
                ['title' => 'Inspectie & advies', 'desc' => 'Profiel, slijtagepatronen en spanningscheck'],
                ['title' => 'Uitlijnen (optioneel)', 'desc' => 'Corrigeert scheefstand en ongelijkmatige slijtage'],
            ],
        ],
        'aircoservice' => [
            'title'            => 'Aircoservice',
            'meta_title'       => 'Aircoservice auto in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'Aircoservice in Hummelo: we doen een lektest en drukmeting, vullen koudemiddel en compressorolie bij en reinigen de verdamper, zodat uw airco fris blijft.',
            'video'            => '/assets/hero-bg-airco.mp4',
            'intro'            => 'Hou je airco koel én gezond met periodieke service.',
            'wat_title'        => "Wat doen we bij\n aircoservice?",
            'wat_intro'        => 'We testen, vullen en reinigen je airco. Zo blijft het systeem efficiënt en fris.',
            'stappen'          => [
                ['title' => 'Lektest & drukmeting', 'desc' => 'Controle op werking en eventuele lekkages'],
                ['title' => 'Vullen & olie toevoegen', 'desc' => 'Koudemiddel en compressorolie volgens specificatie'],
                ['title' => 'Reinigen & geurfilter', 'desc' => 'Verdamperreiniger + (optioneel) interieurfilter'],
            ],
        ],
        'remmen-vervangen' => [
            'title'            => 'Remmen vervangen',
            'meta_title'       => 'Remmen vervangen in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'Piepen, trillingen of minder remkracht? In Hummelo meten we uw remmen na en vervangen we waar nodig blokken en schijven, met inremadvies en controle.',
            'video'            => '/assets/hero-bg-remmen.mp4',
            'intro'            => 'Krachtige, voorspelbare remmen voor maximale veiligheid.',
            'wat_title'        => "Wanneer vervangen we\n remmen?",
            'wat_intro'        => 'Bij slijtage-indicatie, trillingen, piepen of verminderde remkracht.',
            'stappen'          => [
                ['title' => 'Diagnose & meting', 'desc' => 'Dikte, scheefloop, warmteplekken en vloeistof'],
                ['title' => 'Montage nieuwe delen', 'desc' => 'Blokken, schijven en hardware volgens OEM-kwaliteit'],
                ['title' => 'Inremadvies & check', 'desc' => 'Correct inremmen + controle op bijgeluiden'],
            ],
        ],
        'accu-service' => [
            'title'            => 'Accu controle en vervangen',
            'meta_title'       => 'Accu testen en vervangen in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'Startproblemen? In Hummelo testen we uw accu en het laadsysteem (dynamo, spanning en lekstroom) en vervangen we de accu indien nodig.',
            'video'            => '/assets/hero-bg-accu.mp4',
            'intro'            => 'Startproblemen voor? Met een fitte accu blijf je mobiel.',
            'wat_title'        => "Wat houdt accu-service\n in?",
            'wat_intro'        => 'We testen de gezondheid, meten laadspanning en vervangen indien nodig.',
            'stappen'          => [
                ['title' => 'Gezondheidstest', 'desc' => 'Startstroom (CCA) en capaciteit'],
                ['title' => 'Laadsysteemcheck', 'desc' => 'Dynamo, spanning en lekstroom'],
                ['title' => 'Vervanging & codering', 'desc' => 'Nieuwe accu + BMS-inleren (indien vereist)'],
            ],
        ],
        'storingsdiagnose' => [
            'title'            => 'Storingsdiagnose',
            'meta_title'       => 'Storingsdiagnose: motorlampje uitlezen | Overbeek Hummelo',
            'meta_description' => 'Dashboardlampje aan? In Hummelo lezen we foutcodes en live data uit, testen we gericht componenten en bedrading en leggen we de oplossing helder uit.',
            'video'            => '/assets/hero-bg-diagnose.mp4',
            'intro'            => 'Dashboardlampje aan? We vinden de oorzaak en lossen het gericht op.',
            'wat_title'        => "Hoe pakken we een\n storing aan?",
            'wat_intro'        => 'Uitlezen is stap één. Daarna testen we gericht componenten en bedrading.',
            'stappen'          => [
                ['title' => 'OBD-uitlezen', 'desc' => 'Foutcodes, freeze-frames en live data'],
                ['title' => 'Metingen & tests', 'desc' => 'Druk, vacuüm, spanning, signaalvormen'],
                ['title' => 'Plan & reparatie', 'desc' => 'Heldere uitleg + doelgerichte oplossing'],
            ],
            'fotos'            => [
                ['/assets/foto/storingsdiagnose-meten.jpg', 'Stan Overbeek meet een storing na aan een auto in de werkplaats'],
                ['/assets/foto/storingsdiagnose-signaal.jpg', 'Signaalmeting op de laptop tijdens een storingsdiagnose'],
            ],
        ],
        'distributieriem' => [
            'title'            => 'Distributieriem vervangen',
            'meta_title'       => 'Distributieriem vervangen in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'Een gebroken distributieriem geeft zware motorschade. In Hummelo vervangen we riem, rollen en waar vereist de waterpomp, met timingcontrole en proefrit.',
            'video'            => '/assets/hero-bg-riem.mp4',
            'intro'            => 'Vervang op tijd — een gebroken riem veroorzaakt zware motorschade.',
            'wat_title'        => "Wat vervangen we\n standaard?",
            'wat_intro'        => 'Riem, geleiders, spanrollen en vaak de waterpomp + koelvloeistof.',
            'stappen'          => [
                ['title' => 'Controle interval', 'desc' => 'Volgens fabrieksdata (km / tijd)'],
                ['title' => 'Volledige set', 'desc' => 'Riem, rollen, pakkingen en waterpomp (indien vereist)'],
                ['title' => 'Nastellen & testen', 'desc' => 'Timingcontrole en proefrit'],
            ],
        ],
        'ruitreparatie-vervanging' => [
            'title'            => 'Ruitreparatie & vervanging',
            'meta_title'       => 'Ruitreparatie en ruit vervangen in Hummelo | Overbeek',
            'meta_description' => 'Ster in uw ruit? In Hummelo repareren we kleine sterren met harsinjectie; grote schade of schade in het zichtveld vervangen we veilig met een nieuwe ruit.',
            'video'            => '/assets/hero-bg-ruit.mp4',
            'intro'            => 'Een ster snel verholpen voorkomt een barst en dure vervanging.',
            'wat_title'        => "Wat is het verschil\n reparatie/vervanging?",
            'wat_intro'        => 'Kleine sterren repareren we; grote of in het zichtveld vervangen we veilig.',
            'stappen'          => [
                ['title' => 'Inspectie schade', 'desc' => 'Positie, grootte en impact'],
                ['title' => 'Repareren of vervangen', 'desc' => 'Harsinjectie of nieuwe ruit volgens norm'],
                ['title' => 'Kalibratie ADAS', 'desc' => 'Camera’s/sensoren opnieuw kalibreren indien nodig'],
            ],
        ],
        'trekhaak-montage' => [
            'title'            => 'Trekhaak montage',
            'meta_title'       => 'Trekhaak laten monteren in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'Trekhaak laten monteren in Hummelo: vast of afneembaar, inclusief bekabeling en module. We coderen de elektronica en testen de verlichting.',
            'video'            => '/assets/hero-bg-trekhaak.mp4',
            'intro'            => 'Vast of afneembaar, inclusief bekabeling en module.',
            'wat_title'        => "Hoe verloopt een\n montage?",
            'wat_intro'        => 'We kiezen samen het juiste systeem en coderen de elektronica.',
            'stappen'          => [
                ['title' => 'Keuze & advies', 'desc' => 'Vast/afneembaar, kogeldruk en trekgewicht'],
                ['title' => 'Montage & bekabeling', 'desc' => 'Kabelset, module en stekkerdoos'],
                ['title' => 'Coderen & testen', 'desc' => 'CAN-integratie + check verlichting'],
            ],
        ],
        'uitlaat-roetfilter' => [
            'title'            => 'Uitlaat & roetfilterservice',
            'meta_title'       => 'Uitlaat & roetfilterservice (DPF) in Hummelo | Overbeek',
            'meta_description' => 'Uitlaatlek of foutmelding van het roetfilter? In Hummelo meten we lekkage en tegendruk en reinigen of vervangen we DPF, EGR of uitlaatdelen gericht.',
            'video'            => '/assets/hero-bg-uitlaat.mp4',
            'intro'            => 'Lek of foutmeldingen? We repareren, vervangen of reinigen gericht.',
            'wat_title'        => "Wat omvat onze\n service?",
            'wat_intro'        => 'Visuele controle, drukmeting en (regen)reiniging of vervanging.',
            'stappen'          => [
                ['title' => 'Inspectie & meting', 'desc' => 'Lektest, tegendruk en sensoren'],
                ['title' => 'Reiniging of vervanging', 'desc' => 'DPF/EGR reinigen of onderdelen vernieuwen'],
                ['title' => 'Herprogrammering', 'desc' => 'Adaptiewaarden reset + proefrit'],
            ],
        ],
        'schokdempers-vering' => [
            'title'            => 'Schokdempers & vering',
            'meta_title'       => 'Schokdempers & vering vervangen in Hummelo | Overbeek',
            'meta_description' => 'Lekken of stuiteren uw schokdempers? In Hummelo testen we dempers en vering en vervangen we per as, links en rechts tegelijk, voor een stabiele wegligging.',
            'video'            => '/assets/hero-bg-vering.mp4',
            'intro'            => 'Voor comfort, stabiliteit en kortere remweg.',
            'wat_title'        => "Wanneer is vervanging\n nodig?",
            'wat_intro'        => 'Dempers lekken, stuiteren of onrustig? Wij testen en vervangen set-wise.',
            'stappen'          => [
                ['title' => 'Test op werking', 'desc' => 'Dempingskracht en veerkwaliteit'],
                ['title' => 'Vervangen per as', 'desc' => 'Links/rechts tegelijk voor balans'],
                ['title' => 'Uitlijnen & proefrit', 'desc' => 'Wegligging optimaliseren'],
            ],
        ],
        'koppeling-vervangen' => [
            'title'            => 'Koppeling vervangen',
            'meta_title'       => 'Koppeling vervangen in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'Slip of zwaar schakelen? In Hummelo vervangen we koppelingsplaat, drukgroep en lager, en waar nodig het vliegwiel, met afstelling en proefrit.',
            'video'            => '/assets/hero-bg-koppeling.mp4',
            'intro'            => 'Slip, stank of zwaar schakelen? Dan is vervangen verstandig.',
            'wat_title'        => "Wat vervangen we\n doorgaans?",
            'wat_intro'        => 'Koppelingsplaat, drukgroep, lager en waar nodig het dubbelmassavliegwiel.',
            'stappen'          => [
                ['title' => 'Diagnose', 'desc' => 'Proefrit + inspectie hydrauliek/kabel'],
                ['title' => 'Complete set', 'desc' => 'Nieuwe componenten volgens specificatie'],
                ['title' => 'Afstellen & testen', 'desc' => 'Vrijloop, aangrijp-punt en proefrit'],
            ],
        ],
        'verlichting' => [
            'title'            => 'Verlichting',
            'meta_title'       => 'Autoverlichting afstellen & vervangen | Overbeek Hummelo',
            'meta_description' => 'Autoverlichting in Hummelo: we stellen koplampen af, vervangen lampen en units (halogeen, LED, xenon) en verhelpen storingen in relais en voeding.',
            'video'            => '/assets/hero-bg-verlichting.mp4',
            'intro'            => 'Zien en gezien worden — cruciaal voor veiligheid.',
            'wat_title'        => "Wat controleren en\n vervangen we?",
            'wat_intro'        => 'We stellen koplampen af, vervangen lampen/units en testen aansturing.',
            'stappen'          => [
                ['title' => 'Afstelling', 'desc' => 'Hoogte/spreiding volgens richtlijnen'],
                ['title' => 'Lampen & units', 'desc' => 'Halogeen, LED, xenon en DRL’s'],
                ['title' => 'Elektronica', 'desc' => 'Relais, voeding en storingen verhelpen'],
            ],
        ],
        'schade' => [
            'title'            => 'Schadeservice',
            'meta_title'       => 'Schadeherstel auto in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'Schade aan uw auto? In Hummelo herstellen we deuken, krassen en plaatwerk, van parkeerdeuk tot aanrijdingsschade, met een duidelijke offerte vooraf.',
            'video'            => '/assets/hero-bg-home.mp4',
            'intro'            => 'Schade aan je auto? Wij herstellen deuken, krassen en carrosserieschade vakkundig en snel.',
            'wat_title'        => "Hoe pakken we\n schade aan?",
            'wat_intro'        => 'Van kleine parkeerdeuk tot grotere aanrijdingsschade: wij zorgen voor een nette reparatie en begeleiden je bij de verzekeringsafhandeling.',
            'stappen'          => [
                ['title' => 'Schade-inspectie', 'desc' => 'Beoordeling van de schade en een duidelijke offerte'],
                ['title' => 'Reparatie & herstel', 'desc' => 'Deuken, krassen en plaatwerk vakkundig hersteld'],
                ['title' => 'Afwerking & oplevering', 'desc' => 'Spuitwerk, polijsten en eindcontrole op kwaliteit'],
            ],
        ],
    ];

    /** Alle dienst-slugs, voor de sitemap. */
    public static function slugs(): array
    {
        return array_keys(self::DIENSTEN);
    }

    public function show(string $slug)
    {
        // Geen Arr::get: die leest punten als pad, waardoor /diensten/apk.title een 500 gaf
        $dienst = self::DIENSTEN[$slug] ?? abort(404);

        // Fallback video wanneer niet aanwezig
        $dienst['video'] = $dienst['video'] ?? '/assets/hero-bg-home.mp4';

        return view('diensten.show', [
            'slug'   => $slug,
            'dienst' => $dienst,
        ]);
    }
}
