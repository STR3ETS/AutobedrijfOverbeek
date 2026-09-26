{{-- Vangnet voor alle andere 4xx-fouten zonder eigen pagina --}}
@include('errors.pagina', [
    'code' => $exception->getStatusCode(),
    'kop' => 'Deze pagina kan niet worden getoond',
    'tekst' => 'Er ging iets mis met deze aanvraag. Probeer het opnieuw of ga naar de homepage.',
])
