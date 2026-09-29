{{--
  Foutpagina in de gewone site-opmaak (4xx). Gebruik:
  @include('errors.pagina', ['code' => 404, 'kop' => '...', 'tekst' => '...', 'knoppen' => [[label, url, extern?], ...]])
  De eerste knop is de hoofdknop. Zonder knoppen: homepage en contact.
--}}
@php
  $knoppen ??= [['Naar de homepage', url('/')], ['Contact & openingstijden', route('contact')]];
  $zonderPopup = true;
@endphp
<!DOCTYPE html>
<html lang="nl">
<head>
    @include('layouts.head', [
        'titel' => "$kop | Autobedrijf Overbeek",
        'beschrijving' => $tekst,
        'robots' => 'noindex, follow',
    ])
</head>
<body class="bg-[#0D1821]">
    @include('layouts.header')

    <main class="w-full pt-28 md:pt-40 pb-16 md:pb-24">
        <div class="max-w-[48rem] mx-auto px-4">
            <p class="text-[#2b7fff] font-semibold mb-2">Foutcode {{ $code }}</p>
            <h1 class="text-3xl md:text-5xl text-white font-bold mb-4">{{ $kop }}</h1>
            <p class="text-white/80 mb-8">{{ $tekst }}</p>
            <div class="flex flex-wrap gap-3">
                @foreach ($knoppen as $knop)
                    <a href="{{ $knop[1] }}" @if ($knop[2] ?? false) target="_blank" rel="noopener" @endif
                       class="w-full sm:w-auto text-center px-6 py-3 rounded-[3px] {{ $loop->first ? 'bg-blue-500 hover:bg-blue-600' : 'bg-white/10 hover:bg-white/15' }} transition text-white font-semibold text-[15px]">{{ $knop[0] }}</a>
                @endforeach
            </div>
        </div>
    </main>

    @include('layouts.footer')
</body>
</html>
