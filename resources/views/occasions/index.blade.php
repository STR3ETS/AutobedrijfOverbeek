<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Occasions | Autobedrijf Overbeek</title>
  <meta name="description" content="Bekijk het actuele occasion-aanbod van Autobedrijf Overbeek in Hummelo. Gecontroleerd, rijklaar en inclusief garantie.">
  <link rel="icon" type="image/x-icon" href="/assets/favicon.png">
  <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="/fontawesome/css/fontawesome.min.css">
  <link rel="stylesheet" href="/fontawesome/css/solid.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap');
    body{font-family:'Inter Tight';margin:0;padding:0;box-sizing:border-box}
  </style>
</head>
<body class="bg-[#0D1821]">
  @include('layouts.header')

  {{-- Hero --}}
  <div class="w-full h-auto p-2 sm:p-3">
    <div class="w-full h-[360px] md:h-[420px] relative overflow-hidden rounded-xl">
      <video class="w-full h-full inset-0 object-cover absolute z-[1]" src="/assets/hero-bg-home.mp4" autoplay muted loop playsinline></video>
      <div class="w-full h-full absolute z-[2] bg-[#0D1821]/60">
        <div class="max-w-[1400px] mx-auto h-full flex flex-col justify-end md:justify-center px-4 pb-10 md:pb-0 md:pt-16">
          <h1 class="text-3xl md:text-5xl text-white font-bold mb-4 max-w-[34rem]">Occasions</h1>
          <p class="text-sm md:text-base text-white/80 font-medium max-w-[34rem]">
            Een continu wisselend aanbod van jonge occasions. Volledig gecontroleerd, rijklaar en inclusief garantie.
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="w-full h-auto bg-white">
    <div class="max-w-[1440px] mx-auto py-10 sm:py-16 px-4 sm:px-[1.5rem]">
      <form method="GET" class="flex flex-col sm:flex-row sm:items-end gap-3 mb-8">
        <div class="sm:w-56">
          <label for="merk" class="block text-sm font-semibold text-[#0D1821] mb-1">Merk</label>
          <select id="merk" name="merk" onchange="this.form.submit()" class="w-full rounded-[3px] border border-gray-300 bg-white px-3 py-2.5 text-[#0D1821]">
            <option value="">Alle merken</option>
            @foreach ($merken as $merk)
              <option @selected(request('merk') === $merk)>{{ $merk }}</option>
            @endforeach
          </select>
        </div>
        <div class="sm:w-56">
          <label for="brandstof" class="block text-sm font-semibold text-[#0D1821] mb-1">Brandstof</label>
          <select id="brandstof" name="brandstof" onchange="this.form.submit()" class="w-full rounded-[3px] border border-gray-300 bg-white px-3 py-2.5 text-[#0D1821]">
            <option value="">Alle brandstoffen</option>
            @foreach ($brandstoffen as $brandstof)
              <option @selected(request('brandstof') === $brandstof)>{{ $brandstof }}</option>
            @endforeach
          </select>
        </div>
        <div class="sm:w-64 sm:ml-auto">
          <label for="sorteer" class="block text-sm font-semibold text-[#0D1821] mb-1">Sorteren</label>
          <select id="sorteer" name="sorteer" onchange="this.form.submit()" class="w-full rounded-[3px] border border-gray-300 bg-white px-3 py-2.5 text-[#0D1821]">
            @foreach ($sorteringen as $waarde => $label)
              <option value="{{ $waarde }}" @selected($sortering === $waarde)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <noscript><button class="rounded-[3px] bg-[#0D1821] text-white font-semibold px-5 py-2.5">Filter</button></noscript>
      </form>

      <p class="text-[#0D1821]/70 font-medium mb-4">
        {{ $occasions->count() === 1 ? '1 occasion' : $occasions->count().' occasions' }}
        @if (request('merk') || request('brandstof'))
          &middot; <a href="{{ route('occasions.index') }}" class="text-blue-600 hover:underline">filters wissen</a>
        @endif
      </p>

      @if ($occasions->isEmpty())
        <div class="rounded-xl bg-gray-100 ring-1 ring-[#eeeeee] px-6 py-16 text-center">
          <h2 class="text-2xl text-[#0D1821] font-bold mb-2">Geen occasions gevonden</h2>
          <p class="text-[#0D1821]/80 mb-6">Ons aanbod wisselt snel. Zoekt u iets specifieks? Bel ons gerust, dan denken we met u mee.</p>
          <a href="{{ $bedrijf->telefoonLink() }}" class="inline-block px-6 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition text-white font-semibold text-[15px] py-3">Bel {{ $bedrijf->telefoon() }}</a>
        </div>
      @else
        <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          @foreach ($occasions as $occasion)
            @include('occasions.kaart')
          @endforeach
        </div>
      @endif
    </div>
  </div>

  @include('layouts.footer')
</body>
</html>
