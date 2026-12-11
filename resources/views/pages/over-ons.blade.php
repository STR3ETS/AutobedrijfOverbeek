{{-- resources/views/pages/over-ons.blade.php --}}
<!DOCTYPE html>
<html lang="nl">
<head>
    @include('layouts.head', [
        'titel' => 'Over ons: familiebedrijf in Hummelo | Autobedrijf Overbeek',
        'beschrijving' => 'Autobedrijf Overbeek is een familiebedrijf aan de Dorpsstraat in Hummelo. Maak kennis met onze werkplaats, occasions, tankstation en taxi & verhuur.',
        'afbeelding' => \App\Support\Seo::url('/assets/foto/hero/over-ons.jpg'),
        'schema' => [\App\Support\GestructureerdeData::kruimelpad(['Home' => \App\Support\Seo::url('/'), 'Over ons' => \App\Support\Seo::url('/over-ons')])],
      ])
</head>
<body class="bg-[#0D1821]">


    @include('layouts.header')

    <x-hero foto="over-ons" alt="Twee generaties Overbeek bij het tankstation aan de Dorpsstraat in Hummelo"
        titel="Over Autobedrijf Overbeek" :kruimels="['Over ons' => null]"
        intro="Een familiebedrijf met drie generaties vakmanschap. Eerlijke service, persoonlijke aandacht en betrouwbare mobiliteit in Hummelo sinds 1957.">
        <x-hero-knop :href="$bedrijf->afspraakUrl()" extern>Afspraak inplannen</x-hero-knop>
        <x-hero-knop :href="route('contact')" variant="tweede" icoon="fa-location-dot">Contact &amp; openingstijden</x-hero-knop>
    </x-hero>

    {{-- Familie / verhaal --}}
    <div class="w-full h-auto">
        <div class="max-w-[1400px] mx-auto px-4 py-12 md:py-20 flex flex-col lg:flex-row gap-8 lg:gap-16 items-stretch">
            <div class="w-full lg:w-1/2 flex gap-4">
                <div class="flex-1 h-[260px] md:h-auto skelet relative overflow-hidden rounded-xl">
                    <img src="/assets/foto/werkplaats-verkoop-deur.jpg" alt="Doorkijk naar de werkplaats van Autobedrijf Overbeek, met de deur naar werkplaats en verkoop" width="900" height="1200" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover object-[60%_50%]">
                </div>
                <div class="flex-1 flex flex-col gap-4">
                    <div class="w-full h-[125px] md:h-1/2 skelet relative overflow-hidden rounded-xl">
                        <img src="/assets/foto/stan-overbeek.jpg" alt="Stan Overbeek in de werkplaats van Autobedrijf Overbeek" width="1200" height="750" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover object-[70%_40%]">
                    </div>
                    <div class="w-full h-[125px] md:h-1/2 skelet relative overflow-hidden rounded-xl">
                        <img src="/assets/foto/werkplaats-motorruimte.jpg" alt="Stan Overbeek controleert de motorruimte van een auto" width="1200" height="750" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover object-[60%_40%]">
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 flex flex-col justify-center">
                <h2 class="text-2xl md:text-4xl text-white font-bold">Autobedrijf Overbeek</h2>
                <h3 class="text-base md:text-xl text-[#2b7fff] font-semibold mb-4 md:mb-6">Sinds 1957 een vertrouwd adres in Hummelo</h3>
                <p class="text-white/90 leading-relaxed mb-3">
                    Autobedrijf Overbeek staat voor betrouwbaarheid en vakmanschap. In onze moderne werkplaats combineren we jarenlange ervaring met de nieuwste apparatuur.
                </p>
                <p class="text-white/90 leading-relaxed mb-3">
                    Of het nu gaat om APK, onderhoud, aircoservice of storingsdiagnose: we denken met u mee en houden u mobiel. Ons team kent korte lijnen en geeft eerlijk advies.
                </p>
                <p class="text-white font-semibold border-l-2 border-[#2b7fff] pl-4 italic mb-4">"We behandelen elke klant alsof het familie is."</p>
                <p class="text-white/90 mb-8">{{ $bedrijf->straat() }}, {{ $bedrijf->plaats() }}</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ $bedrijf->afspraakUrl() }}" target="_blank" class="px-6 py-3 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition text-white font-semibold text-[15px]">Plan een afspraak in</a>
                    <a href="{{ $bedrijf->occasionsUrl() }}" target="_blank" rel="noopener" class="px-6 py-3 rounded-[3px] bg-white/10 hover:bg-white/15 transition text-white font-semibold text-[15px]">Bekijk occasions</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Sfeerbeelden --}}
    <div class="w-full h-auto">
        <div class="max-w-[1400px] mx-auto px-4 pb-12 md:pb-20">
            <h2 class="text-2xl md:text-4xl text-white font-bold mb-6 md:mb-8">Een kijkje achter de schermen</h2>
            <x-bento :fotos="[
                ['/assets/foto/overbeek-team-tankstation.jpg', 'Het team van Autobedrijf Overbeek bij het tankstation aan de Dorpsstraat in Hummelo', 'groot'],
                ['/assets/foto/overbeek-klantgesprek-hoog.jpg', 'Persoonlijk gesprek met een klant op het kantoor van Autobedrijf Overbeek', 'hoog'],
                ['/assets/foto/overbeek-historie.jpg', 'Historische foto\'s van Autobedrijf Overbeek in Hummelo', 'klein'],
                ['/assets/foto/overbeek-kantoor.jpg', 'Telefonisch contact met een klant op kantoor', 'klein'],
                ['/assets/foto/overbeek-aflevering-breed.jpg', 'Aflevering van een auto aan een klant voor het pand van Autobedrijf Overbeek', 'breed'],
                ['/assets/foto/overbeek-historie-pand.jpg', 'Ingelijste foto\'s van het pand en de occasionshow van vroeger', 'klein'],
                ['/assets/foto/overbeek-wachtruimte.jpg', 'Doorkijk vanuit de wachtruimte naar de werkplaats', 'klein'],
            ]" />
        </div>
    </div>

    {{-- Waarden / USP --}}
    <div class="w-full h-auto bg-white">
        <div class="max-w-[1400px] mx-auto px-4 py-12 md:py-20">
            <h2 class="text-2xl md:text-4xl text-[#0D1821] font-bold text-center mb-8">Waar wij voor staan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                @php
                    $usp = [
                        ['icon' => 'fa-handshake', 'title' => 'Eerlijk advies', 'desc' => 'Transparant en duidelijk: u weet vooraf waar u aan toe bent.'],
                        ['icon' => 'fa-screwdriver-wrench', 'title' => 'Vakmanschap', 'desc' => 'Geschoolde monteurs, moderne apparatuur en originele onderdelen.'],
                        ['icon' => 'fa-clock', 'title' => 'Snel geholpen', 'desc' => 'We plannen efficiënt en denken mee met uw agenda.'],
                        ['icon' => 'fa-shield-halved', 'title' => 'Garantie', 'desc' => 'Rijklare occasions en reparaties met garantie.'],
                    ];
                @endphp

                @foreach($usp as $card)
                    <div class="rounded-xl p-5 ring-1 ring-[#eeeeee] bg-gray-50">
                        <div class="w-10 h-10 rounded-full bg-[#0D1821] text-white flex items-center justify-center mb-4">
                            <i class="fa-solid {{ $card['icon'] }}"></i>
                        </div>
                        <h3 class="text-[#0D1821] font-semibold text-lg mb-1">{{ $card['title'] }}</h3>
                        <p class="text-[#0D1821]/80 text-sm leading-relaxed">{{ $card['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>
</html>
