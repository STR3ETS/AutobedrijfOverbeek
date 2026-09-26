{{-- Vangnet voor alle andere serverfouten zonder eigen pagina --}}
@include('errors.eenvoudig', [
    'code' => $exception->getStatusCode(),
    'kop' => 'Er ging iets mis aan onze kant',
    'tekst' => 'Deze pagina kon door een storing niet worden geladen. Probeer het over een paar minuten opnieuw. Lukt het dan nog niet, bel ons gerust.',
])
