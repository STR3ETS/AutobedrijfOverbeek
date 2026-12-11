{{--
    Foto-collage in bento-stijl.
    Gebruik: <x-bento :fotos="[[pad, alt, vorm], ...]" />
    Vormen: 'groot' (2x2), 'breed' (2x1), 'hoog' (1x2), 'klein' (1x1, standaard).
    Tel de vakjes per collage op tot een veelvoud van 4 (groot=4, breed=2, hoog=2, klein=1),
    dan sluit het raster op desktop (4 kolommen) en mobiel (2 kolommen) zonder gaten.
--}}
@props(['fotos'])

@php
    $vormen = [
        'groot' => ['col-span-2 row-span-2', 1200, 900],
        'breed' => ['col-span-2', 1400, 520],
        'hoog'  => ['row-span-2', 700, 1000],
        'klein' => ['', 1200, 900],
    ];
@endphp

<div {{ $attributes->merge(['class' => 'grid grid-cols-2 md:grid-cols-4 grid-flow-dense auto-rows-[150px] sm:auto-rows-[200px] lg:auto-rows-[230px] gap-3 md:gap-4']) }}>
    @foreach ($fotos as $foto)
        @php [$klasse, $breedte, $hoogte] = $vormen[$foto[2] ?? 'klein']; @endphp
        <div class="skelet group relative overflow-hidden rounded-xl {{ $klasse }}">
            <img src="{{ $foto[0] }}" alt="{{ $foto[1] }}" width="{{ $breedte }}" height="{{ $hoogte }}" loading="lazy" decoding="async"
                 class="absolute inset-0 w-full h-full object-cover transition duration-500 group-hover:scale-[1.04]">
        </div>
    @endforeach
</div>
