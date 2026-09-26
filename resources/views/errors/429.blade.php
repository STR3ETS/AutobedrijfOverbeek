@include('errors.pagina', [
    'code' => 429,
    'kop' => 'Even geduld',
    'tekst' => 'Er zijn te veel verzoeken achter elkaar gedaan. Wacht een minuut en probeer het dan opnieuw.',
    'knoppen' => [
        ['Terug naar de vorige pagina', url()->previous()],
        ['Naar de homepage', url('/')],
    ],
])
