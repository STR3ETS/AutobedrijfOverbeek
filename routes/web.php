<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DienstenController;
use App\Http\Controllers\OccasionsController;
use App\Http\Controllers\PaginasController;
use App\Http\Controllers\SeoController;
use App\Support\Bedrijfsgegevens;
use App\Http\Controllers\Beheer;
use App\Models\Occasion;

Route::get('/', function () {
    $occasions = Occasion::zichtbaar()
        ->with('hoofdfoto')
        ->latest('gepubliceerd_op')
        ->limit(8)
        ->get();

    return view('welcome', compact('occasions'));
});
Route::get('/diensten/{slug}', [DienstenController::class, 'show'])->name('diensten.show');
Route::get('/over-ons',  [PaginasController::class, 'overOns']) ->name('overons');
Route::get('/tankstation', [PaginasController::class, 'tankstation'])->name('tankstation');
Route::get('/taxi-verhuur', [PaginasController::class, 'taxiVerhuur'])->name('taxi-verhuur');
Route::get('/contact', [PaginasController::class, 'contact'])->name('contact');
Route::get('/privacy', [PaginasController::class, 'privacy'])->name('privacy');
Route::get('/occasions', [OccasionsController::class, 'index'])->name('occasions.index');

// SEO (zonder sessie en cookies: crawlers hoeven geen sessie)
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap')->withoutMiddleware('web');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots')->withoutMiddleware('web');
// Oude Jimdo-pagina met de online planner: door naar de afspraaklink uit het beheer
Route::get('/online-agenda', fn (Bedrijfsgegevens $bedrijf) => redirect()->away($bedrijf->afspraakUrl()));
// Oude Jimdo-systeempagina's bestaan niet meer (410, met de Nederlandse foutpagina)
Route::any('/{oud}', fn () => abort(410))->where('oud', 'j/legal-guarantee|j/withdrawal|login');
Route::get('/occasions/{occasion}', [OccasionsController::class, 'show'])->name('occasions.show');

/*
 * Beheeromgeving
 */
Route::prefix('beheer')->name('beheer.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/inloggen', [Beheer\InlogController::class, 'create'])->name('inloggen');
        Route::post('/inloggen', [Beheer\InlogController::class, 'store'])->name('inloggen.verwerken');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/uitloggen', [Beheer\InlogController::class, 'destroy'])->name('uitloggen');

        Route::redirect('/', '/beheer/occasions')->name('dashboard');

        Route::get('/occasions', [Beheer\OccasionController::class, 'index'])->name('occasions.index');
        Route::get('/occasions/nieuw', [Beheer\OccasionController::class, 'create'])->name('occasions.create');
        Route::post('/occasions', [Beheer\OccasionController::class, 'store'])->name('occasions.store');
        Route::get('/occasions/{occasion}/bewerken', [Beheer\OccasionController::class, 'edit'])->name('occasions.edit');
        Route::put('/occasions/{occasion}', [Beheer\OccasionController::class, 'update'])->name('occasions.update');
        Route::patch('/occasions/{occasion}/status', [Beheer\OccasionController::class, 'status'])->name('occasions.status');
        Route::delete('/occasions/{occasion}', [Beheer\OccasionController::class, 'destroy'])->name('occasions.destroy');

        Route::post('/fotos', [Beheer\FotoController::class, 'store'])->name('fotos.store');
        Route::delete('/fotos/{foto}', [Beheer\FotoController::class, 'destroy'])->name('fotos.destroy');

        Route::get('/rdw/{kenteken}', Beheer\RdwController::class)->middleware('throttle:60,1')->name('rdw');

        Route::get('/bedrijfsgegevens', [Beheer\BedrijfsgegevensController::class, 'edit'])->name('bedrijfsgegevens.edit');
        Route::put('/bedrijfsgegevens', [Beheer\BedrijfsgegevensController::class, 'update'])->name('bedrijfsgegevens.update');

        Route::get('/gebruikers', [Beheer\GebruikerController::class, 'index'])->name('gebruikers.index');
        Route::post('/gebruikers', [Beheer\GebruikerController::class, 'store'])->name('gebruikers.store');
        Route::put('/gebruikers/{gebruiker}', [Beheer\GebruikerController::class, 'update'])->name('gebruikers.update');
        Route::delete('/gebruikers/{gebruiker}', [Beheer\GebruikerController::class, 'destroy'])->name('gebruikers.destroy');
    });
});
