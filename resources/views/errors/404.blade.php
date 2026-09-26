{{-- Nederlandse 404-pagina met navigatie, zodat bezoekers van oude of kapotte links niet vastlopen --}}
<!DOCTYPE html>
<html lang="nl">
<head>
    @include('layouts.head', [
        'titel' => 'Pagina niet gevonden | Autobedrijf Overbeek',
        'beschrijving' => 'Deze pagina bestaat niet (meer). Ga naar de homepage van Autobedrijf Overbeek in Hummelo of neem contact met ons op.',
        'robots' => 'noindex, follow',
    ])
</head>
<body class="bg-[#0D1821]">
    @include('layouts.header')

    <main class="w-full pt-28 md:pt-40 pb-16 md:pb-24">
        <div class="max-w-[48rem] mx-auto px-4">
            <p class="text-[#2b7fff] font-semibold mb-2">Foutcode 404</p>
            <h1 class="text-3xl md:text-5xl text-white font-bold mb-4">Deze pagina bestaat niet (meer)</h1>
            <p class="text-white/80 mb-8">Misschien is de pagina verplaatst of klopt de link niet. Hiermee komt u verder:</p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ url('/') }}" class="px-6 py-3 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition text-white font-semibold text-[15px]">Naar de homepage</a>
                <a href="{{ route('diensten.show', 'apk') }}" class="px-6 py-3 rounded-[3px] bg-white/10 hover:bg-white/15 transition text-white font-semibold text-[15px]">Werkplaats &amp; APK</a>
                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-[3px] bg-white/10 hover:bg-white/15 transition text-white font-semibold text-[15px]">Contact &amp; openingstijden</a>
                <a href="{{ $bedrijf->occasionsUrl() }}" target="_blank" rel="noopener" class="px-6 py-3 rounded-[3px] bg-white/10 hover:bg-white/15 transition text-white font-semibold text-[15px]">Occasions</a>
            </div>
        </div>
    </main>

    @include('layouts.footer')
</body>
</html>
