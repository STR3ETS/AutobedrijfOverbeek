@extends('beheer.layout')

@section('titel', 'Contact & openingstijden')

@php
  $invoer = 'w-full rounded-md border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500';
@endphp

@section('inhoud')
  <h1 class="text-3xl font-bold">Contact &amp; openingstijden</h1>
  <p class="text-slate-500 mb-6">Wat je hier opslaat staat direct op de hele website: in de footer, op de tankstationpagina en achter alle bel-, mail- en afspraakknoppen.</p>

  @if ($errors->any())
    <div class="mb-6 flex items-start gap-3 rounded-lg bg-red-50 ring-1 ring-red-200 text-red-900 px-4 py-3" role="alert">
      <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600"></i>
      <p class="font-medium">Nog niet opgeslagen. Controleer de rood gemarkeerde velden.</p>
    </div>
  @endif

  <form method="POST" action="{{ route('beheer.bedrijfsgegevens.update') }}" class="space-y-6">
    @csrf @method('PUT')

    <section class="bg-white rounded-xl ring-1 ring-slate-200 p-4 sm:p-6">
      <h2 class="text-lg font-bold mb-4">Contactgegevens</h2>
      <div class="grid sm:grid-cols-2 gap-4">
        @foreach ([
          ['telefoon', 'Telefoonnummer', 'tel', true, 'Zoals het op de website moet staan, bijv. 0314 381 674.'],
          ['email', 'E-mailadres', 'email', true, null],
          ['straat', 'Straat en huisnummer', 'text', true, null],
          ['postcode', 'Postcode', 'text', true, null],
          ['plaats', 'Plaats', 'text', true, null],
          ['kvk', 'KVK-nummer', 'text', false, 'Leeg laten om niet te tonen.'],
          ['facebook', 'Facebook-pagina', 'url', false, 'Leeg laten om het Facebook-icoon in de footer te verbergen.'],
          ['afspraak_url', 'Link voor afspraak maken', 'url', true, 'De online planner achter alle knoppen "Afspraak maken".'],
        ] as [$veld, $label, $type, $verplicht, $hulp])
          <div>
            <label for="{{ $veld }}" class="block text-sm font-semibold mb-1">{{ $label }}</label>
            <input id="{{ $veld }}" name="{{ $veld }}" type="{{ $type }}" value="{{ old($veld, $gegevens[$veld]) }}" @required($verplicht)
                   @if ($hulp) aria-describedby="{{ $veld }}-hulp" @endif
                   class="{{ $invoer }} @error($veld) border-red-500 @enderror">
            @if ($hulp) <p id="{{ $veld }}-hulp" class="mt-1 text-xs text-slate-500">{{ $hulp }}</p> @endif
            @error($veld) <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>
        @endforeach
      </div>
    </section>

    @foreach (\App\Support\Bedrijfsgegevens::OPENINGSTIJDEN as $groep => $blok)
      <section class="bg-white rounded-xl ring-1 ring-slate-200 p-4 sm:p-6">
        <h2 class="text-lg font-bold">Openingstijden {{ mb_strtolower($blok) }}</h2>
        <p class="text-sm text-slate-500 mb-2">Staan alle dagen op gesloten, dan wordt dit blok niet op de website getoond.</p>

        <div class="divide-y divide-slate-100">
          @foreach (\App\Support\Bedrijfsgegevens::DAGEN as $dag => $naam)
            @php
              $pad = "openingstijden.$groep.dagen.$dag";
              $veld = "openingstijden[$groep][dagen][$dag]";
              $waarde = $gegevens['openingstijden'][$groep]['dagen'][$dag];
              $status = old("$pad.status", $waarde['status']);
            @endphp
            <div class="py-3 flex flex-wrap items-center gap-x-4 gap-y-2" data-dag>
              <span class="w-24 font-semibold">{{ $naam }}</span>
              <select name="{{ $veld }}[status]" aria-label="{{ $naam }}" data-status
                      class="rounded-md border border-slate-300 bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach (\App\Support\Bedrijfsgegevens::STATUSSEN as $optie => $label)
                  <option value="{{ $optie }}" @selected($status === $optie)>{{ $label }}</option>
                @endforeach
              </select>
              <span class="flex items-center gap-2" data-tijden @if ($status !== 'open') hidden @endif>
                <input type="time" name="{{ $veld }}[van]" value="{{ old("$pad.van", $waarde['van']) }}" aria-label="{{ $naam }} open vanaf"
                       class="rounded-md border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has("$pad.van") ? 'border-red-500' : 'border-slate-300' }}">
                <span class="text-slate-400">tot</span>
                <input type="time" name="{{ $veld }}[tot]" value="{{ old("$pad.tot", $waarde['tot']) }}" aria-label="{{ $naam }} open tot"
                       class="rounded-md border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has("$pad.tot") ? 'border-red-500' : 'border-slate-300' }}">
              </span>
              @foreach (['status', 'van', 'tot'] as $deel)
                @error("$pad.$deel") <p class="basis-full text-sm text-red-600">{{ $message }}</p> @enderror
              @endforeach
            </div>
          @endforeach
        </div>

        <div class="mt-3">
          <label for="opmerking-{{ $groep }}" class="block text-sm font-semibold mb-1">Opmerking <span class="font-normal text-slate-500">(optioneel)</span></label>
          <input id="opmerking-{{ $groep }}" name="openingstijden[{{ $groep }}][opmerking]" maxlength="120" placeholder="Bijv. Zon- en feestdagen gesloten"
                 value="{{ old("openingstijden.$groep.opmerking", $gegevens['openingstijden'][$groep]['opmerking']) }}"
                 class="{{ $invoer }} @error("openingstijden.$groep.opmerking") border-red-500 @enderror">
          @error("openingstijden.$groep.opmerking") <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
      </section>
    @endforeach

    <div class="sticky bottom-0 -mx-4 lg:-mx-8 px-4 lg:px-8 py-4 bg-slate-100/90 backdrop-blur border-t border-slate-200 flex justify-end">
      <button class="rounded-md bg-blue-500 hover:bg-blue-600 transition text-white font-semibold px-6 py-2.5">Opslaan</button>
    </div>
  </form>
@endsection

@push('scripts')
  <script>
    // Tijden alleen tonen (en versturen) als een dag op "Open" staat
    document.querySelectorAll('[data-dag]').forEach((rij) => {
      const status = rij.querySelector('[data-status]');
      const tijden = rij.querySelector('[data-tijden]');
      const bijwerken = () => {
        const open = status.value === 'open';
        tijden.hidden = ! open;
        tijden.querySelectorAll('input').forEach((veld) => { veld.disabled = ! open; veld.required = open; });
      };
      status.addEventListener('change', bijwerken);
      bijwerken();
    });
  </script>
@endpush
