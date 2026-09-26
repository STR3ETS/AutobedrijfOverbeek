{{-- Pagina niet gevonden: ook voor bezoekers van oude of kapotte links --}}
@include('errors.pagina', [
    'code' => 404,
    'kop' => 'Deze pagina bestaat niet (meer)',
    'tekst' => 'Misschien is de pagina verplaatst of klopt de link niet. Hieronder vindt u de belangrijkste pagina\'s van Autobedrijf Overbeek in Hummelo.',
    'knoppen' => [
        ['Naar de homepage', url('/')],
        ['Werkplaats & APK', route('diensten.show', 'apk')],
        ['Contact & openingstijden', route('contact')],
        ['Occasions', $bedrijf->occasionsUrl(), true],
    ],
])
