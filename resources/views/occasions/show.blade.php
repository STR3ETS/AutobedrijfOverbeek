@php
  $titel = trim($occasion->titel().' '.$occasion->uitvoering);
  $beschrijving = \Illuminate\Support\Str::limit(implode(' · ', array_filter([
      $occasion->bouwjaar, $occasion->kilometerstandOpgemaakt(), $occasion->brandstof, $occasion->transmissie, $occasion->prijsOpgemaakt(),
  ])).'. '.$occasion->omschrijving, 155);
  $mailOnderwerp = rawurlencode('Occasion: '.$titel.($occasion->kenteken ? ' ('.$occasion->kentekenOpgemaakt().')' : ''));
  $kenmerken = array_filter([
      ['fa-calendar', $occasion->bouwjaar],
      ['fa-gauge-high', $occasion->kilometerstandOpgemaakt()],
      ['fa-gas-pump', $occasion->brandstof],
      ['fa-gears', $occasion->transmissie],
  ], fn ($kenmerk) => $kenmerk[1] !== null && $kenmerk[1] !== '');
@endphp
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $titel }} | Occasions | Autobedrijf Overbeek</title>
  <meta name="description" content="{{ $beschrijving }}">
  @if ($occasion->status === 'concept') <meta name="robots" content="noindex, nofollow"> @endif
  <link rel="canonical" href="{{ route('occasions.show', $occasion) }}">
  <meta property="og:type" content="product">
  <meta property="og:title" content="{{ $titel }}">
  <meta property="og:description" content="{{ $beschrijving }}">
  @if ($occasion->fotos->isNotEmpty()) <meta property="og:image" content="{{ url($occasion->fotos->first()->url()) }}"> @endif
  <link rel="icon" type="image/x-icon" href="/assets/favicon.png">
  <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="/fontawesome/css/fontawesome.min.css">
  <link rel="stylesheet" href="/fontawesome/css/solid.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap');
    body{font-family:'Inter Tight';margin:0;padding:0;box-sizing:border-box}
  </style>
  <script type="application/ld+json">
    {!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Car',
        'name' => $titel,
        'brand' => ['@type' => 'Brand', 'name' => $occasion->merk],
        'model' => $occasion->model,
        'vehicleModelDate' => $occasion->bouwjaar ? (string) $occasion->bouwjaar : null,
        'fuelType' => $occasion->brandstof,
        'color' => $occasion->kleur,
        'mileageFromOdometer' => $occasion->kilometerstand !== null ? ['@type' => 'QuantitativeValue', 'value' => $occasion->kilometerstand, 'unitCode' => 'KMT'] : null,
        'image' => $occasion->fotos->map(fn ($foto) => url($foto->url()))->all() ?: null,
        'offers' => $occasion->prijs ? [
            '@type' => 'Offer',
            'price' => $occasion->prijs,
            'priceCurrency' => 'EUR',
            'availability' => $occasion->status === 'te_koop' ? 'https://schema.org/InStock' : 'https://schema.org/SoldOut',
        ] : null,
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
  </script>
</head>
<body class="bg-[#0D1821]">
  @include('layouts.header')

  @if ($occasion->status === 'concept')
    <div class="fixed bottom-4 left-1/2 -translate-x-1/2 z-[600] rounded-full bg-amber-400 text-[#0D1821] text-sm font-semibold px-4 py-2 shadow-lg">
      Voorbeeld: deze occasion is nog niet gepubliceerd
    </div>
  @endif

  <div class="w-full pt-24 md:pt-36 pb-10 md:pb-16">
    <div class="max-w-[1400px] mx-auto px-4">
      <nav class="text-sm text-white/60 mb-4" aria-label="Kruimelpad">
        <a href="{{ url('/') }}" class="hover:text-white">Home</a>
        <span class="mx-1">/</span>
        <a href="{{ route('occasions.index') }}" class="hover:text-white">Occasions</a>
        <span class="mx-1">/</span>
        <span class="text-white/90">{{ $occasion->titel() }}</span>
      </nav>

      <div class="grid lg:grid-cols-5 gap-6 lg:gap-10">
        {{-- Fotogalerij --}}
        <div class="lg:col-span-3">
          @if ($occasion->fotos->isNotEmpty())
            <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-[#142533]">
              <button type="button" id="galerijOpenen" class="block w-full h-full cursor-zoom-in" aria-label="Foto vergroten">
                <img id="galerijFoto" src="{{ $occasion->fotos->first()->url() }}" alt="{{ $titel }}" class="w-full h-full object-cover">
              </button>
              @if ($occasion->status !== 'te_koop')
                <span class="absolute top-4 left-4 rounded-[3px] {{ $occasion->status === 'verkocht' ? 'bg-red-600 text-white' : 'bg-amber-400 text-[#0D1821]' }} text-sm font-bold uppercase tracking-wide px-3 py-1.5">{{ $occasion->statusLabel() }}</span>
              @endif
              @if ($occasion->fotos->count() > 1)
                <button type="button" data-stap="-1" class="absolute left-3 top-1/2 -translate-y-1/2 size-11 rounded-full bg-black/50 hover:bg-black/70 text-white" aria-label="Vorige foto"><i class="fa-solid fa-chevron-left"></i></button>
                <button type="button" data-stap="1" class="absolute right-3 top-1/2 -translate-y-1/2 size-11 rounded-full bg-black/50 hover:bg-black/70 text-white" aria-label="Volgende foto"><i class="fa-solid fa-chevron-right"></i></button>
                <span id="galerijTeller" class="absolute bottom-3 right-3 rounded bg-black/60 text-white text-xs font-semibold px-2 py-1">1 / {{ $occasion->fotos->count() }}</span>
              @endif
            </div>

            @if ($occasion->fotos->count() > 1)
              <div class="flex gap-2 mt-3 overflow-x-auto pb-1" id="galerijThumbs">
                @foreach ($occasion->fotos as $index => $foto)
                  <button type="button" data-index="{{ $index }}" class="shrink-0 w-24 md:w-28 aspect-[4/3] rounded-md overflow-hidden ring-2 {{ $index === 0 ? 'ring-blue-500' : 'ring-transparent opacity-70 hover:opacity-100' }}" aria-label="Foto {{ $index + 1 }}">
                    <img src="{{ $foto->thumbUrl() }}" alt="" loading="lazy" class="w-full h-full object-cover">
                  </button>
                @endforeach
              </div>
            @endif
          @else
            <div class="aspect-[4/3] rounded-xl bg-[#142533] flex flex-col items-center justify-center text-white/40 gap-3">
              <i class="fa-solid fa-camera fa-3x"></i>
              <p>Foto's volgen binnenkort</p>
            </div>
          @endif
        </div>

        {{-- Prijs en contact --}}
        <div class="lg:col-span-2">
          <div class="bg-[#142533] rounded-xl p-5 md:p-8 lg:sticky lg:top-6">
            <h1 class="text-3xl md:text-4xl text-white font-bold leading-tight">{{ $occasion->titel() }}</h1>
            @if ($occasion->uitvoering)
              <p class="text-white/80 font-medium text-lg mt-1">{{ $occasion->uitvoering }}</p>
            @endif

            @if ($kenmerken)
              <ul class="flex flex-wrap gap-2 mt-5">
                @foreach ($kenmerken as [$icoon, $waarde])
                  <li class="flex items-center gap-2 rounded-full bg-white/10 text-white text-sm font-medium px-3 py-1.5">
                    <i class="fa-solid {{ $icoon }} fa-sm text-white/60"></i> {{ $waarde }}
                  </li>
                @endforeach
              </ul>
            @endif

            <div class="h-px bg-white/10 my-6"></div>

            <p class="text-white/60 text-sm font-medium">Vraagprijs</p>
            <p class="text-4xl text-white font-bold mb-6">{{ $occasion->prijsOpgemaakt() }}</p>

            @if ($occasion->status === 'verkocht')
              <p class="rounded-md bg-white/5 text-white/80 px-4 py-3 mb-4">Deze auto is helaas verkocht. Bekijk ons <a href="{{ route('occasions.index') }}" class="underline text-white">actuele aanbod</a> of bel ons, dan zoeken we met u mee.</p>
            @elseif ($occasion->status === 'gereserveerd')
              <p class="rounded-md bg-amber-400/10 text-amber-200 px-4 py-3 mb-4">Deze auto is gereserveerd. Interesse? Bel ons, dan houden we u op de hoogte.</p>
            @endif

            <div class="flex flex-col gap-3">
              <a href="{{ $bedrijf->telefoonLink() }}" class="flex items-center justify-center gap-2 px-6 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition text-white font-semibold text-[15px] py-3">
                <i class="fa-solid fa-phone"></i> Bel {{ $bedrijf->telefoon() }}
              </a>
              <a href="mailto:{{ $bedrijf->email() }}?subject={{ $mailOnderwerp }}" class="flex items-center justify-center gap-2 px-6 rounded-[3px] bg-white/10 hover:bg-white/15 transition text-white font-semibold text-[15px] py-3">
                <i class="fa-solid fa-envelope"></i> Mail over deze auto
              </a>
            </div>

            <ul class="mt-6 space-y-2 text-sm text-white/80">
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-green-400"></i> Volledig gecontroleerd</li>
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-green-400"></i> Rijklaar afgeleverd</li>
              <li class="flex items-center gap-2"><i class="fa-solid fa-check text-green-400"></i> Inclusief garantie</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Details --}}
  <div class="w-full bg-white">
    <div class="max-w-[1400px] mx-auto px-4 py-12 md:py-20 grid lg:grid-cols-5 gap-10">
      <div class="lg:col-span-3 space-y-10">
        @if ($occasion->omschrijving)
          <section>
            <h2 class="text-2xl md:text-3xl text-[#0D1821] font-bold mb-4">Omschrijving</h2>
            <div class="text-[#0D1821]/85 leading-relaxed space-y-3">
              @foreach (preg_split('/\R{2,}/', trim($occasion->omschrijving)) as $alinea)
                <p>{!! nl2br(e($alinea)) !!}</p>
              @endforeach
            </div>
          </section>
        @endif

        @if ($occasion->optieLijst())
          <section>
            <h2 class="text-2xl md:text-3xl text-[#0D1821] font-bold mb-4">Opties en accessoires</h2>
            <ul class="grid sm:grid-cols-2 gap-x-6 gap-y-2">
              @foreach ($occasion->optieLijst() as $optie)
                <li class="flex items-start gap-2 text-[#0D1821]/85"><i class="fa-solid fa-check text-blue-500 mt-1"></i> {{ $optie }}</li>
              @endforeach
            </ul>
          </section>
        @endif
      </div>

      <section class="lg:col-span-2 {{ $occasion->omschrijving || $occasion->optieLijst() ? '' : 'lg:col-start-1' }}">
        <h2 class="text-2xl md:text-3xl text-[#0D1821] font-bold mb-4">Specificaties</h2>
        <dl class="rounded-xl ring-1 ring-[#eeeeee] bg-gray-50 divide-y divide-gray-200">
          @foreach ($occasion->specificaties() as $label => $waarde)
            <div class="flex justify-between gap-4 px-4 py-3">
              <dt class="text-[#0D1821]/70 font-medium">{{ $label }}</dt>
              <dd class="text-[#0D1821] font-semibold text-right">{{ $waarde }}</dd>
            </div>
          @endforeach
        </dl>
      </section>
    </div>

    @if ($meer->isNotEmpty())
      <div class="max-w-[1440px] mx-auto px-4 sm:px-[1.5rem] pb-16 md:pb-20">
        <div class="flex items-end justify-between gap-4 mb-6">
          <h2 class="text-2xl md:text-3xl text-[#0D1821] font-bold">Meer occasions</h2>
          <a href="{{ route('occasions.index') }}" class="text-blue-600 font-semibold hover:underline whitespace-nowrap">Bekijk alles &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          @foreach ($meer as $andere)
            @include('occasions.kaart', ['occasion' => $andere])
          @endforeach
        </div>
      </div>
    @endif
  </div>

  @include('layouts.footer')

  @if ($occasion->fotos->count() > 0)
    {{-- Lightbox --}}
    <div id="lightbox" class="fixed inset-0 z-[10000] bg-black/95 hidden items-center justify-center" role="dialog" aria-modal="true" aria-label="Foto's">
      <img id="lightboxFoto" src="" alt="" class="max-w-full max-h-full object-contain select-none">
      <button type="button" id="lightboxSluiten" class="absolute top-4 right-4 size-12 rounded-full bg-white/10 hover:bg-white/20 text-white" aria-label="Sluiten"><i class="fa-solid fa-xmark fa-lg"></i></button>
      <button type="button" data-stap="-1" class="absolute left-2 md:left-6 top-1/2 -translate-y-1/2 size-12 rounded-full bg-white/10 hover:bg-white/20 text-white" aria-label="Vorige foto"><i class="fa-solid fa-chevron-left"></i></button>
      <button type="button" data-stap="1" class="absolute right-2 md:right-6 top-1/2 -translate-y-1/2 size-12 rounded-full bg-white/10 hover:bg-white/20 text-white" aria-label="Volgende foto"><i class="fa-solid fa-chevron-right"></i></button>
    </div>

    <script>
      (() => {
        const fotos = @json($occasion->fotos->map->url()->values());
        const hoofd = document.getElementById('galerijFoto');
        const teller = document.getElementById('galerijTeller');
        const thumbs = document.querySelectorAll('#galerijThumbs [data-index]');
        const lightbox = document.getElementById('lightbox');
        const lightboxFoto = document.getElementById('lightboxFoto');
        let huidige = 0;

        const toon = (index) => {
          huidige = (index + fotos.length) % fotos.length;
          hoofd.src = fotos[huidige];
          lightboxFoto.src = fotos[huidige];
          if (teller) teller.textContent = `${huidige + 1} / ${fotos.length}`;
          thumbs.forEach((thumb, i) => {
            thumb.classList.toggle('ring-blue-500', i === huidige);
            thumb.classList.toggle('ring-transparent', i !== huidige);
            thumb.classList.toggle('opacity-70', i !== huidige);
            if (i === huidige) thumb.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: 'smooth' });
          });
          // Volgende foto alvast laden
          new Image().src = fotos[(huidige + 1) % fotos.length];
        };

        const openLightbox = () => {
          lightboxFoto.src = fotos[huidige];
          lightbox.classList.replace('hidden', 'flex');
          document.body.style.overflow = 'hidden';
          document.getElementById('lightboxSluiten').focus();
        };
        const sluitLightbox = () => {
          lightbox.classList.replace('flex', 'hidden');
          document.body.style.overflow = '';
          document.getElementById('galerijOpenen').focus();
        };

        document.querySelectorAll('[data-stap]').forEach((knop) => knop.addEventListener('click', (e) => {
          e.stopPropagation();
          toon(huidige + Number(knop.dataset.stap));
        }));
        thumbs.forEach((thumb) => thumb.addEventListener('click', () => toon(Number(thumb.dataset.index))));
        document.getElementById('galerijOpenen').addEventListener('click', openLightbox);
        document.getElementById('lightboxSluiten').addEventListener('click', sluitLightbox);
        lightbox.addEventListener('click', (e) => { if (e.target === lightbox) sluitLightbox(); });

        document.addEventListener('keydown', (e) => {
          if (lightbox.classList.contains('hidden')) return;
          if (e.key === 'Escape') sluitLightbox();
          if (e.key === 'ArrowLeft') toon(huidige - 1);
          if (e.key === 'ArrowRight') toon(huidige + 1);
        });

        // Vegen op telefoon
        [hoofd.parentElement, lightbox].forEach((vlak) => {
          let startX = null;
          vlak.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
          vlak.addEventListener('touchend', (e) => {
            if (startX === null) return;
            const verschil = e.changedTouches[0].clientX - startX;
            if (Math.abs(verschil) > 50) toon(huidige + (verschil < 0 ? 1 : -1));
            startX = null;
          });
        });
      })();
    </script>
  @endif
</body>
</html>
