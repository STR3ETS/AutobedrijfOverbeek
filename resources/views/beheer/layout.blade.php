<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('titel', 'Beheer') | Autobedrijf Overbeek</title>
  <link rel="icon" type="image/x-icon" href="/assets/favicon.png">
  <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="/fontawesome/css/fontawesome.min.css">
  <link rel="stylesheet" href="/fontawesome/css/solid.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap');
    body{font-family:'Inter Tight',ui-sans-serif,system-ui,sans-serif}
    .kenteken-plaat{background:#f7c600;font-family:'Kenteken','Arial Narrow',Arial,sans-serif;letter-spacing:.08em}
  </style>
  @stack('head')
</head>
<body class="bg-slate-100 text-[#0D1821] antialiased">
  <div class="min-h-dvh lg:flex">
    {{-- Zijbalk --}}
    <aside class="bg-[#0D1821] text-white lg:w-64 lg:shrink-0 lg:min-h-dvh lg:sticky lg:top-0 lg:h-dvh flex flex-col">
      <div class="flex items-center justify-between px-4 py-3 lg:px-6 lg:py-6">
        <a href="{{ route('beheer.occasions.index') }}" class="flex items-center gap-3">
          <img src="/assets/logo-overbeek.png" alt="Autobedrijf Overbeek" class="h-8 lg:h-10">
        </a>
        <button type="button" id="menuKnop" class="lg:hidden p-2 -mr-2 rounded-md hover:bg-white/10" aria-label="Menu" aria-expanded="false" aria-controls="beheerMenu">
          <i class="fa-solid fa-bars fa-lg"></i>
        </button>
      </div>

      <nav id="beheerMenu" class="hidden lg:flex flex-col flex-1 px-3 pb-4 lg:pb-6 gap-1 text-[15px]">
        <a href="{{ route('beheer.occasions.create') }}" class="mb-3 flex items-center justify-center gap-2 rounded-md bg-blue-500 hover:bg-blue-600 transition px-4 py-2.5 font-semibold">
          <i class="fa-solid fa-plus"></i> Occasion plaatsen
        </a>
        @php
          $menu = [
            ['route' => 'beheer.occasions.index', 'actief' => 'beheer.occasions.*', 'icoon' => 'fa-car', 'label' => 'Occasions'],
            ['route' => 'beheer.bedrijfsgegevens.edit', 'actief' => 'beheer.bedrijfsgegevens.*', 'icoon' => 'fa-clock', 'label' => 'Contact & openingstijden'],
            ['route' => 'beheer.gebruikers.index', 'actief' => 'beheer.gebruikers.*', 'icoon' => 'fa-users', 'label' => 'Gebruikers'],
          ];
        @endphp
        @foreach ($menu as $item)
          <a href="{{ route($item['route']) }}"
             class="flex items-center gap-3 rounded-md px-3 py-2.5 font-medium transition {{ request()->routeIs($item['actief']) && ! request()->routeIs('beheer.occasions.create') ? 'bg-white/10 text-white' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
            <i class="fa-solid {{ $item['icoon'] }} w-5 text-center"></i> {{ $item['label'] }}
          </a>
        @endforeach
        <a href="{{ url('/occasions') }}" target="_blank" class="flex items-center gap-3 rounded-md px-3 py-2.5 font-medium text-white/70 hover:text-white hover:bg-white/5 transition">
          <i class="fa-solid fa-arrow-up-right-from-square w-5 text-center"></i> Bekijk website
        </a>

        <div class="mt-4 lg:mt-auto border-t border-white/10 pt-4 px-3">
          <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
          <p class="text-xs text-white/50 truncate mb-3">{{ auth()->user()->email }}</p>
          <form method="POST" action="{{ route('beheer.uitloggen') }}">
            @csrf
            <button class="text-sm text-white/70 hover:text-white flex items-center gap-2">
              <i class="fa-solid fa-right-from-bracket"></i> Uitloggen
            </button>
          </form>
        </div>
      </nav>
    </aside>

    <main class="flex-1 min-w-0">
      <div class="max-w-6xl mx-auto px-4 py-6 lg:px-8 lg:py-10">
        @if (session('melding'))
          <div class="mb-6 flex items-start gap-3 rounded-lg bg-green-50 ring-1 ring-green-200 text-green-900 px-4 py-3" role="status">
            <i class="fa-solid fa-circle-check mt-0.5 text-green-600"></i>
            <p class="font-medium">{{ session('melding') }}</p>
          </div>
        @endif
        @if (session('fout'))
          <div class="mb-6 flex items-start gap-3 rounded-lg bg-red-50 ring-1 ring-red-200 text-red-900 px-4 py-3" role="alert">
            <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600"></i>
            <p class="font-medium">{{ session('fout') }}</p>
          </div>
        @endif

        @yield('inhoud')
      </div>
    </main>
  </div>

  <script>
    document.getElementById('menuKnop')?.addEventListener('click', (e) => {
      const menu = document.getElementById('beheerMenu');
      const open = menu.classList.toggle('hidden') === false;
      menu.classList.toggle('flex', open);
      e.currentTarget.setAttribute('aria-expanded', String(open));
    });

    // Bevestiging voor verwijderknoppen: <form data-bevestig="Weet je het zeker?">
    document.addEventListener('submit', (e) => {
      const vraag = e.target.dataset?.bevestig;
      if (vraag && ! confirm(vraag)) e.preventDefault();
    });
  </script>
  @stack('scripts')
</body>
</html>
