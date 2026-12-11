{{-- resources/views/pages/taxi-verhuur.blade.php --}}
<!DOCTYPE html>
<html lang="nl">
<head>
    @include('layouts.head', [
        'titel' => 'Taxi & busverhuur in Hummelo | Autobedrijf Overbeek',
        'beschrijving' => 'Taxi-, rolstoel- en luchthavenvervoer vanuit Hummelo. Of huur een bedrijfsauto (vanaf € 75 per dag), een personenbus (vanaf € 125) of een aanhangwagen.',
        'afbeelding' => \App\Support\Seo::url('/assets/foto/hero/taxi-verhuur.jpg'),
        'schema' => [\App\Support\GestructureerdeData::taxi(), \App\Support\GestructureerdeData::kruimelpad(['Home' => \App\Support\Seo::url('/'), 'Taxi & verhuur' => \App\Support\Seo::url('/taxi-verhuur')])],
      ])
</head>
<body class="bg-[#0D1821]">


    @include('layouts.header')

    <x-hero foto="taxi-verhuur" alt="Taxibus van Overbeek Personenvervoer in Hummelo"
        titel="Taxi & verhuur in Hummelo" :kruimels="['Taxi & verhuur' => null]"
        intro="Overbeek Personenvervoer rijdt al sinds 1957 vanuit Hummelo. Betrouwbaar vervoer, scherpe tarieven en persoonlijke service."
        :vertrouwen="['Taxi- en rolstoelvervoer', 'Luchthavenvervoer', 'Verhuur van bussen en aanhangwagens']">
        <x-hero-knop :href="$bedrijf->telefoonLink()" icoon="fa-phone">Bel voor een rit</x-hero-knop>
        <x-hero-knop href="#verhuur" variant="tweede" icoon="fa-van-shuttle">Bekijk verhuur</x-hero-knop>
    </x-hero>

    {{-- Taxi / Personenvervoer --}}
    <div class="w-full h-auto">
        <div class="max-w-[1400px] mx-auto px-4 py-12 md:py-20 flex flex-col lg:flex-row gap-8 lg:gap-16">
            <div class="w-full lg:w-1/2 flex flex-col justify-center">
                <h2 class="text-2xl md:text-4xl text-white font-bold mb-2">Personenvervoer</h2>
                <h3 class="text-base md:text-xl text-[#2b7fff] font-semibold mb-4 md:mb-6">Taxi & vervoer op maat</h3>
                <p class="text-white/90 leading-relaxed mb-3">
                    Overbeek Personenvervoer staat bekend om service en stiptheid. Wij beschikken over diverse taxi's, rolstoelbussen en minibussen. Voor elke vervoerswens hebben wij een passende oplossing.
                </p>
                <p class="text-white/90 leading-relaxed mb-6">
                    Wij verzorgen personenvervoer voor bedrijven, overheidsinstellingen, verenigingen, particulieren en diverse zorgverzekeraars. Voor zowel privéritten als zakelijke ritten, voor één of meerdere personen.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ $bedrijf->telefoonLink() }}" class="px-6 py-3 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition text-white font-semibold text-[15px]">Bel voor een rit</a>
                    <a href="mailto:{{ $bedrijf->email() }}" class="px-6 py-3 rounded-[3px] bg-white/10 hover:bg-white/15 transition text-white font-semibold text-[15px]">Stuur een e-mail</a>
                </div>
            </div>

            <div class="w-full lg:w-1/2">
                <div class="bg-[#142533] rounded-xl p-6 md:p-8">
                    <h3 class="text-xl md:text-2xl text-white font-bold mb-6">Luchthavenvervoer</h3>
                    <p class="text-white/90 leading-relaxed mb-4">
                        De ervaren chauffeurs van Overbeek zorgen al sinds jaar en dag dat menig vakantie- of zakenreis onbezorgd kan beginnen. Voor vervoer van en naar luchthavens hebben wij diverse mogelijkheden.
                    </p>
                    <p class="text-white/90 leading-relaxed mb-6">
                        Onze moderne, representatieve auto's en minibussen zijn uiteraard van alle gemakken voorzien.
                    </p>
                    <div class="flex flex-col gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-[#2b7fff] text-white flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-plane fa-sm"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold">Schiphol, Eindhoven, Düsseldorf</h4>
                                <p class="text-white/70 text-sm">Vervoer naar alle grote luchthavens</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-[#2b7fff] text-white flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-clock fa-sm"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold">Vroege & late vluchten</h4>
                                <p class="text-white/70 text-sm">Wij rijden op elk gewenst tijdstip</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-[#2b7fff] text-white flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-users fa-sm"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold">Groepen welkom</h4>
                                <p class="text-white/70 text-sm">Van 1 persoon tot een volledige bus</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-[1400px] mx-auto px-4 pb-12 md:pb-20">
            <x-bento :fotos="[
                ['/assets/foto/taxi-diensten.jpg', 'Taxibus van Overbeek met taxidiensten, schoolvervoer, rolstoelvervoer, groepsvervoer en verhuur', 'groot'],
                ['/assets/foto/taxi-personenvervoer-breed.jpg', 'Bus van Overbeek Personenvervoer', 'breed'],
                ['/assets/foto/taxi-bus.jpg', 'Motorkap van een bus van Overbeek Personenvervoer', 'klein'],
                ['/assets/foto/taxi-website.jpg', 'Zijkant van een taxibus met de website van Taxibedrijf Overbeek', 'klein'],
            ]" />
        </div>
    </div>

    {{-- Verhuur --}}
    <div id="verhuur" class="w-full h-auto bg-white scroll-mt-4">
        <div class="max-w-[1400px] mx-auto px-4 py-12 md:py-20">
            <h2 class="text-2xl md:text-4xl text-[#0D1821] font-bold text-center mb-3">Verhuur</h2>
            <p class="text-[#0D1821]/70 text-center max-w-[600px] mx-auto mb-10">Voordelig een bedrijfsauto, personenbus of aanhangwagen huren? Bij Overbeek kan dat al vanaf € 75,- per dag.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Bedrijfsauto --}}
                <div class="rounded-xl p-6 md:p-8 ring-1 ring-[#eeeeee] bg-gray-50">
                    <div class="w-12 h-12 rounded-full bg-[#0D1821] text-white flex items-center justify-center mb-4">
                        <i class="fa-solid fa-truck fa-lg"></i>
                    </div>
                    <h3 class="text-[#0D1821] font-bold text-xl mb-3">Bedrijfsauto verhuur</h3>
                    <p class="text-[#0D1821]/80 leading-relaxed mb-4">
                        Wij verhuren diverse bedrijfsauto's voor één of meerdere dagen. Voor de prijs hoeft u het niet te laten.
                    </p>
                    <ul class="flex flex-col gap-2 mb-4">
                        <li class="flex items-center gap-2 text-[#0D1821]">
                            <i class="fa-solid fa-check text-[#2b7fff]"></i>
                            <span>Vanaf <strong>€ 75,-</strong> per dag</span>
                        </li>
                        <li class="flex items-center gap-2 text-[#0D1821]">
                            <i class="fa-solid fa-check text-[#2b7fff]"></i>
                            <span>Eerste 200 km gratis</span>
                        </li>
                        <li class="flex items-center gap-2 text-[#0D1821]">
                            <i class="fa-solid fa-check text-[#2b7fff]"></i>
                            <span>Daarna € 0,30 per km</span>
                        </li>
                    </ul>
                    <a href="{{ $bedrijf->telefoonLink() }}" class="inline-block px-6 py-3 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition text-white font-semibold text-[15px]">Reserveren</a>
                </div>

                {{-- Busverhuur --}}
                <div class="rounded-xl p-6 md:p-8 ring-1 ring-[#eeeeee] bg-gray-50">
                    <div class="w-12 h-12 rounded-full bg-[#0D1821] text-white flex items-center justify-center mb-4">
                        <i class="fa-solid fa-van-shuttle fa-lg"></i>
                    </div>
                    <h3 class="text-[#0D1821] font-bold text-xl mb-3">Personenbus (9 personen)</h3>
                    <p class="text-[#0D1821]/80 leading-relaxed mb-4">
                        Een dagje uit met de familie of een groep vrienden? Wij verhuren luxe en comfortabele bussen voor maximaal negen personen. U rijdt zelf met rijbewijs B.
                    </p>
                    <ul class="flex flex-col gap-2 mb-4">
                        <li class="flex items-center gap-2 text-[#0D1821]">
                            <i class="fa-solid fa-check text-[#2b7fff]"></i>
                            <span>Vanaf <strong>€ 125,-</strong> per dag</span>
                        </li>
                        <li class="flex items-center gap-2 text-[#0D1821]">
                            <i class="fa-solid fa-check text-[#2b7fff]"></i>
                            <span>Eerste 150 km gratis</span>
                        </li>
                        <li class="flex items-center gap-2 text-[#0D1821]">
                            <i class="fa-solid fa-check text-[#2b7fff]"></i>
                            <span>Daarna € 0,35 per km</span>
                        </li>
                        <li class="flex items-center gap-2 text-[#0D1821]">
                            <i class="fa-solid fa-check text-[#2b7fff]"></i>
                            <span>Bestuurder minimaal 21 jaar</span>
                        </li>
                    </ul>
                    <a href="{{ $bedrijf->telefoonLink() }}" class="inline-block px-6 py-3 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition text-white font-semibold text-[15px]">Reserveren</a>
                </div>

                {{-- Aanhangwagens (foto's volgen) --}}
                <div class="rounded-xl p-6 md:p-8 ring-1 ring-[#eeeeee] bg-gray-50">
                    <div class="w-12 h-12 rounded-full bg-[#0D1821] text-white flex items-center justify-center mb-4">
                        <i class="fa-solid fa-trailer fa-lg"></i>
                    </div>
                    <h3 class="text-[#0D1821] font-bold text-xl mb-3">Aanhangwagens</h3>
                    <p class="text-[#0D1821]/80 leading-relaxed mb-4">
                        Iets groots vervoeren of een auto verplaatsen? Bij ons huurt u ook een aanhangwagen.
                    </p>
                    <ul class="flex flex-col gap-2 mb-4">
                        <li class="flex items-center gap-2 text-[#0D1821]">
                            <i class="fa-solid fa-check text-[#2b7fff]"></i>
                            <span>Huifaanhangwagen</span>
                        </li>
                        <li class="flex items-center gap-2 text-[#0D1821]">
                            <i class="fa-solid fa-check text-[#2b7fff]"></i>
                            <span>Tandemasser bakwagen</span>
                        </li>
                        <li class="flex items-center gap-2 text-[#0D1821]">
                            <i class="fa-solid fa-check text-[#2b7fff]"></i>
                            <span>Plateauwagen / autoambulance</span>
                        </li>
                    </ul>
                    <p class="text-[#0D1821]/70 text-sm mb-4">Prijs en beschikbaarheid op aanvraag.</p>
                    <a href="{{ $bedrijf->telefoonLink() }}" class="inline-block px-6 py-3 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition text-white font-semibold text-[15px]">Reserveren</a>
                </div>
            </div>

            <div class="mt-6 rounded-xl p-5 bg-[#0D1821]/5 ring-1 ring-[#eeeeee]">
                <p class="text-[#0D1821]/70 text-sm leading-relaxed">
                    Prijzen zijn inclusief BTW en exclusief brandstof (diesel). Prijzen voor meerdere dagen op aanvraag. Bij eventuele schade geldt een eigen risico van € 500,-.
                </p>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>
</html>
