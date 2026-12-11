{{-- resources/views/pages/contact.blade.php --}}
<!DOCTYPE html>
<html lang="nl">
<head>
    @include('layouts.head', [
        'titel' => 'Contact & openingstijden | Autobedrijf Overbeek Hummelo',
        'beschrijving' => "Autobedrijf Overbeek, {$bedrijf->straat()}, {$bedrijf->postcode()} {$bedrijf->plaats()}. Bel {$bedrijf->telefoon()} of mail ons. Openingstijden van werkplaats en tankstation en route.",
    ])
</head>
<body class="bg-[#0D1821]">
    @include('layouts.header')

    <main class="w-full pt-28 md:pt-40 pb-12 md:pb-20">
        <div class="max-w-[1400px] mx-auto px-4">
            <h1 class="text-3xl md:text-5xl text-white font-bold mb-4">Contact &amp; openingstijden</h1>
            <p class="text-white/80 max-w-[40rem] mb-10">Bel, mail of kom langs aan de {{ $bedrijf->straat() }} in {{ $bedrijf->plaats() }}. Een afspraak voor de werkplaats plant u ook eenvoudig online.</p>

            <div class="grid lg:grid-cols-3 gap-6">
                <section class="bg-[#142533] rounded-xl p-6 md:p-8" aria-labelledby="kop-gegevens">
                    <h2 id="kop-gegevens" class="text-xl md:text-2xl text-white font-bold mb-6">Autobedrijf Overbeek</h2>
                    <address class="not-italic text-white/90 leading-relaxed mb-6">
                        {{ $bedrijf->straat() }}<br>
                        {{ $bedrijf->postcode() }} {{ $bedrijf->plaats() }}
                    </address>
                    <ul class="flex flex-col gap-3 text-white mb-8">
                        <li><a href="{{ $bedrijf->telefoonLink() }}" class="hover:underline flex items-center gap-3"><i class="fa-solid fa-phone w-4 text-center text-[#2b7fff]" aria-hidden="true"></i> {{ $bedrijf->telefoon() }}</a></li>
                        <li><a href="mailto:{{ $bedrijf->email() }}" class="hover:underline flex items-center gap-3"><i class="fa-solid fa-envelope w-4 text-center text-[#2b7fff]" aria-hidden="true"></i> {{ $bedrijf->email() }}</a></li>
                        @if ($bedrijf->kvk())
                            <li class="text-white/70 flex items-center gap-3"><i class="fa-solid fa-building w-4 text-center text-[#2b7fff]" aria-hidden="true"></i> KVK {{ $bedrijf->kvk() }}</li>
                        @endif
                    </ul>
                    <div class="flex flex-col sm:flex-row lg:flex-col gap-3">
                        <a href="{{ $bedrijf->afspraakUrl() }}" target="_blank" rel="noopener" class="text-center px-6 py-3 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition text-white font-semibold text-[15px]">Afspraak maken</a>
                        <a href="{{ $bedrijf->routeUrl() }}" target="_blank" rel="noopener" class="text-center px-6 py-3 rounded-[3px] bg-white/10 hover:bg-white/15 transition text-white font-semibold text-[15px]">Route plannen</a>
                    </div>
                </section>

                @foreach (\App\Support\Bedrijfsgegevens::OPENINGSTIJDEN as $groep => $blok)
                    @continue(! $bedrijf->toonOpeningstijden($groep))
                    <section class="bg-[#142533] rounded-xl p-6 md:p-8" aria-labelledby="kop-{{ $groep }}">
                        <h2 id="kop-{{ $groep }}" class="text-xl md:text-2xl text-white font-bold mb-6">{{ $blok }}</h2>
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
                    </section>
                @endforeach
            </div>

            <div class="skelet relative w-full aspect-[16/7] overflow-hidden rounded-xl mt-6">
                <img src="/assets/foto/pand-dorpsstraat.jpg" alt="Het pand van Autobedrijf Overbeek aan de {{ $bedrijf->straat() }} in {{ $bedrijf->plaats() }}" width="1600" height="700" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
            </div>
        </div>
    </main>

    @include('layouts.footer')
</body>
</html>
