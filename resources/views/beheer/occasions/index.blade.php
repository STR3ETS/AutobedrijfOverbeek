@extends('beheer.layout')

@section('titel', 'Occasions')

@php
  $statusKleuren = [
    'concept'      => 'bg-slate-100 text-slate-700 ring-slate-300',
    'te_koop'      => 'bg-green-50 text-green-800 ring-green-300',
    'gereserveerd' => 'bg-amber-50 text-amber-800 ring-amber-300',
    'verkocht'     => 'bg-blue-50 text-blue-800 ring-blue-300',
  ];
@endphp

@section('inhoud')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
    <div>
      <h1 class="text-3xl font-bold">Occasions</h1>
      <p class="text-slate-500">Status wijzigen kan direct in de lijst. Alleen "Te koop" en "Gereserveerd" staan op de website.</p>
    </div>
    <a href="{{ route('beheer.occasions.create') }}" class="inline-flex items-center justify-center gap-2 rounded-md bg-blue-500 hover:bg-blue-600 transition text-white font-semibold px-5 py-2.5 shrink-0">
      <i class="fa-solid fa-plus"></i> Occasion plaatsen
    </a>
  </div>

  {{-- Filters --}}
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
    <nav class="flex gap-1 overflow-x-auto [scrollbar-width:none] -mx-4 px-4 md:mx-0 md:px-0" aria-label="Filter op status">
      @php $tabs = ['' => 'Alle'] + \App\Models\Occasion::STATUSSEN; @endphp
      @foreach ($tabs as $sleutel => $label)
        @php
          $aantal = $sleutel === '' ? $aantallen->sum() : ($aantallen[$sleutel] ?? 0);
          $actief = (string) $status === (string) $sleutel || ($sleutel === '' && ! array_key_exists($status, \App\Models\Occasion::STATUSSEN));
        @endphp
        <a href="{{ route('beheer.occasions.index', array_filter(['status' => $sleutel, 'zoek' => $zoek])) }}"
           class="whitespace-nowrap rounded-md px-3 py-2 text-sm font-semibold transition {{ $actief ? 'bg-[#0D1821] text-white' : 'text-slate-600 hover:bg-white' }}"
           @if ($actief) aria-current="page" @endif>
          {{ $label }} <span class="ml-1 {{ $actief ? 'text-white/60' : 'text-slate-400' }}">{{ $aantal }}</span>
        </a>
      @endforeach
    </nav>

    <form method="GET" class="relative md:w-72">
      @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
      <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
      <input type="search" name="zoek" value="{{ $zoek }}" placeholder="Zoek op kenteken, merk of model"
             class="w-full rounded-md border border-slate-300 bg-white pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </form>
  </div>

  @if ($occasions->isEmpty())
    <div class="bg-white rounded-xl ring-1 ring-slate-200 px-6 py-16 text-center">
      <i class="fa-solid fa-car-side text-4xl text-slate-300 mb-4"></i>
      @if ($zoek || $status)
        <h2 class="text-lg font-semibold">Niets gevonden</h2>
        <p class="text-slate-500 mb-6">Er zijn geen occasions die aan je zoekopdracht voldoen.</p>
        <a href="{{ route('beheer.occasions.index') }}" class="text-blue-600 font-semibold hover:underline">Filters wissen</a>
      @else
        <h2 class="text-lg font-semibold">Nog geen occasions</h2>
        <p class="text-slate-500 mb-6">Voer een kenteken in en de meeste gegevens worden automatisch ingevuld.</p>
        <a href="{{ route('beheer.occasions.create') }}" class="inline-flex items-center gap-2 rounded-md bg-blue-500 hover:bg-blue-600 transition text-white font-semibold px-5 py-2.5">
          <i class="fa-solid fa-plus"></i> Eerste occasion plaatsen
        </a>
      @endif
    </div>
  @else
    <ul class="bg-white rounded-xl ring-1 ring-slate-200 divide-y divide-slate-200 overflow-hidden">
      @foreach ($occasions as $occasion)
        <li class="p-3 sm:p-4 flex flex-wrap md:flex-nowrap items-center gap-3 sm:gap-4 hover:bg-slate-50/60">
          <a href="{{ route('beheer.occasions.edit', $occasion) }}" class="shrink-0">
            @if ($occasion->hoofdfoto)
              <img src="{{ $occasion->hoofdfoto->thumbUrl() }}" alt="" class="w-24 h-18 sm:w-28 sm:h-20 object-cover rounded-md bg-slate-100">
            @else
              <div class="w-24 h-18 sm:w-28 sm:h-20 rounded-md bg-slate-100 flex flex-col items-center justify-center text-slate-400 text-xs gap-1">
                <i class="fa-solid fa-camera"></i> Geen foto
              </div>
            @endif
          </a>

          <div class="min-w-0 flex-1">
            <a href="{{ route('beheer.occasions.edit', $occasion) }}" class="font-semibold text-base sm:text-lg hover:underline block truncate">{{ $occasion->titel() }}</a>
            <p class="text-sm text-slate-500 truncate">{{ $occasion->uitvoering ?: '—' }}</p>
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1 text-sm text-slate-600">
              @if ($occasion->kenteken)
                <span class="kenteken-plaat rounded-[3px] px-1.5 py-px text-xs font-bold text-black ring-1 ring-black/20">{{ $occasion->kentekenOpgemaakt() }}</span>
              @endif
              @if ($occasion->bouwjaar) <span>{{ $occasion->bouwjaar }}</span> @endif
              @if ($occasion->kilometerstandOpgemaakt()) <span>{{ $occasion->kilometerstandOpgemaakt() }}</span> @endif
              @if ($occasion->fotos_count === 0)
                <span class="text-amber-700"><i class="fa-solid fa-triangle-exclamation fa-xs"></i> Geen foto's</span>
              @endif
            </div>
          </div>

          <div class="w-full md:w-auto flex items-center justify-between md:justify-end gap-3 sm:gap-4">
            <p class="font-bold text-lg md:w-28 md:text-right whitespace-nowrap">{{ $occasion->prijs ? $occasion->prijsOpgemaakt() : '—' }}</p>

            <form method="POST" action="{{ route('beheer.occasions.status', $occasion) }}">
              @csrf @method('PATCH')
              <label class="sr-only" for="status-{{ $occasion->id }}">Status van {{ $occasion->titel() }}</label>
              <select id="status-{{ $occasion->id }}" name="status" onchange="this.form.submit()"
                      class="rounded-full ring-1 border-0 pl-3 pr-8 py-1.5 text-sm font-semibold cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $statusKleuren[$occasion->status] ?? '' }}">
                @foreach (\App\Models\Occasion::STATUSSEN as $waarde => $label)
                  <option value="{{ $waarde }}" @selected($occasion->status === $waarde)>{{ $label }}</option>
                @endforeach
              </select>
              <noscript><button class="text-sm text-blue-600 ml-1">Opslaan</button></noscript>
            </form>

            <div class="flex items-center gap-1">
              <a href="{{ route('occasions.show', $occasion) }}" target="_blank" class="p-2 rounded-md text-slate-500 hover:text-[#0D1821] hover:bg-slate-100" title="Bekijk op website" aria-label="Bekijk {{ $occasion->titel() }} op de website">
                <i class="fa-solid fa-eye"></i>
              </a>
              <a href="{{ route('beheer.occasions.edit', $occasion) }}" class="p-2 rounded-md text-slate-500 hover:text-[#0D1821] hover:bg-slate-100" title="Bewerken" aria-label="Bewerk {{ $occasion->titel() }}">
                <i class="fa-solid fa-pen"></i>
              </a>
            </div>
          </div>
        </li>
      @endforeach
    </ul>

    <div class="mt-6">{{ $occasions->links() }}</div>
  @endif
@endsection
