{{-- Komt vooral voor in het beheer: een formulier dat te lang open stond (sessie of beveiligingstoken verlopen) --}}
@include('errors.pagina', [
    'code' => 419,
    'kop' => 'Pagina verlopen',
    'tekst' => 'Deze pagina stond te lang open, waardoor het formulier om veiligheidsredenen is verlopen. Ga terug, vernieuw de pagina en probeer het opnieuw.',
    'knoppen' => [
        ['Terug naar de vorige pagina', url()->previous()],
        ['Opnieuw inloggen (beheer)', route('beheer.inloggen')],
        ['Naar de homepage', url('/')],
    ],
])
