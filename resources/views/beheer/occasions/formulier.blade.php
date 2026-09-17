@extends('beheer.layout')

@php
  use App\Models\Occasion;
  $bestaat = $occasion->exists;
  $statusUitleg = [
    'concept'      => 'Nog niet zichtbaar op de website',
    'te_koop'      => 'Staat in het aanbod op de website',
    'gereserveerd' => 'Zichtbaar met het label "Gereserveerd"',
    'verkocht'     => 'Uit het aanbod, link blijft werken',
  ];
  $kaart = 'bg-white rounded-xl ring-1 ring-slate-200 p-4 sm:p-6';
@endphp

@section('titel', $bestaat ? $occasion->titel() : 'Occasion plaatsen')

@push('head')
  <style>
    .veld[data-rdw]{background:#eff6ff;border-color:#93c5fd}
    .foto-tegel.sortable-ghost{opacity:.35}
    .foto-tegel:first-child .hoofdfoto-label{display:flex}
    .foto-tegel:first-child .maak-hoofdfoto{display:none}
  </style>
@endpush

@section('inhoud')
  <a href="{{ route('beheer.occasions.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-[#0D1821] mb-3">
    <i class="fa-solid fa-arrow-left"></i> Alle occasions
  </a>

  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <h1 class="text-3xl font-bold">{{ $bestaat ? $occasion->titel() : 'Occasion plaatsen' }}</h1>
    @if ($bestaat)
      <a href="{{ route('occasions.show', $occasion) }}" target="_blank" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:underline">
        {{ $occasion->isZichtbaar() ? 'Bekijk op website' : 'Voorbeeld bekijken' }} <i class="fa-solid fa-arrow-up-right-from-square fa-xs"></i>
      </a>
    @endif
  </div>

  @if ($errors->any())
    <div class="mb-6 rounded-lg bg-red-50 ring-1 ring-red-200 text-red-900 px-4 py-3" role="alert">
      <p class="font-semibold">Nog niet opgeslagen, controleer de gemarkeerde velden:</p>
      <ul class="list-disc pl-5 text-sm mt-1">
        @foreach ($errors->all() as $fout) <li>{{ $fout }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form id="occasionFormulier" method="POST" action="{{ $bestaat ? route('beheer.occasions.update', $occasion) : route('beheer.occasions.store') }}">
    @csrf
    @if ($bestaat) @method('PUT') @endif
    @if ($uploadToken) <input type="hidden" name="upload_token" value="{{ $uploadToken }}"> @endif

    <div class="grid lg:grid-cols-3 gap-6 items-start">
      <div class="lg:col-span-2 space-y-6">

        {{-- 1. Kenteken --}}
        <section class="{{ $kaart }}" aria-labelledby="kop-kenteken">
          <h2 id="kop-kenteken" class="text-lg font-bold mb-1">Kenteken</h2>
          <p class="text-sm text-slate-500 mb-4">Vul het kenteken in: merk, model, bouwjaar, brandstof en meer worden automatisch opgehaald bij de RDW.</p>

          <div class="flex flex-col sm:flex-row gap-3">
            <div class="flex rounded-md overflow-hidden ring-2 ring-black/80 focus-within:ring-blue-500 w-full sm:w-72 shrink-0">
              <span class="bg-[#003399] text-white text-xs font-bold flex flex-col items-center justify-end px-2 pb-1.5 gap-0.5" aria-hidden="true">
                <span class="text-[#f7c600] text-[10px] leading-none">★</span>NL
              </span>
              <label for="kenteken" class="sr-only">Kenteken</label>
              <input id="kenteken" name="kenteken" value="{{ old('kenteken', $occasion->kentekenOpgemaakt()) }}"
                     autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="10" placeholder="AB-123-C"
                     @unless ($bestaat) autofocus @endunless
                     class="kenteken-plaat w-full min-w-0 px-3 py-2.5 text-2xl sm:text-3xl font-bold uppercase text-black placeholder:text-black/25 focus:outline-none text-center">
            </div>
            <button type="button" id="rdwKnop" class="inline-flex items-center justify-center gap-2 rounded-md bg-[#0D1821] hover:bg-[#0D1821]/90 transition text-white font-semibold px-5 py-3">
              <i class="fa-solid fa-magnifying-glass"></i> Gegevens ophalen
            </button>
          </div>
          @error('kenteken') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror

          <div id="rdwResultaat" class="mt-4 empty:hidden" aria-live="polite"></div>
        </section>

        {{-- 2. Verkoopgegevens --}}
        <section class="{{ $kaart }}" aria-labelledby="kop-verkoop">
          <h2 id="kop-verkoop" class="text-lg font-bold mb-1">Prijs en kilometerstand</h2>
          <p class="text-sm text-slate-500 mb-4">Deze gegevens zijn niet bij de RDW bekend en vul je zelf in.</p>

          <div class="grid sm:grid-cols-2 gap-4">
            <x-beheer.veld naam="prijs" label="Vraagprijs" voor="€" inputmode="numeric" :waarde="$occasion->prijs ? number_format($occasion->prijs, 0, ',', '.') : null" data-duizendtal hint="Leeg laten = prijs op aanvraag" />
            <x-beheer.veld naam="kilometerstand" label="Kilometerstand" na="km" inputmode="numeric" :waarde="$occasion->kilometerstand !== null ? number_format($occasion->kilometerstand, 0, ',', '.') : null" data-duizendtal />
            <x-beheer.veld naam="uitvoering" label="Uitvoering" :waarde="$occasion->uitvoering" class="sm:col-span-2" hint="Bijvoorbeeld: 1.2 PureTech S&S Shine" />

            <fieldset class="sm:col-span-2">
              <legend class="block text-sm font-semibold mb-1">Transmissie</legend>
              <div class="grid grid-cols-2 gap-2 sm:w-96">
                @foreach (Occasion::TRANSMISSIES as $transmissie)
                  <label class="cursor-pointer">
                    <input type="radio" name="transmissie" value="{{ $transmissie }}" class="peer sr-only" @checked(old('transmissie', $occasion->transmissie) === $transmissie)>
                    <span class="block text-center rounded-md border border-slate-300 px-3 py-2.5 font-semibold text-slate-600 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500">{{ $transmissie }}</span>
                  </label>
                @endforeach
              </div>
              @error('transmissie') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </fieldset>
          </div>
        </section>

        {{-- 3. Foto's --}}
        <section class="{{ $kaart }}" aria-labelledby="kop-fotos">
          <div class="flex items-start justify-between gap-3 mb-4">
            <div>
              <h2 id="kop-fotos" class="text-lg font-bold mb-1">Foto's</h2>
              <p class="text-sm text-slate-500">Sleep om de volgorde te wijzigen. De eerste foto is de hoofdfoto.</p>
            </div>
            <span id="fotoTeller" class="text-sm text-slate-500 whitespace-nowrap"></span>
          </div>

          <label id="fotoDropzone" for="fotoInvoer"
                 class="flex flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-slate-300 hover:border-blue-400 hover:bg-blue-50/40 transition px-4 py-8 text-center cursor-pointer">
            <i class="fa-solid fa-images text-3xl text-slate-400"></i>
            <span class="font-semibold">Foto's toevoegen</span>
            <span class="text-sm text-slate-500">Klik om te kiezen of sleep foto's hierheen. Meerdere tegelijk kan.</span>
            <input id="fotoInvoer" type="file" accept="image/jpeg,image/png,image/webp,image/heic" multiple class="sr-only">
          </label>

          <ul id="fotoRaster" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 mt-4 empty:hidden">
            @foreach ($fotos as $foto)
              <li class="foto-tegel relative aspect-[4/3] rounded-lg overflow-hidden bg-slate-100 ring-1 ring-slate-200 group cursor-grab active:cursor-grabbing" data-id="{{ $foto->id }}">
                <input type="hidden" name="fotos[]" value="{{ $foto->id }}">
                <img src="{{ $foto->thumbUrl() }}" alt="" class="w-full h-full object-cover pointer-events-none">
                <span class="hoofdfoto-label hidden absolute top-2 left-2 items-center gap-1 rounded bg-[#0D1821] text-white text-xs font-semibold px-2 py-1"><i class="fa-solid fa-star fa-xs"></i> Hoofdfoto</span>
                <div class="absolute inset-x-0 bottom-0 flex justify-end gap-1 p-1.5 bg-gradient-to-t from-black/60 to-transparent">
                  <button type="button" class="maak-hoofdfoto rounded bg-white/90 hover:bg-white text-[#0D1821] text-xs font-semibold px-2 py-1" title="Maak hoofdfoto">
                    <i class="fa-solid fa-star fa-xs"></i><span class="sr-only">Maak hoofdfoto</span>
                  </button>
                  <button type="button" class="verwijder-foto rounded bg-white/90 hover:bg-red-600 hover:text-white text-red-600 text-xs font-semibold px-2 py-1" title="Verwijderen">
                    <i class="fa-solid fa-trash fa-xs"></i><span class="sr-only">Foto verwijderen</span>
                  </button>
                </div>
              </li>
            @endforeach
          </ul>
        </section>

        {{-- 4. Voertuiggegevens --}}
        <section class="{{ $kaart }}" aria-labelledby="kop-voertuig">
          <h2 id="kop-voertuig" class="text-lg font-bold mb-1">Voertuiggegevens</h2>
          <p class="text-sm text-slate-500 mb-4">
            Automatisch ingevuld via het kenteken <span class="inline-block align-middle w-3 h-3 rounded-sm bg-blue-50 ring-1 ring-blue-300"></span>. Controleer en pas aan waar nodig.
          </p>

          <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <x-beheer.veld naam="merk" label="Merk" :waarde="$occasion->merk" verplicht class="col-span-2 md:col-span-1" />
            <x-beheer.veld naam="model" label="Model" :waarde="$occasion->model" verplicht class="col-span-2 md:col-span-1" />
            <x-beheer.veld naam="bouwjaar" label="Bouwjaar" type="number" inputmode="numeric" :waarde="$occasion->bouwjaar" min="1900" max="{{ date('Y') + 1 }}" />

            <div>
              <label for="brandstof" class="block text-sm font-semibold mb-1">Brandstof</label>
              @php $brandstof = old('brandstof', $occasion->brandstof); @endphp
              <select id="brandstof" name="brandstof" class="veld w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Kies…</option>
                @foreach (collect(Occasion::BRANDSTOFFEN)->push($brandstof)->filter()->unique() as $optie)
                  <option @selected($brandstof === $optie)>{{ $optie }}</option>
                @endforeach
              </select>
            </div>
            <x-beheer.veld naam="carrosserie" label="Carrosserie" :waarde="$occasion->carrosserie" list="carrosserieOpties" />
            <x-beheer.veld naam="kleur" label="Kleur" :waarde="$occasion->kleur" />

            <x-beheer.veld naam="vermogen_kw" label="Vermogen" type="number" inputmode="numeric" na="kW" :waarde="$occasion->vermogen_kw" hint=" " />
            <x-beheer.veld naam="cilinderinhoud" label="Motorinhoud" type="number" inputmode="numeric" na="cc" :waarde="$occasion->cilinderinhoud" />
            <x-beheer.veld naam="aantal_cilinders" label="Cilinders" type="number" inputmode="numeric" :waarde="$occasion->aantal_cilinders" />

            <x-beheer.veld naam="aantal_deuren" label="Deuren" type="number" inputmode="numeric" :waarde="$occasion->aantal_deuren" />
            <x-beheer.veld naam="aantal_zitplaatsen" label="Zitplaatsen" type="number" inputmode="numeric" :waarde="$occasion->aantal_zitplaatsen" />
            <x-beheer.veld naam="energielabel" label="Energielabel" :waarde="$occasion->energielabel" maxlength="2" />

            <x-beheer.veld naam="gewicht" label="Gewicht (rijklaar)" type="number" inputmode="numeric" na="kg" :waarde="$occasion->gewicht" />
            <x-beheer.veld naam="trekgewicht_geremd" label="Trekgewicht (geremd)" type="number" inputmode="numeric" na="kg" :waarde="$occasion->trekgewicht_geremd" />
            <x-beheer.veld naam="apk_tot" label="APK tot" type="date" :waarde="$occasion->apk_tot?->format('Y-m-d')" />

            <x-beheer.veld naam="datum_eerste_toelating" label="Eerste toelating" type="date" :waarde="$occasion->datum_eerste_toelating?->format('Y-m-d')" />
          </div>

          <datalist id="carrosserieOpties">
            @foreach (['Hatchback', 'Sedan', 'Stationwagen', 'MPV', 'SUV / Terreinwagen', 'Coupé', 'Cabriolet', 'Bestelwagen'] as $optie)
              <option value="{{ $optie }}">
            @endforeach
          </datalist>
        </section>

        {{-- 5. Omschrijving --}}
        <section class="{{ $kaart }}" aria-labelledby="kop-omschrijving">
          <h2 id="kop-omschrijving" class="text-lg font-bold mb-4">Omschrijving en opties</h2>

          <label for="omschrijving" class="block text-sm font-semibold mb-1">Omschrijving</label>
          <textarea id="omschrijving" name="omschrijving" rows="6" placeholder="Bijvoorbeeld: Nette, goed onderhouden auto met volledige onderhoudshistorie. Wordt rijklaar afgeleverd inclusief nieuwe APK en 6 maanden garantie."
                    class="w-full rounded-md border border-slate-300 px-3 py-2.5 mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('omschrijving', $occasion->omschrijving) }}</textarea>

          <label for="opties" class="block text-sm font-semibold mb-1">Opties en accessoires</label>
          <textarea id="opties" name="opties" rows="6" placeholder="Airco&#10;Navigatie&#10;Cruise control&#10;Parkeersensoren achter"
                    class="w-full rounded-md border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('opties', $occasion->opties) }}</textarea>
          <p class="mt-1 text-xs text-slate-500">Eén optie per regel.</p>
          <div class="flex flex-wrap gap-2 mt-3" id="snelOpties">
            <span class="text-xs text-slate-500 self-center">Snel toevoegen:</span>
            @foreach (['Airco', 'Climate control', 'Navigatie', 'Cruise control', 'Parkeersensoren', 'Achteruitrijcamera', 'Apple CarPlay / Android Auto', 'Stoelverwarming', 'Trekhaak', 'Lichtmetalen velgen', 'LED-verlichting', 'Elektrische ramen'] as $optie)
              <button type="button" data-optie="{{ $optie }}" class="rounded-full border border-slate-300 px-2.5 py-1 text-xs font-medium text-slate-600 hover:border-blue-500 hover:text-blue-700">+ {{ $optie }}</button>
            @endforeach
          </div>
        </section>
      </div>

      {{-- Zijkolom --}}
      <aside class="lg:sticky lg:top-6 space-y-6">
        <section class="{{ $kaart }}" aria-labelledby="kop-status">
          <h2 id="kop-status" class="text-lg font-bold mb-3">Publiceren</h2>

          <fieldset class="space-y-2 mb-4">
            <legend class="sr-only">Status</legend>
            @foreach (Occasion::STATUSSEN as $waarde => $label)
              <label class="flex items-start gap-3 rounded-md border border-slate-200 px-3 py-2.5 cursor-pointer hover:bg-slate-50 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                <input type="radio" name="status" value="{{ $waarde }}" class="mt-1 accent-blue-600" @checked(old('status', $occasion->status) === $waarde)>
                <span>
                  <span class="block font-semibold">{{ $label }}</span>
                  <span class="block text-xs text-slate-500">{{ $statusUitleg[$waarde] }}</span>
                </span>
              </label>
            @endforeach
          </fieldset>

          <label class="flex items-start gap-3 mb-5 cursor-pointer">
            <input type="checkbox" name="uitgelicht" value="1" class="mt-1 size-4 accent-blue-600" @checked(old('uitgelicht', $occasion->uitgelicht))>
            <span>
              <span class="block font-semibold">Uitgelicht</span>
              <span class="block text-xs text-slate-500">Bovenaan tonen op de homepage</span>
            </span>
          </label>

          <button type="submit" class="opslaan-knop hidden lg:flex w-full items-center justify-center gap-2 rounded-md bg-blue-500 hover:bg-blue-600 disabled:bg-slate-300 disabled:cursor-wait transition text-white font-semibold py-3">
            <i class="fa-solid fa-floppy-disk"></i> <span>{{ $bestaat ? 'Wijzigingen opslaan' : 'Occasion opslaan' }}</span>
          </button>

          @if ($bestaat)
            <dl class="mt-5 pt-4 border-t border-slate-200 text-sm grid grid-cols-2 gap-y-1">
              <dt class="text-slate-500">Aangemaakt</dt><dd class="text-right">{{ $occasion->created_at->format('d-m-Y') }}</dd>
              @if ($occasion->gepubliceerd_op)
                <dt class="text-slate-500">Online sinds</dt><dd class="text-right">{{ $occasion->gepubliceerd_op->format('d-m-Y') }}</dd>
              @endif
              @if ($occasion->verkocht_op)
                <dt class="text-slate-500">Verkocht op</dt><dd class="text-right">{{ $occasion->verkocht_op->format('d-m-Y') }}</dd>
              @endif
            </dl>
          @endif
        </section>
      </aside>
    </div>

    {{-- Opslaanknop onderin beeld op mobiel --}}
    <div class="lg:hidden h-20"></div>
    <div class="lg:hidden fixed inset-x-0 bottom-0 z-40 bg-white/95 backdrop-blur border-t border-slate-200 px-4 py-3">
      <button type="submit" class="opslaan-knop flex w-full items-center justify-center gap-2 rounded-md bg-blue-500 hover:bg-blue-600 disabled:bg-slate-300 disabled:cursor-wait transition text-white font-semibold py-3">
        <i class="fa-solid fa-floppy-disk"></i> <span>{{ $bestaat ? 'Wijzigingen opslaan' : 'Occasion opslaan' }}</span>
      </button>
    </div>
  </form>

  @if ($bestaat)
    <form method="POST" action="{{ route('beheer.occasions.destroy', $occasion) }}" class="mt-10 lg:w-2/3"
          data-bevestig="Weet je zeker dat je {{ $occasion->titel() }} wilt verwijderen? Foto's worden ook verwijderd. Dit kan niet ongedaan worden gemaakt.">
      @csrf @method('DELETE')
      <div class="rounded-xl ring-1 ring-red-200 bg-white p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <h2 class="font-bold">Occasion verwijderen</h2>
          <p class="text-sm text-slate-500">Verkocht? Zet de status liever op "Verkocht", dan blijft de historie bewaard.</p>
        </div>
        <button class="shrink-0 rounded-md border border-red-300 text-red-700 hover:bg-red-600 hover:text-white hover:border-red-600 transition font-semibold px-4 py-2">Verwijderen</button>
      </div>
    </form>
  @endif

  <template id="fotoTegelSjabloon">
    <li class="foto-tegel relative aspect-[4/3] rounded-lg overflow-hidden bg-slate-100 ring-1 ring-slate-200 cursor-grab active:cursor-grabbing">
      <img src="" alt="" class="w-full h-full object-cover pointer-events-none">
      <div class="laden absolute inset-0 flex flex-col items-center justify-center gap-1 bg-white/70 text-sm font-semibold">
        <i class="fa-solid fa-spinner fa-spin"></i> <span>Uploaden…</span>
      </div>
      <span class="hoofdfoto-label hidden absolute top-2 left-2 items-center gap-1 rounded bg-[#0D1821] text-white text-xs font-semibold px-2 py-1"><i class="fa-solid fa-star fa-xs"></i> Hoofdfoto</span>
      <div class="absolute inset-x-0 bottom-0 flex justify-end gap-1 p-1.5 bg-gradient-to-t from-black/60 to-transparent">
        <button type="button" class="maak-hoofdfoto rounded bg-white/90 hover:bg-white text-[#0D1821] text-xs font-semibold px-2 py-1" title="Maak hoofdfoto">
          <i class="fa-solid fa-star fa-xs"></i><span class="sr-only">Maak hoofdfoto</span>
        </button>
        <button type="button" class="verwijder-foto rounded bg-white/90 hover:bg-red-600 hover:text-white text-red-600 text-xs font-semibold px-2 py-1" title="Verwijderen">
          <i class="fa-solid fa-trash fa-xs"></i><span class="sr-only">Foto verwijderen</span>
        </button>
      </div>
    </li>
  </template>
@endsection

@push('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.6/Sortable.min.js"></script>
  <script>
  (() => {
    const formulier = document.getElementById('occasionFormulier');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const occasionId = @json($bestaat ? $occasion->id : null);
    const uploadToken = @json($uploadToken);
    const rdwUrl = @json(route('beheer.rdw', '__KENTEKEN__'));
    const fotoUrl = @json(route('beheer.fotos.store'));
    const opslaanKnoppen = document.querySelectorAll('.opslaan-knop');
    let gewijzigd = false;

    const escape = (tekst) => String(tekst).replace(/[&<>"']/g, (t) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[t]));
    const normaliseer = (kenteken) => kenteken.toUpperCase().replace(/[^A-Z0-9]/g, '');

    /* ---------- Niet-opgeslagen wijzigingen ---------- */
    formulier.addEventListener('input', (e) => {
      gewijzigd = true;
      e.target.removeAttribute?.('data-rdw');
    });
    formulier.addEventListener('submit', (e) => {
      if (actieveUploads > 0) {
        e.preventDefault();
        alert('Even wachten tot alle foto\'s zijn geüpload.');
        return;
      }
      gewijzigd = false;
      opslaanKnoppen.forEach((knop) => { knop.disabled = true; knop.querySelector('span').textContent = 'Opslaan…'; });
    });
    window.addEventListener('beforeunload', (e) => { if (gewijzigd) e.preventDefault(); });

    /* ---------- Duizendtallen: 13750 → 13.750 ---------- */
    document.querySelectorAll('[data-duizendtal]').forEach((veld) => {
      veld.addEventListener('blur', () => {
        const cijfers = veld.value.replace(/\D/g, '');
        veld.value = cijfers ? Number(cijfers).toLocaleString('nl-NL') : '';
      });
    });

    /* ---------- Vermogen in pk tonen ---------- */
    const vermogen = document.getElementById('vermogen_kw');
    const pkHint = vermogen.closest('div').parentElement.querySelector('p:not([id])');
    const toonPk = () => { if (pkHint) pkHint.textContent = vermogen.value > 0 ? '≈ ' + Math.round(vermogen.value * 1.35962) + ' pk' : ''; };
    vermogen.addEventListener('input', toonPk);
    toonPk();

    /* ---------- Opties snel toevoegen ---------- */
    document.querySelectorAll('[data-optie]').forEach((knop) => {
      knop.addEventListener('click', () => {
        const opties = document.getElementById('opties');
        const regels = opties.value.split(/\r?\n/).map((r) => r.trim()).filter(Boolean);
        if (! regels.some((r) => r.toLowerCase() === knop.dataset.optie.toLowerCase())) {
          regels.push(knop.dataset.optie);
          opties.value = regels.join('\n');
          gewijzigd = true;
        }
        knop.classList.add('border-blue-500', 'text-blue-700', 'bg-blue-50');
      });
    });

    /* ---------- Kenteken opzoeken bij de RDW ---------- */
    const kentekenVeld = document.getElementById('kenteken');
    const rdwKnop = document.getElementById('rdwKnop');
    const resultaat = document.getElementById('rdwResultaat');
    let laatstOpgezocht = normaliseer(kentekenVeld.value);

    const melding = (soort, html) => {
      const stijlen = {
        laden: 'bg-slate-50 ring-slate-200 text-slate-700',
        succes: 'bg-green-50 ring-green-200 text-green-900',
        fout: 'bg-red-50 ring-red-200 text-red-900',
        let_op: 'bg-amber-50 ring-amber-200 text-amber-900',
      };
      return `<div class="rounded-lg ring-1 px-4 py-3 ${stijlen[soort]}">${html}</div>`;
    };

    const vulVelden = (velden) => {
      const namen = Object.keys(velden).filter((naam) => naam !== 'kenteken');
      const conflicten = namen.filter((naam) => {
        const veld = formulier.elements[naam];
        return veld && veld.value !== '' && ! veld.hasAttribute('data-rdw') && veld.value != velden[naam];
      });

      let overschrijven = true;
      if (conflicten.length) {
        const labels = conflicten.map((naam) => formulier.querySelector(`label[for="${naam}"]`)?.textContent.trim().replace(/\s*\*$/, '') ?? naam);
        overschrijven = confirm('Gegevens van de RDW overnemen?\n\nDit overschrijft wat je zelf hebt ingevuld bij: ' + labels.join(', ') + '.\n\nKies "Annuleren" om alleen lege velden in te vullen.');
      }

      namen.forEach((naam) => {
        const veld = formulier.elements[naam];
        if (! veld || (conflicten.includes(naam) && ! overschrijven)) return;

        if (veld.tagName === 'SELECT' && ! [...veld.options].some((o) => o.value === String(velden[naam]))) {
          veld.add(new Option(velden[naam], velden[naam]));
        }
        veld.value = velden[naam];
        veld.setAttribute('data-rdw', '');
      });

      toonPk();
      gewijzigd = true;
    };

    const zoekKenteken = async () => {
      const kenteken = normaliseer(kentekenVeld.value);
      if (kenteken.length < 4) {
        resultaat.innerHTML = melding('fout', 'Vul eerst een geldig kenteken in.');
        kentekenVeld.focus();
        return;
      }

      laatstOpgezocht = kenteken;
      rdwKnop.disabled = true;
      resultaat.innerHTML = melding('laden', '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Gegevens ophalen bij de RDW…');

      try {
        const antwoord = await fetch(rdwUrl.replace('__KENTEKEN__', kenteken), { headers: { Accept: 'application/json' } });
        const data = await antwoord.json().catch(() => ({}));

        if (! antwoord.ok) {
          resultaat.innerHTML = melding('fout', escape(data.message || 'Er ging iets mis bij het ophalen. Probeer het opnieuw of vul de gegevens zelf in.'));
          return;
        }

        kentekenVeld.value = data.kenteken;

        if (data.bestaand && data.bestaand.id !== occasionId) {
          resultaat.innerHTML = melding('fout', `<p class="font-semibold">Dit kenteken staat al in het systeem.</p>
            <a href="${escape(data.bestaand.url)}" class="underline font-semibold">${escape(data.bestaand.titel)} openen &rarr;</a>`);
          return;
        }

        vulVelden(data.velden);

        const v = data.velden;
        const pk = v.vermogen_kw ? Math.round(v.vermogen_kw * 1.35962) + ' pk' : null;
        const apk = v.apk_tot ? 'APK tot ' + v.apk_tot.split('-').reverse().join('-') : null;
        const kenmerken = [v.bouwjaar, v.brandstof, v.carrosserie, v.kleur, pk, apk].filter(Boolean).map(escape).join(' · ');

        let html = melding('succes', `<p class="font-semibold"><i class="fa-solid fa-circle-check mr-1 text-green-600"></i> ${escape(v.merk || '')} ${escape(v.model || '')}</p>
          <p class="text-sm">${kenmerken}</p>
          <p class="text-sm mt-1 text-green-800">Gegevens ingevuld. Vul nu de prijs, kilometerstand en foto's aan.</p>`);

        if (data.waarschuwingen.length) {
          html += '<div class="mt-2">' + melding('let_op', '<p class="font-semibold"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Let op</p><ul class="list-disc pl-5 text-sm">'
            + data.waarschuwingen.map((w) => `<li>${escape(w)}</li>`).join('') + '</ul>') + '</div>';
        }
        resultaat.innerHTML = html;

        const prijs = document.getElementById('prijs');
        if (! prijs.value) prijs.focus();
      } catch (fout) {
        resultaat.innerHTML = melding('fout', 'Geen verbinding met de RDW. Controleer je internetverbinding of vul de gegevens zelf in.');
      } finally {
        rdwKnop.disabled = false;
      }
    };

    rdwKnop.addEventListener('click', zoekKenteken);
    kentekenVeld.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') { e.preventDefault(); zoekKenteken(); }
    });
    kentekenVeld.addEventListener('input', () => {
      // Automatisch zoeken zodra een volledig kenteken (6 tekens) is ingetypt
      const kenteken = normaliseer(kentekenVeld.value);
      if (kenteken.length === 6 && kenteken !== laatstOpgezocht) zoekKenteken();
    });

    /* ---------- Foto's ---------- */
    const raster = document.getElementById('fotoRaster');
    const invoer = document.getElementById('fotoInvoer');
    const dropzone = document.getElementById('fotoDropzone');
    const sjabloon = document.getElementById('fotoTegelSjabloon');
    const teller = document.getElementById('fotoTeller');
    const wachtrij = [];
    let actieveUploads = 0;

    const werkBij = () => {
      const aantal = raster.querySelectorAll('.foto-tegel[data-id]').length;
      teller.textContent = actieveUploads
        ? `${actieveUploads} bezig met uploaden…`
        : (aantal === 1 ? '1 foto' : `${aantal} foto's`);
      opslaanKnoppen.forEach((knop) => {
        knop.disabled = actieveUploads > 0;
        knop.querySelector('span').textContent = actieveUploads > 0
          ? 'Foto\'s uploaden…'
          : (occasionId ? 'Wijzigingen opslaan' : 'Occasion opslaan');
      });
    };

    new Sortable(raster, {
      animation: 150,
      delay: 150,
      delayOnTouchOnly: true,
      filter: 'button',
      preventOnFilter: false,
      onEnd: () => { gewijzigd = true; },
    });

    // Verkleinen in de browser: scheelt veel uploadtijd met telefoonfoto's
    const verklein = (bestand) => new Promise((klaar) => {
      const afbeelding = new Image();
      const url = URL.createObjectURL(bestand);
      afbeelding.onload = () => {
        const max = 2400;
        const schaal = Math.min(1, max / Math.max(afbeelding.naturalWidth, afbeelding.naturalHeight));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(afbeelding.naturalWidth * schaal);
        canvas.height = Math.round(afbeelding.naturalHeight * schaal);
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(afbeelding, 0, 0, canvas.width, canvas.height);
        URL.revokeObjectURL(url);
        canvas.toBlob((blob) => klaar(blob && blob.size < bestand.size ? blob : bestand), 'image/jpeg', 0.9);
      };
      afbeelding.onerror = () => { URL.revokeObjectURL(url); klaar(bestand); };
      afbeelding.src = url;
    });

    const upload = async ({ bestand, tegel }) => {
      actieveUploads++;
      werkBij();
      try {
        const data = new FormData();
        data.append('foto', await verklein(bestand), bestand.name.replace(/\.\w+$/, '') + '.jpg');
        if (occasionId) data.append('occasion_id', occasionId);
        if (uploadToken) data.append('upload_token', uploadToken);

        const antwoord = await fetch(fotoUrl, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
          body: data,
        });
        const json = await antwoord.json().catch(() => ({}));

        if (! antwoord.ok) {
          const fout = json.errors?.foto?.[0] || json.message || (antwoord.status === 413 ? 'Foto is te groot.' : 'Uploaden mislukt.');
          throw new Error(fout);
        }

        // Tegel is tijdens het uploaden al weggeklikt: foto direct weer opruimen
        if (! tegel.isConnected) {
          fetch(`${fotoUrl}/${json.id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } });
          return;
        }

        tegel.dataset.id = json.id;
        tegel.insertAdjacentHTML('afterbegin', `<input type="hidden" name="fotos[]" value="${json.id}">`);
        tegel.querySelector('img').src = json.thumb_url;
        tegel.querySelector('.laden').remove();
        gewijzigd = true;
      } catch (fout) {
        tegel.querySelector('.laden').className = 'laden absolute inset-0 flex flex-col items-center justify-center gap-1 bg-red-50/90 text-red-700 text-xs font-semibold text-center p-2';
        tegel.querySelector('.laden').innerHTML = `<i class="fa-solid fa-circle-exclamation"></i><span>${escape(fout.message)}</span>`;
      } finally {
        actieveUploads--;
        werkBij();
        volgende();
      }
    };

    const volgende = () => {
      while (actieveUploads < 3 && wachtrij.length) upload(wachtrij.shift());
    };

    const voegToe = (bestanden) => {
      [...bestanden].filter((b) => b.type.startsWith('image/') || /\.heic$/i.test(b.name)).forEach((bestand) => {
        const tegel = sjabloon.content.firstElementChild.cloneNode(true);
        tegel.querySelector('img').src = URL.createObjectURL(bestand);
        raster.append(tegel);
        wachtrij.push({ bestand, tegel });
      });
      volgende();
      werkBij();
    };

    invoer.addEventListener('change', () => { voegToe(invoer.files); invoer.value = ''; });
    ['dragenter', 'dragover'].forEach((type) => dropzone.addEventListener(type, (e) => {
      e.preventDefault();
      dropzone.classList.add('border-blue-500', 'bg-blue-50');
    }));
    ['dragleave', 'drop'].forEach((type) => dropzone.addEventListener(type, (e) => {
      e.preventDefault();
      dropzone.classList.remove('border-blue-500', 'bg-blue-50');
    }));
    dropzone.addEventListener('drop', (e) => voegToe(e.dataTransfer.files));

    raster.addEventListener('click', async (e) => {
      const tegel = e.target.closest('.foto-tegel');
      if (! tegel) return;

      if (e.target.closest('.maak-hoofdfoto')) {
        raster.prepend(tegel);
        gewijzigd = true;
      }

      if (e.target.closest('.verwijder-foto')) {
        if (tegel.dataset.id) {
          if (! confirm('Deze foto verwijderen?')) return;
          const antwoord = await fetch(`${fotoUrl}/${tegel.dataset.id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
          });
          if (! antwoord.ok) { alert('Verwijderen is mislukt, probeer het opnieuw.'); return; }
        }
        tegel.remove();
        werkBij();
      }
    });

    werkBij();
  })();
  </script>
@endpush
