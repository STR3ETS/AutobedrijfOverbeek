{{-- Stem op Stan popup (één keer per bezoek, zie AppServiceProvider) --}}
@if ($toonStemPopup)
<dialog id="stemPopup" aria-labelledby="stemPopupTitel"
  class="m-auto w-[calc(100%-2rem)] max-w-[440px] max-h-[calc(100dvh-2rem)] p-0 bg-white rounded-xl overflow-y-auto shadow-2xl backdrop:bg-[#0D1821]/75 backdrop:backdrop-blur-sm opacity-100 translate-y-0 starting:open:opacity-0 starting:open:translate-y-4 transition duration-300 motion-reduce:transition-none">
  <div class="bg-[#E53935] border-b-4 border-blue-500 px-5 py-4 flex items-start justify-between gap-4">
    <h2 id="stemPopupTitel" tabindex="-1" autofocus class="text-2xl sm:text-[28px] leading-tight text-white font-extrabold uppercase outline-none">Stem op Stan Overbeek!</h2>
    <form method="dialog">
      <button type="submit" class="shrink-0 w-9 h-9 -mr-1 rounded-full flex items-center justify-center text-white hover:bg-white/20 transition cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" aria-label="Sluiten">
        <i class="fa-solid fa-xmark fa-lg"></i>
      </button>
    </form>
  </div>

  <img src="/assets/foto/stem-op-stan.jpg" alt="Stan Overbeek in de werkplaats van Autobedrijf Overbeek" width="1000" height="667" class="w-full aspect-[3/2] max-h-[34dvh] object-cover object-[70%_40%]">

  <div class="p-5 sm:p-6">
    <div class="flex items-center gap-4 mb-5">
      <p class="flex-1 text-base text-[#0D1821]">Stemmen op Stan kan <strong>tot en met 20&nbsp;oktober</strong> via de publieksstemronde van ACTRONICS.</p>
      {{-- QR alleen op grotere schermen: op je eigen telefoonscherm kun je niet scannen --}}
      <figure class="shrink-0 hidden sm:flex flex-col items-center gap-1">
        <img src="/assets/qr-stem.svg" alt="QR-code naar de stempagina van ACTRONICS" class="w-24 h-24">
        <figcaption class="text-[11px] font-semibold uppercase tracking-wide text-[#0D1821]/60">Scan &amp; stem</figcaption>
      </figure>
    </div>
    {{-- knoppen blijven onderin zichtbaar als de popup op lage schermen moet scrollen --}}
    <div class="flex flex-col sm:flex-row gap-2 sticky bottom-0 bg-white -mx-5 px-5 sm:-mx-6 sm:px-6 py-3 -my-3">
      <a href="https://www.actronics.nl/stem" target="_blank" rel="noopener" data-stem-link class="flex-1 text-center px-6 rounded-[3px] bg-blue-500 hover:bg-blue-600 transition duration-300 text-white font-semibold text-[15px] py-3">
        Stem op Stan <i class="fa-solid fa-arrow-up-right-from-square fa-xs ml-1"></i><span class="sr-only"> (opent in een nieuw tabblad)</span>
      </a>
      <form method="dialog" class="contents">
        <button type="submit" class="px-6 rounded-[3px] bg-[#0D1821]/5 hover:bg-[#0D1821]/10 transition text-[#0D1821] font-semibold text-[15px] py-3 cursor-pointer">Misschien later</button>
      </form>
    </div>
    <div class="w-full h-[1px] bg-[#0D1821]/10 my-5 [@media(max-height:700px)]:hidden"></div>
    <img src="/assets/logo-overbeek-zwart.png" alt="Autobedrijf Overbeek" class="h-8 [@media(max-height:700px)]:hidden">
  </div>
</dialog>

<script>
  (function () {
    const $popup = document.getElementById('stemPopup');
    if (!$popup || typeof $popup.showModal !== 'function') return;

    // bij terug/vooruit laadt de browser de pagina soms uit de cache: dan niet nog een keer tonen
    const geforceerd = new URLSearchParams(location.search).has('stempopup');
    try { if (!geforceerd && sessionStorage.getItem('stemPopupGezien')) return; } catch (e) {}

    let vorigeOverflow = '';
    let drukOpAchtergrond = false;

    $popup.addEventListener('close', () => { document.body.style.overflow = vorigeOverflow; });
    // klik op de achtergrond sluit, maar niet als je tekst selecteert en buiten loslaat
    $popup.addEventListener('pointerdown', (e) => { drukOpAchtergrond = e.target === $popup; });
    $popup.addEventListener('click', (e) => { if (drukOpAchtergrond && e.target === $popup) $popup.close(); });
    // na klikken op stemmen mag de popup weg
    $popup.querySelector('[data-stem-link]')?.addEventListener('click', () => $popup.close());

    // kort wachten zodat de pagina eerst zichtbaar is
    setTimeout(() => {
      try { sessionStorage.setItem('stemPopupGezien', '1'); } catch (e) {}
      vorigeOverflow = document.body.style.overflow;
      $popup.showModal();
      document.body.style.overflow = 'hidden';
    }, 700);
  })();
</script>
@endif
