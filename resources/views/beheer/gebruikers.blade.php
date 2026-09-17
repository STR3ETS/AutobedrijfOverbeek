@extends('beheer.layout')

@section('titel', 'Gebruikers')

@section('inhoud')
  <h1 class="text-3xl font-bold">Gebruikers</h1>
  <p class="text-slate-500 mb-6">Iedereen in deze lijst kan inloggen en occasions beheren.</p>

  <div class="grid lg:grid-cols-3 gap-6 items-start">
    <ul class="lg:col-span-2 bg-white rounded-xl ring-1 ring-slate-200 divide-y divide-slate-200">
      @foreach ($gebruikers as $gebruiker)
        @php $bewerkFouten = old('gebruiker_id') == $gebruiker->id && $errors->any(); @endphp
        <li class="p-4 sm:p-5">
          <details @if ($bewerkFouten) open @endif>
            <summary class="flex items-center gap-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden">
              <span class="size-10 shrink-0 rounded-full bg-[#0D1821] text-white font-bold flex items-center justify-center">{{ mb_strtoupper(mb_substr($gebruiker->name, 0, 1)) }}</span>
              <span class="min-w-0 flex-1">
                <span class="block font-semibold truncate">
                  {{ $gebruiker->name }}
                  @if ($gebruiker->is(auth()->user())) <span class="ml-1 text-xs font-medium text-slate-500">(jij)</span> @endif
                </span>
                <span class="block text-sm text-slate-500 truncate">{{ $gebruiker->email }}</span>
              </span>
              <span class="text-sm font-semibold text-blue-600">Wijzigen</span>
            </summary>

            <form method="POST" action="{{ route('beheer.gebruikers.update', $gebruiker) }}" class="grid sm:grid-cols-2 gap-4 mt-4 pt-4 border-t border-slate-100">
              @csrf @method('PUT')
              <input type="hidden" name="gebruiker_id" value="{{ $gebruiker->id }}">
              @foreach ([['name', 'Naam', 'text', $gebruiker->name], ['email', 'E-mailadres', 'email', $gebruiker->email]] as [$veld, $label, $type, $waarde])
                <div>
                  <label for="{{ $veld }}-{{ $gebruiker->id }}" class="block text-sm font-semibold mb-1">{{ $label }}</label>
                  <input id="{{ $veld }}-{{ $gebruiker->id }}" name="{{ $veld }}" type="{{ $type }}" required
                         value="{{ $bewerkFouten ? old($veld) : $waarde }}"
                         class="w-full rounded-md border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                  @if ($bewerkFouten) @error($veld) <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror @endif
                </div>
              @endforeach
              <div class="sm:col-span-2">
                <label for="password-{{ $gebruiker->id }}" class="block text-sm font-semibold mb-1">Nieuw wachtwoord</label>
                <input id="password-{{ $gebruiker->id }}" name="password" type="password" autocomplete="new-password" placeholder="Leeg laten om niet te wijzigen"
                       class="w-full rounded-md border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @if ($bewerkFouten) @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror @endif
              </div>
              <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-3">
                <button class="rounded-md bg-blue-500 hover:bg-blue-600 transition text-white font-semibold px-5 py-2.5">Opslaan</button>
                @unless ($gebruiker->is(auth()->user()))
                  <button form="verwijder-{{ $gebruiker->id }}" class="text-sm font-semibold text-red-600 hover:underline">Gebruiker verwijderen</button>
                @endunless
              </div>
            </form>
            @unless ($gebruiker->is(auth()->user()))
              <form id="verwijder-{{ $gebruiker->id }}" method="POST" action="{{ route('beheer.gebruikers.destroy', $gebruiker) }}" data-bevestig="{{ $gebruiker->name }} verwijderen? Deze persoon kan dan niet meer inloggen.">
                @csrf @method('DELETE')
              </form>
            @endunless
          </details>
        </li>
      @endforeach
    </ul>

    <form method="POST" action="{{ route('beheer.gebruikers.store') }}" class="bg-white rounded-xl ring-1 ring-slate-200 p-4 sm:p-6 space-y-4">
      @csrf
      <h2 class="text-lg font-bold">Gebruiker toevoegen</h2>
      @php $nieuwFouten = ! old('gebruiker_id') && $errors->any(); @endphp
      @foreach ([['name', 'Naam', 'text', 'name'], ['email', 'E-mailadres', 'email', 'email'], ['password', 'Wachtwoord', 'password', 'new-password']] as [$veld, $label, $type, $autocomplete])
        <div>
          <label for="nieuw-{{ $veld }}" class="block text-sm font-semibold mb-1">{{ $label }}</label>
          <input id="nieuw-{{ $veld }}" name="{{ $veld }}" type="{{ $type }}" required autocomplete="{{ $autocomplete }}"
                 value="{{ $type !== 'password' && $nieuwFouten ? old($veld) : '' }}"
                 class="w-full rounded-md border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
          @if ($nieuwFouten) @error($veld) <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror @endif
        </div>
      @endforeach
      <p class="text-xs text-slate-500">Minimaal 8 tekens. Geef het wachtwoord persoonlijk door.</p>
      <button class="w-full rounded-md bg-[#0D1821] hover:bg-[#0D1821]/90 transition text-white font-semibold py-2.5">Toevoegen</button>
    </form>
  </div>
@endsection
