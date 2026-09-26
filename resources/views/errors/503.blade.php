{{-- Onderhoudspagina (php artisan down) --}}
@include('errors.eenvoudig', [
    'code' => 503,
    'kop' => 'We zijn even bezig met onderhoud',
    'tekst' => 'De website wordt bijgewerkt en is over een paar minuten weer bereikbaar. Voor vragen of een afspraak kunt u ons bellen.',
])
