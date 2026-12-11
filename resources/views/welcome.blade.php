<!DOCTYPE html>
<html lang="nl">
<head>
  @include('layouts.head', [
      'titel' => 'Autobedrijf Overbeek Hummelo | APK, onderhoud & tankstation',
      'beschrijving' => 'Familiebedrijf aan de Dorpsstraat in Hummelo voor APK, onderhoud en reparatie, occasions, tankstation, taxi en verhuur. BOVAG- en RDW-erkend.',
      'afbeelding' => \App\Support\Seo::url('/assets/foto/hero/home.jpg'),
    ])
</head>
<body class="bg-[#0D1821]">

  @include('layouts.header')

  <x-hero foto="home" video="/assets/video/drone-hummelo.mp4" alt="Monteur van Autobedrijf Overbeek lijnt een auto uit in de werkplaats in Hummelo"
    titel="Hét vertrouwde autobedrijf in Hummelo sinds 1957"
    intro="Al drie generaties staan betrouwbaarheid, service en persoonlijk contact bij ons centraal. Van APK en onderhoud tot occasions, tanken en verhuur: wij houden u mobiel.">
    <x-hero-knop :href="$bedrijf->afspraakUrl()" extern>Afspraak inplannen</x-hero-knop>
    <x-hero-knop :href="$bedrijf->telefoonLink()" variant="tweede" icoon="fa-phone">Bel {{ $bedrijf->telefoon() }}</x-hero-knop>
  </x-hero>

  <!-- DIENSTEN GRID: 8 diensten + "Meer hulp nodig?" rechtsonder, 3x3 -->
  <section class="w-full h-auto" aria-labelledby="kop-diensten">
    <div class="max-w-[1400px] mx-auto h-full pt-10 sm:pt-[5rem] px-4">
      <h2 id="kop-diensten" class="text-2xl sm:text-3xl md:text-4xl text-white font-bold mb-6 sm:mb-8">Onze diensten</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
        @foreach (\App\Http\Controllers\DienstenController::overzicht() as $slug => $dienst)
          <a href="{{ route('diensten.show', $slug) }}" class="group flex items-center gap-4 bg-[#142533] rounded-xl p-4 sm:p-5 border border-transparent hover:border-blue-500 transition duration-300 min-h-[92px]">
            <span class="shrink-0 w-11 h-11 rounded-full bg-white/10 flex items-center justify-center text-white group-hover:bg-blue-500 transition"><i class="fa-solid {{ $dienst['icon'] }}" aria-hidden="true"></i></span>
            <span class="w-px self-stretch bg-white/10"></span>
            <span class="min-w-0 flex-1">
              <span class="block text-white font-semibold text-base sm:text-lg">{{ $dienst['menu'] }}</span>
              <span class="block text-white/80 text-xs sm:text-sm">{{ $dienst['kort'] }}</span>
            </span>
            <i class="fa-solid fa-arrow-right text-white/40 group-hover:text-white group-hover:translate-x-0.5 transition" aria-hidden="true"></i>
          </a>
        @endforeach

        <a href="{{ $bedrijf->afspraakUrl() }}" target="_blank" rel="noopener" class="bg-blue-500 rounded-xl p-4 sm:p-5 border border-blue-500 hover:bg-blue-600 hover:border-blue-600 transition duration-300 text-white flex flex-col justify-center min-h-[92px]">
          <span class="block font-semibold text-base sm:text-lg">Meer hulp nodig?</span>
          <span class="block opacity-90 text-sm">Plan binnen 1 minuut uw afspraak in via onze online planner, of bel {{ $bedrijf->telefoon() }}.</span>
        </a>
      </div>
    </div>
  </section>

  <!-- FAMILIE BLOK -->
  <div class="w-full h-auto">
    <div class="max-w-[1400px] mx-auto py-12 sm:py-[5rem] flex flex-col md:flex-row gap-6 md:gap-16 items-stretch px-4" id="familie">
      <div class="md:w-1/2 w-full flex gap-4">
        <div class="flex-1 aspect-[3/4] md:aspect-auto skelet relative overflow-hidden rounded-xl">
          <img src="/assets/foto/werkplaats-stan-motorkap.jpg" alt="Stan Overbeek aan het werk onder de motorkap in de werkplaats van Autobedrijf Overbeek" width="900" height="1200" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover object-[55%_35%]">
        </div>
        <div class="flex-1 flex flex-col gap-4">
          <div class="w-full aspect-[16/10] md:h-1/2 skelet relative overflow-hidden rounded-xl">
            <img src="/assets/foto/werkplaats-overzicht.jpg" alt="De werkplaats van Autobedrijf Overbeek in Hummelo met diagnoseapparatuur bij een auto" width="1200" height="750" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
          </div>
          <div class="w-full aspect-[16/10] md:h-1/2 skelet relative overflow-hidden rounded-xl">
            <img src="/assets/foto/werkplaats-diagnose-laptop.jpg" alt="Diagnose met laptop en oscilloscoop in de werkplaats" width="1200" height="750" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
          </div>
        </div>
      </div>

      <div class="md:w-1/2 w-full flex flex-col justify-center">
        <h2 class="text-2xl sm:text-3xl md:text-4xl text-white font-bold">Autobedrijf Overbeek</h2>
        <h3 class="text-base sm:text-lg md:text-xl text-[#2b7fff] font-semibold mb-4 sm:mb-6">Sinds 1957 een vertrouwd adres in Hummelo</h3>
        <p class="text-sm sm:text-base text-white/90 mb-3">Autobedrijf Overbeek is een echt familiebedrijf, al drie generaties actief in Hummelo. Wij staan voor persoonlijke service, eerlijke prijzen en jarenlange vakkennis.</p>
        <p class="text-sm sm:text-base text-white/90 mb-3">Of het nu gaat om onderhoud, APK of een betrouwbare occasion. Wij helpen u graag verder.</p>
        <p class="text-sm sm:text-base text-white font-semibold border-l-2 border-[#2b7fff] pl-4 mb-3 italic">"We behandelen elke klant alsof het familie is."</p>
        <p class="text-sm sm:text-base text-white/90 mb-6 md:mb-10">{{ $bedrijf->straat() }}, {{ $bedrijf->plaats() }}</p>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-6">
          <a href="{{ $bedrijf->afspraakUrl() }}" target="_blank" class="w-full sm:w-auto px-6 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition text-white font-semibold text-[15px] py-3 text-center">Plan een afspraak in</a>
          <a href="{{ route('overons') }}" class="w-full sm:w-auto text-center px-6 rounded-[3px] bg-[#0D1821] hover:bg-[#0D182195] transition text-white font-semibold text-[15px] py-3">Over Autobedrijf Overbeek</a>
        </div>
      </div>
    </div>
  </div>

  <!-- WERKPLAATS COLLAGE -->
  <div class="w-full h-auto">
    <div class="max-w-[1400px] mx-auto pb-12 sm:pb-[5rem] px-4">
      <div class="w-full flex flex-col sm:flex-row gap-4 sm:gap-8 justify-between items-start sm:items-end mb-6 sm:mb-8">
        <h2 class="text-2xl sm:text-3xl md:text-4xl text-white font-bold leading-tight">Een kijkje in <br class="hidden sm:block">onze werkplaats</h2>
        <p class="text-sm sm:text-base text-white/90 font-medium sm:text-end sm:max-w-[40%]">Van uitlijnen en aircoservice tot remmen en olie verversen: ons team staat dagelijks voor u klaar aan de {{ $bedrijf->straat() }}.</p>
      </div>
      <x-bento :fotos="[
          ['/assets/foto/banden-uitlijnen.jpg', 'Een auto wordt uitgelijnd op de uitlijnbrug in de werkplaats', 'groot'],
          ['/assets/foto/aircoservice-hoog.jpg', 'Monteur bedient het aircoapparaat naast een auto', 'hoog'],
          ['/assets/foto/remmen-controle.jpg', 'Controle van remschijf en remklauw', 'klein'],
          ['/assets/foto/olie-verversen.jpg', 'Monteur ververst de motorolie', 'klein'],
          ['/assets/foto/onderstel-breed.jpg', 'Inspectie van de onderzijde van een auto op de brug', 'breed'],
          ['/assets/foto/apk-profieldiepte.jpg', 'Meting van de profieldiepte van een autoband', 'klein'],
          ['/assets/foto/verlichting-achterlicht.jpg', 'Monteur werkt aan het achterlicht van een auto', 'klein'],
      ]" />
    </div>
  </div>

  <!-- OCCASIONS -->
  <div class="w-full h-auto bg-white">
    <div class="max-w-[1440px] mx-auto py-12 sm:py-[5rem] px-4 sm:px-[1.5rem] flex flex-col items-center" id="occasions">
      <div class="w-full flex flex-col sm:flex-row gap-6 sm:gap-8 justify-between items-start sm:items-end mb-6 sm:mb-8">
        <div class="w-full sm:w-1/2">
          <h2 class="text-2xl sm:text-3xl md:text-4xl text-[#0D1821] font-bold leading-tight">Altijd een betrouwbare <br class="hidden sm:block">occasion op voorraad</h2>
        </div>
        <div class="w-full sm:w-1/2 sm:flex sm:justify-end">
          <p class="text-sm sm:text-base text-[#0D1821] font-medium opacity-90 sm:text-end sm:max-w-[80%]">
            Op zoek naar een andere auto? Wij hebben een wisselend aanbod van jonge occasions, volledig gecontroleerd, rijklaar en met garantie. Inruil is mogelijk, en staat uw auto er niet tussen, dan zoeken wij voor u.
          </p>
        </div>
      </div>

      @if ($occasions->isNotEmpty())
        <div class="w-full grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-8">
          @foreach ($occasions as $occasion)
            @include('occasions.kaart')
          @endforeach
        </div>
      @else
        <div class="w-full mb-8">
          @include('occasions.voordelen')
        </div>
      @endif

      <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="{{ $bedrijf->occasionsUrl() }}" target="_blank" rel="noopener" class="text-center px-6 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition duration-300 text-white font-semibold text-[15px] py-3">Bekijk het actuele aanbod</a>
        <a href="{{ route('occasions.index') }}" class="text-center px-6 rounded-[3px] bg-[#0D1821] hover:bg-[#0D1821]/90 transition duration-300 text-white font-semibold text-[15px] py-3">Inruil en zoekopdracht</a>
      </div>
    </div>
  </div>

  @include('layouts.footer')
</body>
</html>
