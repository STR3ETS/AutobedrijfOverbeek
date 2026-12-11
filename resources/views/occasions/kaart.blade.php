{{-- Occasion-kaart, gebruikt op de homepage en op /occasions --}}
<a href="{{ route('occasions.show', $occasion) }}" class="group p-4 sm:p-[1.5rem] rounded-xl bg-gray-100 flex flex-col ring-1 ring-[#eeeeee] hover:ring-blue-500 transition">
  <div @class(["relative w-full aspect-[4/3] rounded-xl overflow-hidden", "skelet skelet-licht" => $occasion->hoofdfoto, "bg-gray-200" => ! $occasion->hoofdfoto])>
    @if ($occasion->hoofdfoto)
      <img src="{{ $occasion->hoofdfoto->thumbUrl() }}" alt="{{ $occasion->titel() }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300">
    @else
      <div class="w-full h-full flex items-center justify-center text-gray-400"><i class="fa-solid fa-car-side fa-3x"></i></div>
    @endif
    @if ($occasion->status === 'gereserveerd')
      <span class="absolute top-3 left-3 rounded-[3px] bg-amber-400 text-[#0D1821] text-xs font-bold uppercase tracking-wide px-2 py-1">Gereserveerd</span>
    @endif
  </div>
  <h3 class="text-xl sm:text-2xl text-[#0D1821] font-semibold leading-tight mt-4 sm:mt-6">{{ $occasion->titel() }}</h3>
  <p class="text-sm sm:text-md text-[#0D1821] font-medium leading-tight mb-4 sm:mb-6 min-h-[1.25em]">{{ $occasion->uitvoering }}</p>
  @foreach (array_filter(['Bouwjaar' => $occasion->bouwjaar, 'Kilometerstand' => $occasion->kilometerstand !== null ? number_format($occasion->kilometerstand, 0, ',', '.') : null, 'Brandstof' => $occasion->brandstof], fn ($waarde) => $waarde !== null && $waarde !== '') as $label => $waarde)
    <div class="w-full flex items-center justify-between text-sm sm:text-base">
      <p class="text-[#0D1821] font-medium opacity-80">{{ $label }} :</p><p class="text-[#0D1821] font-medium opacity-80">{{ $waarde }}</p>
    </div>
  @endforeach
  <div class="w-full flex items-center justify-between text-sm sm:text-base mt-3 sm:mt-4 mb-5 sm:mb-8">
    <p class="text-[#0D1821] font-medium opacity-80">Prijs :</p><p class="text-[#0D1821] font-bold">{{ $occasion->prijsOpgemaakt() }}</p>
  </div>
  <span class="mt-auto text-center w-full px-6 rounded-[3px] bg-blue-500 group-hover:bg-blue-600 transition text-white font-semibold text-[15px] py-3">Bekijk occasion</span>
</a>
