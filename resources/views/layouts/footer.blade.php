<div class="w-full h-auto">
    <div class="max-w-[1400px] mx-auto h-full py-[5rem] flex flex-col md:flex-row gap-12 px-[1.5rem]">
        <h2 class="text-4xl text-[#fff] font-bold mb-[1rem]">We laten graag onze klanten aan het woord.</h2>
        <div class="w-full flex flex-col md:flex-row gap-4">
            <div class="w-full md:w-1/3 bg-[#142533] rounded-xl p-[1.5rem]">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-10 h-10 rounded-full bg-[url(/assets/frits-leurs.jpg)] bg-cover bg-center"></div>
                    <div>
                        <h3 class="text-md text-[#fff] font-semibold">Frits Leurs</h3>
                        <div class="flex items-center gap-2 opacity-80">
                            <h3 class="text-sm text-[#fff] font-normal">5/5</h3>
                            <div class="flex items-center gap-1">
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="text-base text-[#fff] font-medium opacity-80 mb-3 italic">Vandaag een Suzuki Jimny gekocht. Vorige week afspraken met betrekking op wat kleine aandachtspunten gemaakt en deze zijn top uitgevoerd. Echt een no nonsens bedrijf met heel vriendelijk en kundige mensen die alles er aan doen om hun klanten tevreden te stellen.</p>
            </div>
            <div class="w-full md:w-1/3 bg-[#142533] rounded-xl p-[1.5rem]">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-10 h-10 rounded-full bg-[url(/assets/bastiaan.jpg)] bg-cover bg-center"></div>
                    <div>
                        <h3 class="text-md text-[#fff] font-semibold">Bastiaan</h3>
                        <div class="flex items-center gap-2 opacity-80">
                            <h3 class="text-sm text-[#fff] font-normal">5/5</h3>
                            <div class="flex items-center gap-1">
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="text-base text-[#fff] font-medium opacity-80 mb-3 italic">Onze auto maakte een schrapend geluid tijdens onze vakantie in Doesburg, wij zijn op zaterdagmiddag! hier te woord gestaan. Meneer ging een rondje rijden en wist het probleem te benoemen. Maandagmorgen konden we hier terecht. Maak je niet vaak mee zulke goede service. Zeer tevreden.</p>
            </div>
            <div class="w-full md:w-1/3 bg-[#142533] rounded-xl p-[1.5rem]">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-10 h-10 rounded-full bg-[url(/assets/richard-verkooy.jpg)] bg-cover bg-center"></div>
                    <div>
                        <h3 class="text-md text-[#fff] font-semibold">Richard Verkooy</h3>
                        <div class="flex items-center gap-2 opacity-80">
                            <h3 class="text-sm text-[#fff] font-normal">5/5</h3>
                            <div class="flex items-center gap-1">
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                                <i class="fa-solid fa-star fa-xs" style="color: #FFD43B;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="text-base text-[#fff] font-medium opacity-80 mb-3 italic">Super service! Begin januari auto gekocht die nu (mei) lekke koppakking kreeg. De auto werd na een kort telefoontje geheel gratis hersteld en ook meteen voorzien van een nieuwe distributieriem. Prettige ongedwongen en professionele sfeer. Absolute aanrader.</p>
            </div>
        </div>
    </div>
</div>
<div class="w-full h-auto bg-[#111f2b]">
    <div class="max-w-[1440px] h-auto mx-auto py-[4rem] lg:py-[5rem] px-[1.5rem] flex flex-col sm:flex-row sm:items-center gap-8 lg:gap-16" id="afspraak">
        <div class="flex-1 flex flex-col gap-[1rem]">
            <h2 class="text-3xl md:text-4xl text-white font-bold">Plan uw afspraak eenvoudig online.</h2>
            <p class="text-base text-white font-medium opacity-80 lg:max-w-[600px] w-full mb-4">Maak snel en gemakkelijk een afspraak via onze online planner. Wij staan klaar om u en uw auto de beste zorg te bieden.</p>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ $bedrijf->afspraakUrl() }}" target="_blank" rel="noopener" class="w-full sm:w-fit text-center px-[2rem] rounded-[3px] bg-blue-500 hover:bg-blue-600 transition duration-300 text-white font-semibold text-[15px] py-[0.75rem]">Afspraak inplannen</a>
                <a href="{{ $bedrijf->telefoonLink() }}" class="w-full sm:w-fit text-center px-[2rem] rounded-[3px] bg-white/10 hover:bg-white/20 transition duration-300 text-white font-semibold text-[15px] py-[0.75rem]"><i class="fa-solid fa-phone mr-2" aria-hidden="true"></i>Liever bellen? {{ $bedrijf->telefoon() }}</a>
            </div>
        </div>
        <figure class="skelet relative hidden sm:block w-[220px] lg:w-[280px] aspect-[4/5] rounded-xl overflow-hidden shrink-0">
            <img src="/assets/foto/stan-afspraak.jpg" alt="Stan Overbeek met de laptop, klaar om uw afspraak in te plannen" width="800" height="1000" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
            <figcaption class="absolute inset-x-0 bottom-0 z-[1] bg-linear-to-t from-[#0D1821]/90 to-transparent px-4 pt-10 pb-3 text-white text-sm font-semibold">Stan Overbeek</figcaption>
        </figure>
    </div>
</div>
<div class="w-full h-auto bg-[#0D1821]">
    <div class="max-w-[1440px] h-auto mx-auto py-[5rem] px-[1.5rem]">
        <div class="w-full flex flex-col lg:flex-row gap-[3rem] lg:gap-[6rem]">
            <div class="w-full lg:w-1/4 h-full flex flex-col gap-[1rem]">
                <img src="/assets/logo-overbeek.png" alt="Autobedrijf Overbeek" class="max-w-[200px]">
                <p class="text-white leading-[2] opacity-[80%] text-[15px]">Bij ons staat betrouwbaarheid, service en persoonlijk contact al drie generaties centraal. Van onderhoud en occasions tot tanken en verhuur. Wij houden u mobiel.</p>
                @if ($bedrijf->facebook())
                <a href="{{ $bedrijf->facebook() }}" target="_blank" rel="noopener" class="text-white hover:opacity-70 transition w-fit" aria-label="Facebook">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                </a>
                @endif
                <div class="flex items-center gap-3 mt-1">
                    <img src="/assets/bovag.png" alt="BOVAG" class="h-12">
                    <img src="/assets/rdw-erkend.jpg" alt="RDW Erkend" class="h-12">
                </div>
            </div>
            <div class="w-full lg:w-3/4 h-full flex flex-col lg:flex-row justify-end gap-[2rem] lg:gap-[4rem]">
                <div class="w-fit h-full flex flex-col gap-[1rem]">
                    <h3 class="text-[18px] font-semibold text-white">Navigatie</h3>
                    <ul class="flex flex-col gap-[0.5rem] opacity-[80%]">
                        <li><a href="/" class="text-[15px] text-white hover:underline">Home</a></li>
                        <li><a href="{{ $bedrijf->occasionsUrl() }}" target="_blank" rel="noopener" class="text-[15px] text-white hover:underline">Occasions</a></li>
                        <li><a href="{{ route('diensten.show', 'apk') }}" class="text-[15px] text-white hover:underline">APK &amp; werkplaats</a></li>
                        <li><a href="{{ route('tankstation') }}" class="text-[15px] text-white hover:underline">Tankstation</a></li>
                        <li><a href="{{ route('taxi-verhuur') }}" class="text-[15px] text-white hover:underline">Taxi &amp; verhuur</a></li>
                        <li><a href="{{ url('/over-ons') }}" class="text-[15px] text-white hover:underline">Over ons</a></li>
                        <li><a href="{{ route('contact') }}" class="text-[15px] text-white hover:underline">Contact</a></li>
                        <li><a href="{{ $bedrijf->afspraakUrl() }}" target="_blank" rel="noopener" class="text-[15px] text-white hover:underline">Afspraak maken</a></li>
                    </ul>
                </div>
                <div class="w-fit h-full flex flex-col gap-[1rem]">
                    <h3 class="text-[18px] font-semibold text-white">Openingstijden</h3>
                    <div class="flex flex-col gap-[1rem] opacity-[80%]">
                        @foreach (\App\Support\Bedrijfsgegevens::OPENINGSTIJDEN as $groep => $blok)
                            @continue(! $bedrijf->toonOpeningstijden($groep))
                            <ul class="flex flex-col gap-[0.5rem]">
                                <li class="text-[15px] text-white font-semibold">{{ $blok }}</li>
                                @foreach ($bedrijf->samenvatting($groep) as $regel)
                                    <li class="text-[15px] text-white">{{ $regel['dagen'] }}: {{ $regel['tijden'] }}</li>
                                @endforeach
                                @if ($bedrijf->opmerking($groep))
                                    <li class="text-[15px] text-white italic opacity-60">{{ $bedrijf->opmerking($groep) }}</li>
                                @endif
                            </ul>
                        @endforeach
                    </div>
                </div>
                <div class="w-fit h-full flex flex-col gap-[1rem]">
                    <h3 class="text-[18px] font-semibold text-white">Bedrijfsgegevens</h3>
                    <ul class="flex flex-col gap-[0.5rem] opacity-[80%]">
                        <li class="text-[15px] text-white font-semibold">Autobedrijf Overbeek</li>
                        <li class="text-[15px] text-white">{{ $bedrijf->straat() }}</li>
                        <li class="text-[15px] text-white mb-[0.5rem]">{{ $bedrijf->postcode() }} {{ $bedrijf->plaats() }}</li>
                        <li><a href="{{ $bedrijf->telefoonLink() }}" class="text-[15px] text-white hover:underline flex items-center gap-2"><i class="fa-solid fa-phone fa-xs"></i> {{ $bedrijf->telefoon() }}</a></li>
                        <li class="mb-[0.5rem]"><a href="mailto:{{ $bedrijf->email() }}" class="text-[15px] text-white hover:underline flex items-center gap-2"><i class="fa-solid fa-envelope fa-xs"></i> {{ $bedrijf->email() }}</a></li>
                        @if ($bedrijf->kvk())
                            <li class="text-[15px] text-white">KVK: {{ $bedrijf->kvk() }}</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
        <div class="w-full h-[1px] bg-white opacity-10 my-[2rem]"></div>
        <div class="w-full flex flex-wrap items-center justify-between gap-3">
            <p class="text-white text-[12px] font-semibold opacity-50">Een website in samenwerking met <a href="https://www.halfmanmedia.nl" target="_blank" rel="noopener">HalfmanMedia</a></p>
            <a href="{{ route('privacy') }}" class="text-white text-[12px] font-semibold opacity-50 hover:opacity-80 hover:underline">Privacyverklaring</a>
        </div>
    </div>
</div>

{{-- Zwevende belknop: altijd binnen handbereik, vooral op mobiel --}}
<a href="{{ $bedrijf->telefoonLink() }}" aria-label="Bel Autobedrijf Overbeek: {{ $bedrijf->telefoon() }}" title="Bel {{ $bedrijf->telefoon() }}"
   class="pulse fixed bottom-4 right-4 z-[400] flex h-14 w-14 md:h-16 md:w-16 items-center justify-center rounded-full text-white shadow-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
    <i class="fa-solid fa-phone text-xl md:text-2xl" aria-hidden="true"></i>
</a>

@unless ($zonderPopup ?? false)
    @include('layouts.stem-popup')
@endunless