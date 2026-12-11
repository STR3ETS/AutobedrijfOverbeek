{{-- Knop in de hero. variant: 'eerste' (blauw) of 'tweede' (glas). extern: opent in nieuw tabblad. --}}
@props(['href', 'variant' => 'eerste', 'icoon' => null, 'extern' => false])

<a href="{{ $href }}" @if ($extern) target="_blank" rel="noopener" @endif
   {{ $attributes->class([
       'inline-flex items-center justify-center gap-2 rounded-[3px] px-6 py-3.5 text-[15px] font-semibold text-white transition duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white',
       'bg-blue-500 hover:bg-blue-600 shadow-lg shadow-blue-500/25' => $variant === 'eerste',
       'bg-white/10 hover:bg-white/20 ring-1 ring-inset ring-white/25 backdrop-blur-sm' => $variant !== 'eerste',
   ]) }}>
    @if ($icoon)<i class="fa-solid {{ $icoon }}" aria-hidden="true"></i>@endif
    {{ $slot }}
    @if ($extern)<i class="fa-solid fa-arrow-up-right-from-square text-[11px] opacity-70" aria-hidden="true"></i>@endif
</a>
