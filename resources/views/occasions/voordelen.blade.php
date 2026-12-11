{{-- Occasions: actueel aanbod (Taggle), inruil en zoekopdracht. Op lichte achtergrond, gebruikt op de homepage en /occasions. --}}
<div class="w-full grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
    @foreach ([
        ['icoon' => 'fa-car-side', 'titel' => 'Actueel aanbod', 'tekst' => 'Ons actuele aanbod staat op Taggle, met foto\'s, specificaties en prijzen.', 'knop' => 'Bekijk het aanbod', 'href' => $bedrijf->occasionsUrl(), 'extern' => true],
        ['icoon' => 'fa-arrows-rotate', 'titel' => 'Inruil mogelijk', 'tekst' => 'Wilt u uw huidige auto inruilen? Kom langs of bel ons, dan doen we u een voorstel.', 'knop' => 'Bel '.$bedrijf->telefoon(), 'href' => $bedrijf->telefoonLink(), 'extern' => false],
        ['icoon' => 'fa-magnifying-glass', 'titel' => 'Wij zoeken voor u', 'tekst' => 'Staat de auto die u zoekt er niet tussen? Geef uw wensen door, dan gaan wij voor u op zoek.', 'knop' => 'Bel '.$bedrijf->telefoon(), 'href' => $bedrijf->telefoonLink(), 'extern' => false],
    ] as $blok)
        <div class="rounded-xl p-6 ring-1 ring-[#eeeeee] bg-gray-50 flex flex-col">
            <div class="w-11 h-11 rounded-full bg-[#0D1821] text-white flex items-center justify-center mb-4">
                <i class="fa-solid {{ $blok['icoon'] }}" aria-hidden="true"></i>
            </div>
            <h3 class="text-[#0D1821] font-bold text-lg md:text-xl mb-2">{{ $blok['titel'] }}</h3>
            <p class="text-[#0D1821]/80 leading-relaxed mb-5">{{ $blok['tekst'] }}</p>
            <a href="{{ $blok['href'] }}" @if ($blok['extern']) target="_blank" rel="noopener" @endif
               class="mt-auto inline-flex items-center gap-2 font-semibold text-blue-600 hover:text-blue-700 hover:underline w-fit">
                {{ $blok['knop'] }}
                <i class="fa-solid {{ $blok['extern'] ? 'fa-arrow-up-right-from-square text-xs' : 'fa-arrow-right text-sm' }}" aria-hidden="true"></i>
            </a>
        </div>
    @endforeach
</div>
