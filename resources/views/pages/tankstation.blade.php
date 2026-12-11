{{-- resources/views/pages/tankstation.blade.php --}}
<!DOCTYPE html>
<html lang="nl">
<head>
    @include('layouts.head', [
        'titel' => 'Tankstation Hummelo: tanken & shop | Autobedrijf Overbeek',
        'beschrijving' => $metaBeschrijving,
        'afbeelding' => \App\Support\Seo::url('/assets/foto/hero/tankstation.jpg'),
        'schema' => [\App\Support\GestructureerdeData::kruimelpad(['Home' => \App\Support\Seo::url('/'), 'Tankstation' => \App\Support\Seo::url('/tankstation')])],
      ])
</head>
<body class="bg-[#0D1821]">


    @include('layouts.header')

    <x-hero foto="tankstation" alt="De pompen van Tankstation Overbeek voor het pand aan de Dorpsstraat in Hummelo"
        titel="Tankstation Overbeek in Hummelo" :kruimels="['Tankstation' => null]"
        intro="Altijd scherpe brandstofprijzen{{ $tankdagen ? ', '.$tankdagen.' geopend' : '' }}. Snel en gemakkelijk tanken aan de {{ $bedrijf->straat() }}."
        :vertrouwen="['Benzine en diesel', $tankdagen ? 'Open '.$tankdagen : 'Bemand en onbemand tanken', 'Shop met auto-artikelen']">
        <x-hero-knop :href="$bedrijf->routeUrl()" icoon="fa-route" extern>Route plannen</x-hero-knop>
        <x-hero-knop :href="$bedrijf->telefoonLink()" variant="tweede" icoon="fa-phone">Bel {{ $bedrijf->telefoon() }}</x-hero-knop>
    </x-hero>

    {{-- Info + openingstijden --}}
    <div class="w-full h-auto">
        <div class="max-w-[1400px] mx-auto px-4 py-12 md:py-20 flex flex-col lg:flex-row gap-8 lg:gap-16">
            <div class="w-full lg:w-1/2 flex flex-col justify-center">
                <h2 class="text-2xl md:text-4xl text-white font-bold mb-2">Tanken bij Overbeek</h2>
                <h3 class="text-base md:text-xl text-[#2b7fff] font-semibold mb-4 md:mb-6">Voordelig tanken in Hummelo</h3>
                <p class="text-white/90 leading-relaxed mb-3">
                    Ons tankstation is gelegen aan de Dorpsstraat in Hummelo en biedt scherpe brandstofprijzen voor zowel benzine als diesel. Snel tanken zonder lange wachttijden{{ $tankdagen ? ", $tankdagen" : '' }}.
                </p>
                <p class="text-white/90 leading-relaxed mb-3">
                    Of u nu klant bent van onze werkplaats of gewoon voordelig wilt tanken in de regio: u bent van harte welkom.
                </p>
                <p class="text-white/90 leading-relaxed mb-6">
                    {{ $bedrijf->straat() }}, {{ $bedrijf->postcode() }} {{ $bedrijf->plaats() }}
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ $bedrijf->telefoonLink() }}" class="px-6 py-3 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition text-white font-semibold text-[15px]">Bel ons</a>
                    <a href="{{ $bedrijf->routeUrl() }}" target="_blank" rel="noopener" class="px-6 py-3 rounded-[3px] bg-white/10 hover:bg-white/15 transition text-white font-semibold text-[15px]">Route plannen</a>
                </div>
            </div>

            <div class="w-full lg:w-1/2">
                <div class="bg-[#142533] rounded-xl p-6 md:p-8">
                    <h3 class="text-xl md:text-2xl text-white font-bold mb-6">Openingstijden tankstation</h3>
                    <div class="flex flex-col gap-8">
                        @foreach (['tankstation_onbemand' => 'Onbemand: tanken met pin', 'tankstation_bemand' => 'Bemand'] as $groep => $label)
                            @continue(! $bedrijf->toonOpeningstijden($groep))
                            <div>
                                <h4 class="text-sm uppercase tracking-wide text-white/60 font-semibold mb-3">{{ $label }}</h4>
                                <ul class="flex flex-col gap-3">
                                    @foreach ($bedrijf->openingstijden($groep) as $dag)
                                        <li class="flex justify-between {{ $dag['status'] === 'gesloten' ? 'text-white/50 italic' : 'text-white' }} {{ $loop->last ? '' : 'border-b border-white/10 pb-3' }}">
                                            <span>{{ $dag['dag'] }}</span><span @class(['font-semibold' => $dag['status'] !== 'gesloten'])>{{ $dag['tijden'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                                @if ($bedrijf->opmerking($groep))
                                    <p class="text-white/50 italic text-sm mt-3">{{ $bedrijf->opmerking($groep) }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-[1400px] mx-auto px-4 pb-12 md:pb-20">
            <x-bento :fotos="[
                ['/assets/foto/tankstation-pompen.jpg', 'De pompen van Tankstation Overbeek voor het pand aan de Dorpsstraat in Hummelo', 'groot'],
                ['/assets/foto/tankstation-tanken-hoog.jpg', 'Een medewerker helpt een klant met tanken bij Tankstation Overbeek', 'hoog'],
                ['/assets/foto/tankstation-betaalautomaat.jpg', 'Betaalautomaat voor onbemand tanken', 'klein'],
                ['/assets/foto/tankstation-totalenergies.jpg', 'Het TotalEnergies-bord bij Tankstation Overbeek', 'klein'],
            ]" />
        </div>
    </div>

    {{-- Shop / winkelassortiment --}}
    <div class="w-full h-auto bg-white">
        <div class="max-w-[1400px] mx-auto px-4 py-12 md:py-20">
            <h2 class="text-2xl md:text-4xl text-[#0D1821] font-bold text-center mb-3">Onze shop</h2>
            <p class="text-[#0D1821]/70 text-center max-w-[600px] mx-auto mb-10">Naast tanken kunt u bij ons terecht voor diverse producten. Loop gerust even binnen!</p>

            @php
                $producten = [
                    ['icon' => 'fa-oil-can',        'title' => 'Motorolie',             'desc' => 'Groot assortiment motorolie van o.a. Total, Liqui Moly en ELF in diverse viscositeiten.'],
                    ['icon' => 'fa-droplet',        'title' => 'AdBlue',                'desc' => 'AdBlue in handige 10-liter jerrycans voor dieselvoertuigen.'],
                    ['icon' => 'fa-spray-can',      'title' => 'Ruitenvloeistof',       'desc' => 'Zomer- en wintervloeistof, kant-en-klaar of als concentraat.'],
                    ['icon' => 'fa-snowflake',      'title' => 'Koelvloeistof',         'desc' => 'Antivries en koelvloeistof voor alle motortypen.'],
                    ['icon' => 'fa-wind',           'title' => 'Ruitenwissers',         'desc' => 'Wisserbladen in diverse maten, direct meenemen.'],
                    ['icon' => 'fa-car',            'title' => 'Autoverzorging',        'desc' => 'Autowas, polish, velgenreiniger, bandenzwart en microvezel doeken.'],
                    ['icon' => 'fa-fire-flame-simple','title' => 'Brandstofsysteem',    'desc' => 'Brandstofadditieven en systeemreinigers van Liqui Moly en anderen.'],
                    ['icon' => 'fa-circle-dot',     'title' => 'Wieldoppen',            'desc' => 'Wieldoppensets in 15" en 16" voor een nette afwerking.'],
                    ['icon' => 'fa-gas-pump',       'title' => 'Jerrycans',             'desc' => 'Goedgekeurde jerrycans voor brandstof in diverse maten.'],
                    ['icon' => 'fa-lightbulb',      'title' => 'Autolampen',            'desc' => 'Koplampen, achterlichten en stadslichtjes van Bosch en meer.'],
                    ['icon' => 'fa-mobile-screen',  'title' => 'Smartphone accessoires','desc' => 'Telefoonhouders, laders, kabels en screenprotectors.'],
                    ['icon' => 'fa-spray-can-sparkles','title' => 'Spuitbussen',        'desc' => 'Lakspray, WD-40, siliconenspray en overige spuitbussen.'],
                ];
            @endphp

            <x-bento class="mb-6" :fotos="[
                ['/assets/foto/shop-spuitbussen.jpg', 'Spuitbussen zoals WD-40 in de shop van Tankstation Overbeek', 'groot'],
                ['/assets/foto/shop-schap-hoog.jpg', 'Autoverzorgingsproducten in het schap van de shop', 'hoog'],
                ['/assets/foto/shop-motorolie.jpg', 'Motorolie in de shop van Tankstation Overbeek', 'klein'],
                ['/assets/foto/shop-ruitenvloeistof.jpg', 'Ruitenvloeistof en antivries in de shop', 'klein'],
            ]" />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($producten as $product)
                    <div class="rounded-xl p-5 ring-1 ring-[#eeeeee] bg-gray-50 flex flex-col gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#0D1821] text-white flex items-center justify-center">
                            <i class="fa-solid {{ $product['icon'] }}"></i>
                        </div>
                        <h3 class="text-[#0D1821] font-semibold text-lg">{{ $product['title'] }}</h3>
                        <p class="text-[#0D1821]/70 text-sm leading-relaxed">{{ $product['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>
</html>
