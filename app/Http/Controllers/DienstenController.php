<?php

namespace App\Http\Controllers;

class DienstenController extends Controller
{
    /**
     * Alle diensten + content, in de volgorde van het menu en het overzicht op de homepage.
     * - De hero-foto is /assets/foto/hero/{slug}.jpg (+ {slug}-mobiel.jpg).
     * - 'menu', 'kort' en 'icon' zijn voor het menu en de tegels op de homepage.
     * - 'intro' is de lead onder de H1.
     * - 'wat_title' is de sectietitel links ("Wat controleren we..." / "Wat doen we...").
     * - 'wat_intro' is de korte uitleg rechts.
     * - 'stappen' zijn de tegels onder de uitleg: genummerd, of met een 'icon' als het geen stappen zijn.
     * - 'uitleg' (optioneel) zijn foto's met een korte uitleg: [[pad, titel, tekst], ...], foto's 4:3.
     * - 'meta_title' is de <title> van de pagina (max. 60 tekens, incl. merknaam).
     * - 'meta_description' is de meta description voor zoekmachines (130-155 tekens).
     */
    private const DIENSTEN = [
        'apk' => [
            'title'            => 'APK-keuring',
            'menu'             => 'APK',
            'kort'             => 'Jaarlijkse keuring volgens de richtlijnen van de RDW.',
            'icon'             => 'fa-file-certificate',
            'meta_title'       => 'APK-keuring in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'APK-keuring in Hummelo: we controleren banden, remmen, verlichting, stuur, ophanging en uitstoot, met een rapport en advies. Plan online een afspraak.',
            'intro'            => 'De APK is wettelijk verplicht en zorgt dat uw auto veilig en milieuvriendelijk de weg op gaat. Als RDW-erkend APK-station keuren wij uw auto snel en vakkundig.',
            'wat_title'        => "Wat controleren we\n tijdens de APK?",
            'wat_intro'        => 'We lopen uw auto na op alle punten die de RDW voorschrijft. Keurt hij niet direct goed, dan hoort u eerst wat er moet gebeuren.',
            'stappen'          => [
                ['title' => 'Visuele controle', 'desc' => "Banden, remmen, lichten en\n carrosserie"],
                ['title' => 'Technische keuring', 'desc' => "Stuur, ophanging, uitstoot\n en onderstel"],
                ['title' => 'Rapport & advies', 'desc' => 'Resultaat + eventuele reparatie-aanbeveling'],
            ],
            'uitleg'           => [
                ['/assets/foto/apk-onderstel.jpg', 'Onderstel en ophanging', 'Op de brug bekijken we het onderstel, de ophanging en de uitlaat, en controleren we op roest en lekkage.'],
                ['/assets/foto/apk-profieldiepte.jpg', 'Banden', 'We meten de profieldiepte en kijken naar schade en slijtage. Het wettelijk minimum is 1,6 mm.'],
                ['/assets/foto/verlichting-achterlicht.jpg', 'Verlichting', 'Koplampen, remlichten, knipperlichten en mistlampen moeten werken en goed afgesteld zijn.'],
                ['/assets/foto/remmen-controle.jpg', 'Remmen', 'We controleren de remschijven, de remblokken en de remwerking.'],
            ],
        ],
        'onderhoud' => [
            'title'            => 'Onderhoudsbeurt',
            'menu'             => 'Onderhoudsbeurt',
            'kort'             => 'Kleine of grote beurt, afgestemd op uw auto.',
            'icon'             => 'fa-wrench-simple',
            'meta_title'       => 'Kleine of grote onderhoudsbeurt in Hummelo | Overbeek',
            'meta_description' => 'Kleine of grote onderhoudsbeurt in Hummelo: olie wissel, filters en bougies, en controle van verlichting, remmen en distributieriem of -ketting.',
            'intro'            => 'Regelmatig onderhoud voorkomt verrassingen en verlengt de levensduur van uw auto. U kiest voor een kleine of een grote beurt, afgestemd op uw auto en kilometerstand.',
            'wat_title'        => "Kleine of grote\n onderhoudsbeurt?",
            'wat_intro'        => 'Bij een kleine beurt verversen we de olie en het oliefilter en controleren we de belangrijkste punten. Bij een grote beurt vervangen we ook filters en bougies volgens het onderhoudsschema, en kijken we naar de distributieriem of -ketting.',
            'stappen'          => [
                ['title' => 'Olie wissel', 'desc' => 'Nieuwe motorolie en oliefilter volgens fabrieksvoorschrift'],
                ['title' => 'Filters en bougies', 'desc' => 'Lucht-, interieur- en brandstoffilter en bougies waar nodig'],
                ['title' => 'Controle', 'desc' => 'Verlichting, remmen en de distributieriem of -ketting'],
            ],
            'uitleg'           => [
                ['/assets/foto/onderhoud-olie-bijvullen.jpg', 'Olie wissel', 'We verversen de motorolie en vervangen het oliefilter, met de olie die de fabrikant voor uw motor voorschrijft.'],
                ['/assets/foto/luchtfilter-plaatsen.jpg', 'Filters en bougies', 'Schone filters en goede bougies houden uw motor zuinig en soepel lopend.'],
                ['/assets/foto/verlichting-controle.jpg', 'Verlichting', 'We controleren alle lampen, zodat u goed ziet en gezien wordt.'],
                ['/assets/foto/remmen-remschijf.jpg', 'Remmen', 'Remblokken en remschijven worden nagemeten, zodat u veilig blijft remmen.'],
            ],
        ],
        'aircoservice' => [
            'title'            => 'Aircoservice',
            'menu'             => 'Aircoservice',
            'kort'             => 'Controleren, vullen en reinigen van uw airco.',
            'icon'             => 'fa-wind',
            'meta_title'       => 'Aircoservice auto in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'Aircoservice in Hummelo: we doen een lektest en drukmeting, vullen koudemiddel en compressorolie bij en reinigen de verdamper, zodat uw airco fris blijft.',
            'intro'            => 'Houd uw airco koel en fris met een periodieke aircoservice. Wij testen, vullen en reinigen het systeem met ons eigen aircoapparaat.',
            'wat_title'        => "Wat doen we bij\n aircoservice?",
            'wat_intro'        => 'We testen, vullen en reinigen uw airco. Zo blijft het systeem zuinig en de lucht in de auto fris.',
            'stappen'          => [
                ['title' => 'Lektest & drukmeting', 'desc' => 'Controle op werking en eventuele lekkages'],
                ['title' => 'Vullen & olie toevoegen', 'desc' => 'Koudemiddel en compressorolie volgens specificatie'],
                ['title' => 'Reinigen & geurfilter', 'desc' => 'Verdamperreiniger + (optioneel) interieurfilter'],
            ],
            'uitleg'           => [
                ['/assets/foto/airco-bediening.jpg', 'Aansluiten en testen', 'Het aircoapparaat meet de druk in het systeem en controleert of er lekkages zijn.'],
                ['/assets/foto/airco-aansluiten.jpg', 'Vullen', 'We vullen koudemiddel en compressorolie bij volgens de specificatie van uw auto.'],
                ['/assets/foto/airco-vullen.jpg', 'Frisse lucht', 'We reinigen de verdamper en vervangen desgewenst het interieurfilter.'],
            ],
        ],
        // Slug blijft 'bandenservice': bestaande links en zoekresultaten blijven werken
        'bandenservice' => [
            'title'            => 'Banden & wieluitlijning',
            'menu'             => 'Banden & wieluitlijning',
            'kort'             => 'Banden vervangen, balanceren en uitlijnen.',
            'icon'             => 'fa-tire-flat',
            'meta_title'       => 'Banden & wieluitlijning in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'Banden vervangen, balanceren en wieluitlijning in Hummelo. Uitlijnen geeft betere wegligging, minder bandenslijtage en een lager brandstofverbruik.',
            'intro'            => 'Goede banden en de juiste wielstanden zorgen voor grip, comfort en veiligheid. Wij vervangen en balanceren uw banden en lijnen uw wielen nauwkeurig uit.',
            'wat_title'        => "Waarom uitlijnen\n en balanceren?",
            'wat_intro'        => 'Bij het uitlijnen zetten we de wielstanden in de juiste positie. Dat geeft een betere wegligging, minder bandenslijtage en minder rolweerstand, en dat bespaart brandstof.',
            'stappen'          => [
                ['title' => 'Banden vervangen', 'desc' => 'Nieuwe banden gemonteerd op ons bandenapparaat'],
                ['title' => 'Balanceren', 'desc' => 'Na het vervangen, tegen trillingen en onbalans'],
                ['title' => 'Uitlijnen', 'desc' => 'Wielstanden meten en afstellen met ons uitlijnapparaat'],
            ],
            'uitleg'           => [
                ['/assets/foto/uitlijnen-meten.jpg', 'Uitlijnen', 'Met meetgereedschap aan de wielen meten we de wielstanden en stellen we ze af. Dat geeft een betere wegligging, minder bandenslijtage en een lager brandstofverbruik.'],
                ['/assets/foto/banden-monteren.jpg', 'Banden vervangen', 'De oude band gaat van de velg en de nieuwe band wordt op ons bandenapparaat gemonteerd.'],
                ['/assets/foto/banden-balanceren.jpg', 'Balanceren', 'Na het vervangen balanceren we de wielen. Zonder balanceren krijgt u trillingen en onbalans tijdens het rijden.'],
            ],
        ],
        'storingsdiagnose' => [
            'title'            => 'Storingsdiagnose',
            'menu'             => 'Storingsdiagnose',
            'kort'             => 'Foutcodes uitlezen en storingen gericht oplossen.',
            'icon'             => 'fa-bug',
            'meta_title'       => 'Storingsdiagnose: motorlampje uitlezen | Overbeek Hummelo',
            'meta_description' => 'Dashboardlampje aan? In Hummelo lezen we foutcodes en live data uit, testen we gericht componenten en bedrading en leggen we de oplossing helder uit.',
            'intro'            => 'Dashboardlampje aan of een storing die steeds terugkomt? Wij lezen uw auto uit, meten gericht na en vinden de oorzaak.',
            'wat_title'        => "Hoe pakken we een\n storing aan?",
            'wat_intro'        => 'Uitlezen is stap één. Daarna testen we gericht componenten en bedrading, zodat we niet op de gok onderdelen vervangen.',
            'stappen'          => [
                ['title' => 'Uitlezen', 'desc' => 'Foutcodes, freeze-frames en live data'],
                ['title' => 'Metingen & tests', 'desc' => 'Druk, vacuüm, spanning, signaalvormen'],
                ['title' => 'Plan & reparatie', 'desc' => 'Heldere uitleg + doelgerichte oplossing'],
            ],
            'uitleg'           => [
                ['/assets/foto/werkplaats-stan-motorkap.jpg', 'Uitlezen', 'Stan sluit de diagnoseapparatuur aan en leest foutcodes en live data uit.'],
                ['/assets/foto/storingsdiagnose-signaal.jpg', 'Meten', 'Met de oscilloscoop bekijken we de signalen van sensoren en bedrading.'],
                ['/assets/foto/werkplaats-overzicht.jpg', 'Oplossen', 'Als de oorzaak vaststaat, leggen we uit wat er aan de hand is en repareren we gericht.'],
            ],
        ],
        'automaat-spoelen' => [
            'title'            => 'Automaat spoelen',
            'menu'             => 'Automaat spoelen',
            'kort'             => 'Automatische versnellingsbak spoelen met verse olie.',
            'icon'             => 'fa-gears',
            'meta_title'       => 'Automaat spoelen in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'Automaat spoelen in Hummelo: met onze spoelmachine gaan oude olie en vuil uit de versnellingsbak en komt er verse olie in, voor soepel schakelen.',
            'intro'            => 'Een automatische versnellingsbak schakelt het soepelst met schone olie. Met onze spoelmachine spoelen we de oude olie en het vuil eruit en vullen we de bak met verse olie.',
            'wat_title'        => "Waarom de automaat\n spoelen?",
            'wat_intro'        => 'Bij alleen aftappen blijft een deel van de oude olie in de bak achter. Spoelen ververst de olie veel grondiger, en dat helpt schokkerig of traag schakelen te voorkomen.',
            'stappen'          => [
                ['title' => 'Aansluiten', 'desc' => 'De spoelmachine wordt onder de auto aangesloten'],
                ['title' => 'Spoelen', 'desc' => 'Oude olie en vuil eruit, verse transmissieolie erin'],
                ['title' => 'Controle', 'desc' => 'Oliepeil en werking controleren, met een proefrit'],
            ],
            'uitleg'           => [
                ['/assets/foto/automaat-spoelen-aansluiten.jpg', 'Aansluiten', 'Met de auto op de brug sluiten we de spoelmachine aan op de versnellingsbak.'],
                ['/assets/foto/automaat-spoelen-machine.jpg', 'De spoelmachine', 'De machine spoelt de oude olie en het vuil uit de bak.'],
                ['/assets/foto/automaat-spoelen-onderzijde.jpg', 'Verse olie', 'De bak wordt gevuld met de transmissieolie die de fabrikant voorschrijft.'],
            ],
        ],
        // Slug blijft 'schade': bestaande links en zoekresultaten blijven werken
        'schade' => [
            'title'            => 'Schadereparatie',
            'menu'             => 'Schadereparatie',
            'kort'             => 'Kleine en grote schades vakkundig gerepareerd.',
            'icon'             => 'fa-car-burst',
            'meta_title'       => 'Schadereparatie auto in Hummelo | Autobedrijf Overbeek',
            'meta_description' => 'Schade aan uw auto? Wij repareren kleine en grote schades in Hummelo, van parkeerdeuk tot aanrijdingsschade. Bel ons gerust voor de mogelijkheden.',
            'intro'            => 'Schade aan uw auto? Wij repareren kleine en grote schades. Bel of kom langs, dan bekijken we samen de mogelijkheden.',
            'wat_title'        => "Hoe pakken we\n schade aan?",
            'wat_intro'        => 'Van een kleine parkeerdeuk tot grotere aanrijdingsschade: we bekijken de schade en vertellen u wat de mogelijkheden zijn. Neem gerust contact op voor meer informatie.',
            'stappen'          => [
                ['title' => 'Schade bekijken', 'desc' => 'We beoordelen de schade en bespreken de mogelijkheden'],
                ['title' => 'Repareren', 'desc' => 'Kleine en grote schades vakkundig hersteld'],
                ['title' => 'Afwerking', 'desc' => 'Netjes afgewerkt en gecontroleerd opgeleverd'],
            ],
        ],
        'diversen' => [
            'title'            => 'Diverse reparaties',
            'menu'             => 'Diversen',
            'kort'             => 'Uitlaat, koppeling, vering, trekhaak en meer.',
            'icon'             => 'fa-screwdriver-wrench',
            'meta_title'       => 'Uitlaat, koppeling, vering & trekhaak | Overbeek Hummelo',
            'meta_description' => 'Diverse reparaties in Hummelo: uitlaat en roetfilter, koppeling, schokdempers en vering en trekhaakmontage. Plan online een afspraak of bel ons.',
            'intro'            => 'Naast onderhoud en APK helpen we u ook met diverse reparaties: van uitlaat en roetfilter tot koppeling, schokdempers en vering en trekhaakmontage.',
            'wat_title'        => "Waar kunt u nog\n meer voor terecht?",
            'wat_intro'        => 'Staat uw reparatie er niet tussen? Bel ons gerust, dan denken we met u mee.',
            'stappen'          => [
                ['title' => 'Uitlaat & roetfilter', 'desc' => 'Lekkages verhelpen, roetfilter reinigen of vervangen', 'icon' => 'fa-mask-face'],
                ['title' => 'Koppeling', 'desc' => 'Bij slippen of zwaar schakelen: plaat, drukgroep en lager', 'icon' => 'fa-gear'],
                ['title' => 'Schokdempers & vering', 'desc' => 'Dempers en veren testen en per as vervangen', 'icon' => 'fa-car-bump'],
                ['title' => 'Trekhaak montage', 'desc' => 'Vast of afneembaar, inclusief kabelset en codering', 'icon' => 'fa-truck-tow'],
            ],
            'uitleg'           => [
                ['/assets/foto/uitlaat-controle.jpg', 'Uitlaat & roetfilter', 'We sporen lekkages op en reinigen of vervangen het roetfilter of uitlaatdelen.'],
                ['/assets/foto/koppeling-onderzijde.jpg', 'Koppeling', 'Slipt de koppeling of schakelt de auto zwaar? Dan vervangen we koppelingsplaat, drukgroep en lager.'],
                ['/assets/foto/vering-onderstel.jpg', 'Schokdempers & vering', 'We testen dempers en veren en vervangen ze per as, links en rechts tegelijk.'],
            ],
        ],
    ];

    /** Oude dienstpagina's, opgegaan in een van de diensten hierboven: 301 zodat links en zoekresultaten blijven werken. */
    private const DOORVERWIJZINGEN = [
        'olie-en-filters'          => 'onderhoud',
        'remmen-vervangen'         => 'onderhoud',
        'accu-service'             => 'onderhoud',
        'distributieriem'          => 'onderhoud',
        'verlichting'              => 'onderhoud',
        'ruitreparatie-vervanging' => 'schade',
        'uitlaat-roetfilter'       => 'diversen',
        'schokdempers-vering'      => 'diversen',
        'koppeling-vervangen'      => 'diversen',
        'trekhaak-montage'         => 'diversen',
    ];

    /** Alle dienst-slugs, voor de sitemap. */
    public static function slugs(): array
    {
        return array_keys(self::DIENSTEN);
    }

    /** Voor menu en homepage: slug => ['menu' => ..., 'kort' => ..., 'icon' => ...], in vaste volgorde. */
    public static function overzicht(): array
    {
        return array_map(fn ($dienst) => [
            'menu' => $dienst['menu'],
            'kort' => $dienst['kort'],
            'icon' => $dienst['icon'],
        ], self::DIENSTEN);
    }

    public function show(string $slug)
    {
        if (isset(self::DOORVERWIJZINGEN[$slug])) {
            return redirect()->route('diensten.show', self::DOORVERWIJZINGEN[$slug], 301);
        }

        // Geen Arr::get: die leest punten als pad, waardoor /diensten/apk.title een 500 gaf
        $dienst = self::DIENSTEN[$slug] ?? abort(404);

        return view('diensten.show', [
            'slug'   => $slug,
            'dienst' => $dienst,
        ]);
    }
}
