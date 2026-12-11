{{--
    Hero-achtergrond. Verwacht /assets/foto/hero/{naam}.jpg (2000x1000) en {naam}-mobiel.jpg (800x1000).
    Gebruik: @include('layouts.hero-foto', ['naam' => 'home', 'alt' => '...', 'video' => '/assets/video/...mp4'])
    'video' (optioneel): wordt alleen getoond als het bestand bestaat, met de foto als voorbeeldbeeld.

    De hero is altijd 560-640px hoog, dus op brede schermen wordt de foto sterk ingezoomd.
    Het verticale focuspunt (in %) bepaalt welk deel dan zichtbaar blijft: laag = bovenkant (hoofden).
--}}
@php
    $focus = [
        'home' => 10, 'over-ons' => 15, 'occasions' => 55, 'tankstation' => 35, 'taxi-verhuur' => 45,
        'onderhoud' => 20, 'aircoservice' => 25, 'storingsdiagnose' => 15, 'automaat-spoelen' => 60,
    ][$naam] ?? 30;
    $video = ! empty($video) && is_file(public_path(ltrim($video, '/'))) ? $video : null;
@endphp
@if ($video)
    <video src="{{ $video }}" poster="/assets/foto/hero/{{ $naam }}.jpg" autoplay muted loop playsinline preload="metadata" aria-hidden="true"
           style="object-position: 50% {{ $focus }}%" class="w-full h-full inset-0 object-cover absolute z-[1]"></video>
@else
    <picture>
        <source media="(max-width: 767px)" srcset="/assets/foto/hero/{{ $naam }}-mobiel.jpg" width="800" height="1000">
        <img src="/assets/foto/hero/{{ $naam }}.jpg" alt="{{ $alt ?? '' }}" width="2000" height="1000" fetchpriority="high" decoding="async"
             style="object-position: 50% {{ $focus }}%" class="w-full h-full inset-0 object-cover absolute z-[1]">
    </picture>
@endif
