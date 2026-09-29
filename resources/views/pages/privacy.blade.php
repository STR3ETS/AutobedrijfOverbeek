{{-- resources/views/pages/privacy.blade.php --}}
{{-- CONCEPT: deze tekst beschrijft wat de website technisch doet. Laat hem vóór livegang door Autobedrijf Overbeek controleren en goedkeuren. --}}
<!DOCTYPE html>
<html lang="nl">
<head>
    @include('layouts.head', [
        'titel' => 'Privacyverklaring | Autobedrijf Overbeek',
        'beschrijving' => 'Hoe Autobedrijf Overbeek in Hummelo omgaat met persoonsgegevens van bezoekers van deze website en van mensen die contact met ons opnemen.',
    ])
</head>
<body class="bg-[#0D1821]">
    @include('layouts.header')

    <main class="w-full pt-28 md:pt-40 pb-12 md:pb-20">
        <article class="max-w-[48rem] mx-auto px-4 text-white/90 leading-relaxed [&_h2]:text-xl [&_h2]:md:text-2xl [&_h2]:text-white [&_h2]:font-bold [&_h2]:mt-10 [&_h2]:mb-3 [&_p]:mb-3 [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:mb-3 [&_li]:mb-1 [&_a]:underline [&_a]:text-white">
            <h1 class="text-3xl md:text-5xl text-white font-bold mb-4">Privacyverklaring</h1>
            <p class="text-white/60 text-sm">Laatst bijgewerkt: 26 september 2026</p>

            <p>Deze privacyverklaring gaat over deze website en over het contact dat u via telefoon of e-mail met ons opneemt. Wij gaan zorgvuldig om met uw gegevens en verwerken niet meer dan nodig is.</p>

            <h2>Wie zijn wij</h2>
            <p>
                Autobedrijf Overbeek<br>
                {{ $bedrijf->straat() }}, {{ $bedrijf->postcode() }} {{ $bedrijf->plaats() }}<br>
                @if ($bedrijf->kvk()) KVK {{ $bedrijf->kvk() }}<br> @endif
                <a href="mailto:{{ $bedrijf->email() }}">{{ $bedrijf->email() }}</a> · <a href="{{ $bedrijf->telefoonLink() }}">{{ $bedrijf->telefoon() }}</a>
            </p>

            <h2>Als u deze website bezoekt</h2>
            <p>Om de website te laten werken en te beveiligen, worden technische gegevens verwerkt: uw IP-adres, het type browser en apparaat, en welke pagina's u wanneer opvraagt. Die staan in de logbestanden van de server en in uw sessie op de website. Wij gebruiken ze niet om u te volgen of een profiel van u te maken.</p>

            <h2>Cookies</h2>
            <p>Deze website plaatst alleen functionele cookies die nodig zijn om de site te laten werken:</p>
            <ul>
                <li><strong>Sessiecookie</strong>: onthoudt tijdens uw bezoek bijvoorbeeld dat u een melding al heeft gezien. De sessie verloopt na {{ config('session.lifetime') >= 60 && config('session.lifetime') % 60 === 0 ? (config('session.lifetime') / 60).' uur' : config('session.lifetime').' minuten' }} zonder activiteit.</li>
                <li><strong>XSRF-TOKEN</strong>: beschermt formulieren tegen misbruik.</li>
            </ul>
            <p>Wij gebruiken geen analyse-, advertentie- of trackingcookies en geen social-mediaplugins. Daarom vragen wij ook geen toestemming voor cookies.</p>

            <h2>Links naar andere diensten</h2>
            <p>Op deze website staan links naar diensten van anderen, zoals hieronder. Pas als u op zo'n link klikt, gaat u naar hun website en geldt hun eigen privacyverklaring.</p>
            <ul>
                <li>Plan-IT, voor het online maken van een afspraak;</li>
                <li>Taggle, voor ons volledige occasion-aanbod;</li>
                <li>Google Maps, voor het plannen van een route;</li>
                <li>Facebook, voor onze Facebook-pagina.</li>
            </ul>

            <h2>Als u contact met ons opneemt</h2>
            <p>Belt of mailt u ons, dan gebruiken wij de gegevens die u zelf geeft, zoals uw naam, telefoonnummer, e-mailadres en gegevens over uw auto, om uw vraag te beantwoorden of uw afspraak te regelen. Wij bewaren deze gegevens niet langer dan nodig is voor dat doel of dan de wet voorschrijft.</p>

            <h2>Delen met anderen</h2>
            <p>Wij verkopen uw gegevens niet. Wij delen ze alleen met partijen die ons helpen de website of onze dienstverlening te leveren, zoals onze hostingpartij, of als de wet ons daartoe verplicht.</p>

            <h2>Beveiliging</h2>
            <p>Wij nemen passende maatregelen om uw gegevens te beschermen tegen verlies en onbevoegd gebruik. De website werkt via een beveiligde verbinding (https).</p>

            <h2>Uw rechten</h2>
            <p>U mag uw gegevens inzien, laten verbeteren of laten verwijderen. U kunt ook bezwaar maken tegen het gebruik ervan of vragen om het gebruik te beperken. Stuur daarvoor een e-mail naar <a href="mailto:{{ $bedrijf->email() }}">{{ $bedrijf->email() }}</a>. Wij reageren binnen vier weken.</p>
            <p>Bent u niet tevreden over hoe wij met uw gegevens omgaan? Laat het ons weten. U kunt ook een klacht indienen bij de <a href="https://www.autoriteitpersoonsgegevens.nl" target="_blank" rel="noopener">Autoriteit Persoonsgegevens</a>.</p>

            <h2>Wijzigingen</h2>
            <p>Wij kunnen deze privacyverklaring aanpassen. De datum bovenaan laat zien wanneer dat voor het laatst is gebeurd.</p>
        </article>
    </main>

    @include('layouts.footer')
</body>
</html>
