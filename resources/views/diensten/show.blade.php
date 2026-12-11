{{-- resources/views/diensten/show.blade.php --}}
<!DOCTYPE html>
<html lang="nl">
<head>
  @include('layouts.head', [
      'titel' => $dienst['meta_title'] ?? $dienst['title'].' in Hummelo | Autobedrijf Overbeek',
      'beschrijving' => $dienst['meta_description'] ?? $dienst['intro'],
      'afbeelding' => \App\Support\Seo::url('/assets/foto/hero/'.$slug.'.jpg'),
      'schema' => [
          \App\Support\GestructureerdeData::dienst($dienst['title'], \App\Support\Seo::canonical()),
          \App\Support\GestructureerdeData::kruimelpad(['Home' => \App\Support\Seo::url('/'), $dienst['title'] => \App\Support\Seo::canonical()]),
      ],
    ])
</head>
<body class="bg-[#0D1821]">

  @include('layouts.header')

  <x-hero :foto="$slug" :alt="$dienst['title'].' bij Autobedrijf Overbeek in Hummelo'"
    :titel="$dienst['title'].' in Hummelo'" :kruimels="[$dienst['title'] => null]" :intro="$dienst['intro']">
    <x-hero-knop :href="$bedrijf->afspraakUrl()" extern>Afspraak inplannen</x-hero-knop>
    <x-hero-knop :href="$bedrijf->telefoonLink()" variant="tweede" icoon="fa-phone">Bel {{ $bedrijf->telefoon() }}</x-hero-knop>
  </x-hero>

  {{-- Wat / uitleg + stappen + CTA --}}
  <div class="w-full h-auto pt-10 md:pt-16 pb-12 md:pb-20">
    <div class="max-w-[1400px] mx-auto px-4">
      <div class="w-full flex flex-col md:flex-row gap-6 md:gap-8 justify-between items-start md:items-end mb-6 md:mb-8">
        <div class="w-full md:w-1/2">
          <h2 class="text-2xl md:text-4xl text-white font-bold leading-tight">
            {!! nl2br(e($dienst['wat_title'])) !!}
          </h2>
        </div>
        <div class="w-full md:w-1/2">
          <p class="text-sm md:text-base text-white/90 font-medium md:text-end md:ml-auto md:max-w-[80%]">
            {{ $dienst['wat_intro'] }}
          </p>
        </div>
      </div>

      @php $stappen = $dienst['stappen'] ?? []; @endphp
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
        @foreach ($stappen as $i => $stap)
          <div class="flex items-start gap-4 bg-[#142533] rounded-xl p-4 md:p-5">
            {{-- Genummerd bij stappen, met icoon bij losse onderdelen (bijv. Diversen) --}}
            <div class="shrink-0 w-9 h-9 md:w-10 md:h-10 rounded-full bg-white/10 border border-white/15 flex items-center justify-center text-white font-semibold">
              @isset($stap['icon'])
                <i class="fa-solid {{ $stap['icon'] }} text-sm" aria-hidden="true"></i>
              @else
                {{ $i + 1 }}
              @endisset
            </div>
            <div class="w-px self-stretch bg-white/10"></div>
            <div class="min-w-0">
              <h3 class="text-white font-semibold text-base md:text-lg leading-snug">{{ $stap['title'] }}</h3>
              <p class="text-white/90 text-sm md:text-[15px] mt-1 leading-relaxed">{!! nl2br(e($stap['desc'])) !!}</p>
            </div>
          </div>
        @endforeach

        {{-- CTA-tegel vult de rij aan; bij vier tegels is de rij al vol (de hero heeft dezelfde knop) --}}
        @if (count($stappen) < 4)
          <a href="{{ $bedrijf->afspraakUrl() }}" target="_blank" rel="noopener"
             class="bg-blue-500 rounded-xl p-4 md:p-5 hover:bg-blue-600 transition text-white flex flex-col justify-center">
            <h3 class="font-semibold text-base md:text-lg">Afspraak maken?</h3>
            <p class="opacity-90 text-sm mt-1">Plan binnen 1 minuut uw afspraak in via onze online planner.</p>
          </a>
        @endif
      </div>

      @if (! empty($dienst['uitleg']))
        <h2 class="text-xl md:text-2xl text-white font-bold mt-12 md:mt-16 mb-5 md:mb-6">Zo gaat het in onze werkplaats</h2>
        <div @class(['grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4', 'lg:grid-cols-4' => count($dienst['uitleg']) === 4, 'lg:grid-cols-3' => count($dienst['uitleg']) !== 4])>
          @foreach ($dienst['uitleg'] as [$foto, $titel, $tekst])
            <figure class="bg-[#142533] rounded-xl overflow-hidden flex flex-col">
              <div class="skelet relative aspect-[4/3] overflow-hidden">
                <img src="{{ $foto }}" alt="{{ $titel }}" width="1200" height="900" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
              </div>
              <figcaption class="p-4 md:p-5">
                <h3 class="text-white font-semibold text-base md:text-lg leading-snug">{{ $titel }}</h3>
                <p class="text-white/80 text-sm md:text-[15px] mt-1 leading-relaxed">{{ $tekst }}</p>
              </figcaption>
            </figure>
          @endforeach
        </div>
      @endif
    </div>
  </div>

  {{-- Extra informatie --}}
  <div class="w-full h-auto bg-white">
    <div class="max-w-[1400px] mx-auto py-12 md:py-20 px-4">
      <h2 class="text-2xl md:text-4xl text-[#0D1821] font-bold text-center mb-4 md:mb-6">Extra informatie</h2>
      <p class="text-[#0D1821]/90 text-base md:text-xl leading-relaxed max-w-[800px] mx-auto text-center">
        Bij ons weet u vooraf waar u aan toe bent. Kleine aanpassingen doen we direct in overleg.
        Diensten combineren met onderhoud of APK? Geen probleem!
      </p>
    </div>
  </div>

  @include('layouts.footer')
</body>
</html>
