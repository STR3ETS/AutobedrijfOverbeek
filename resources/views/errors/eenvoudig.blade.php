{{--
  Losse foutpagina voor serverfouten en onderhoud (5xx). Bewust zonder header, footer of Tailwind:
  hij moet ook werken als de database of de rest van de site stuk is.
  Gebruik: @include('errors.eenvoudig', ['code' => 500, 'kop' => '...', 'tekst' => '...'])
--}}
@php
  // Telefoonnummer uit het beheer, met het standaardnummer als ook dat niet lukt
  $telefoon = rescue(fn () => app(\App\Support\Bedrijfsgegevens::class)->telefoon(), \App\Support\Bedrijfsgegevens::standaard()['telefoon'], false);
@endphp
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>{{ $kop }} | Autobedrijf Overbeek</title>
  <link rel="icon" type="image/png" href="/assets/favicon.png">
  <style>
    @font-face{font-family:'Inter Tight';font-style:normal;font-weight:100 900;font-display:swap;src:url('/fonts/inter-tight/inter-tight-latin.woff2') format('woff2')}
    *{box-sizing:border-box}
    body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;background:#0D1821;color:#fff;font-family:'Inter Tight',ui-sans-serif,system-ui,sans-serif}
    main{max-width:36rem}
    img{height:44px;margin-bottom:40px}
    .code{color:#2b7fff;font-weight:600;margin:0 0 8px}
    h1{font-size:clamp(1.75rem,5vw,2.75rem);line-height:1.15;margin:0 0 16px}
    p{color:rgba(255,255,255,.8);line-height:1.6;margin:0 0 28px}
    a.knop{display:inline-block;padding:12px 24px;border-radius:3px;background:#155dfc;color:#fff;font-weight:600;text-decoration:none;margin:0 8px 8px 0}
    a.knop.tweede{background:rgba(255,255,255,.1)}
  </style>
</head>
<body>
  <main>
    <img src="/assets/logo-overbeek.png" alt="Autobedrijf Overbeek">
    <p class="code">Foutcode {{ $code }}</p>
    <h1>{{ $kop }}</h1>
    <p>{{ $tekst }}</p>
    <a class="knop" href="/">Probeer het opnieuw</a>
    <a class="knop tweede" href="tel:{{ preg_replace('/[^\d+]/', '', str_replace('(0)', '', $telefoon)) }}">Bel {{ $telefoon }}</a>
  </main>
</body>
</html>
