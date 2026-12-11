{{--
  Gedeelde <head>-inhoud voor alle publieke pagina's.
  Verplicht: $titel, $beschrijving. Optioneel: $canonical, $robots, $ogType, $afbeelding, $schema (extra JSON-LD items).
--}}
@php
  $canonical ??= \App\Support\Seo::canonical();
  $indexeerbaar = ! str_contains($robots ?? '', 'noindex');
@endphp
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $titel }}</title>
<meta name="description" content="{{ $beschrijving }}">
@isset($robots)
  <meta name="robots" content="{{ $robots }}">
@endisset
@if ($indexeerbaar)
  <link rel="canonical" href="{{ $canonical }}">
@endif
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:site_name" content="Autobedrijf Overbeek">
<meta property="og:locale" content="nl_NL">
<meta property="og:title" content="{{ $titel }}">
<meta property="og:description" content="{{ $beschrijving }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $afbeelding ?? \App\Support\Seo::url('/assets/foto/autobedrijf-overbeek-werkplaats.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" type="image/png" sizes="144x144" href="/assets/favicon-144.png">
<link rel="apple-touch-icon" href="/assets/favicon-144.png">
<link rel="preload" href="/fonts/inter-tight/inter-tight-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/css/fonts.css">
<script src="/js/tailwindcss-browser-4.3.3.js"></script>
<link rel="stylesheet" href="/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="/fontawesome/css/solid.min.css">
<style>
  body{font-family:'Inter Tight',ui-sans-serif,system-ui,sans-serif;margin:0;padding:0;box-sizing:border-box}
  @keyframes pulse-green{0%{transform:scale(1);background:#22c55e;box-shadow:0 0 0 0 rgba(34,197,94,.7)}70%{transform:scale(1.05);box-shadow:0 0 0 10px rgba(34,197,94,0)}100%{transform:scale(1);box-shadow:0 0 0 0 rgba(34,197,94,0)}}
  .pulse{animation:pulse-green 2s infinite;background-color:#22c55e}
  /* Skeleton: vak met shimmer tot de foto erin geladen is, daarna fade-in (zie script hieronder) */
  .skelet{background-color:#142533}
  .skelet::before{content:"";position:absolute;inset:0;z-index:0;background:linear-gradient(100deg,transparent 30%,rgba(255,255,255,.07) 50%,transparent 70%);background-size:200% 100%;animation:skelet 1.3s linear infinite}
  .skelet-licht{background-color:#e5e7eb}
  .skelet-licht::before{background-image:linear-gradient(100deg,transparent 30%,rgba(255,255,255,.65) 50%,transparent 70%)}
  .skelet img{opacity:0;transition:opacity .5s ease,transform .5s ease}
  .skelet.is-geladen::before{display:none}
  .skelet.is-geladen img{opacity:1}
  @keyframes skelet{from{background-position:150% 0}to{background-position:-50% 0}}
  @media (prefers-reduced-motion:reduce){.skelet::before{animation:none}.skelet img{transition:none}}
</style>
<noscript><style>.skelet img{opacity:1}.skelet::before{display:none}</style></noscript>
<script>
  (function () {
    function klaar(img) { var vak = img.closest && img.closest('.skelet'); if (vak) vak.classList.add('is-geladen'); }
    // load/error bubbelen niet, dus vangen in de capture-fase; ook een kapotte foto stopt de shimmer
    document.addEventListener('load', function (e) { if (e.target.tagName === 'IMG') klaar(e.target); }, true);
    document.addEventListener('error', function (e) { if (e.target.tagName === 'IMG') klaar(e.target); }, true);
    // Foto's die al uit de cache kwamen voordat dit liep
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.skelet img').forEach(function (img) { if (img.complete) klaar(img); });
    });
  })();
</script>
@if ($indexeerbaar)
  <script type="application/ld+json">{!! \App\Support\GestructureerdeData::json(\App\Support\GestructureerdeData::organisatie($bedrijf), ...($schema ?? [])) !!}</script>
@endif
