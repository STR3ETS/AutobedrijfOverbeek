{{--
    Hero voor alle publieke pagina's: foto, kruimelpad of label, H1, intro, CTA's (slot) en vertrouwensregel.
    Gebruik:
      <x-hero foto="apk" alt="..." titel="APK-keuring in Hummelo" intro="..." :kruimels="['APK-keuring' => null]">
          <x-hero-knop :href="$bedrijf->afspraakUrl()" extern>Afspraak inplannen</x-hero-knop>
          <x-hero-knop :href="$bedrijf->telefoonLink()" variant="tweede" icoon="fa-phone">Bel {{ $bedrijf->telefoon() }}</x-hero-knop>
      </x-hero>
    'kruimels': naam => url na "Home" (laatste zonder url); leeg = label tonen (homepage).
--}}
@props([
    'foto',
    'alt',
    'titel',
    'intro' => null,
    'label' => 'Autobedrijf Overbeek · Hummelo',
    'kruimels' => [],
    'video' => null,
    'vertrouwen' => ['Familiebedrijf sinds 1957', 'BOVAG-erkend', 'RDW-erkend APK-station'],
])

<section class="w-full p-2 sm:p-3" aria-labelledby="hero-titel">
    <div class="skelet relative flex w-full min-h-[640px] md:min-h-[580px] lg:min-h-[640px] overflow-hidden rounded-xl">
        @include('layouts.hero-foto', ['naam' => $foto, 'alt' => $alt, 'video' => $video])
        {{-- Verloop: mobiel van onder (tekst staat onderin), desktop van links (tekst staat links) --}}
        <div class="absolute inset-0 z-[2] bg-linear-to-t from-[#0D1821] from-40% via-[#0D1821]/70 via-65% to-[#0D1821]/0 md:bg-linear-to-r md:from-0% md:via-50% md:from-[#0D1821]/90 md:via-[#0D1821]/60 md:to-[#0D1821]/10" aria-hidden="true"></div>

        <div class="relative z-[3] w-full max-w-[1400px] mx-auto flex flex-col justify-end md:justify-center px-4 pt-40 pb-8 md:py-32">
            @if ($kruimels)
                <nav aria-label="Kruimelpad" class="mb-4">
                    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs md:text-sm font-medium text-white/70">
                        <li><a href="{{ url('/') }}" class="hover:text-white hover:underline">Home</a></li>
                        @foreach ($kruimels as $naam => $url)
                            <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-[9px] opacity-60"></i></li>
                            <li>
                                @if ($url)
                                    <a href="{{ $url }}" class="hover:text-white hover:underline">{{ $naam }}</a>
                                @else
                                    <span aria-current="page" class="text-white">{{ $naam }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @else
                <p class="mb-4 text-xs md:text-sm font-semibold uppercase tracking-[0.14em] text-[#8db8ff]">{{ $label }}</p>
            @endif

            <h1 id="hero-titel" class="text-[2rem] leading-[1.1] sm:text-4xl md:text-5xl md:leading-[1.05] text-white font-bold max-w-[36rem] text-balance mb-4">{{ $titel }}</h1>

            @if ($intro)
                <p class="text-[15px] md:text-lg text-white/85 font-medium max-w-[34rem] leading-relaxed mb-6 md:mb-8">{{ $intro }}</p>
            @endif

            @if (trim($slot))
                <div class="flex flex-col sm:flex-row sm:flex-wrap gap-3">{{ $slot }}</div>
            @endif

            @if ($vertrouwen)
                <ul class="mt-6 md:mt-8 flex flex-wrap gap-x-5 gap-y-2 text-xs md:text-sm font-medium text-white/80">
                    @foreach ($vertrouwen as $punt)
                        <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-[#4d94ff]" aria-hidden="true"></i>{{ $punt }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</section>
