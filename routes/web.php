<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Support\ServiceLink;
use Illuminate\Support\Facades\Route;

// Services hosted by a sister company: send old links to their website.
foreach (config('lifopu.external_services') as $slug => $url) {
    Route::redirect("/services/$slug", $url);
}

// TEMPORARILY HIDDEN: Organizational structure (view kept in pages/about/structure.blade.php). Old links go to About
// for now (302, temporary). To bring it back: delete this redirect and add 'structure' back to the section lists
// here, in PageController and SeoController, the nav, the palette, and the advantage/future chapter links.
Route::redirect('/about/structure', '/about');

// REMOVED: Future plans (view kept in pages/about/future.blade.php). Old links go to About. To bring it back: delete this
// redirect, add 'future' back to the section lists here and in PageController and SeoController, and restore the
// nav, palette and advantage chapter links (marked REMOVED).
Route::redirect('/about/future', '/about');

// The logo chapter was replaced by Operations; keep old links working.
Route::permanentRedirect('/about/mark', '/about/operations');

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/about/{section}', 'aboutSection')
        ->whereIn('section', ['mission', 'operations', 'history', 'advantage'])
        ->name('about.section');
    Route::get('/services', 'services')->name('services');
    Route::get('/services/{service}', 'service')
        ->whereIn('service', ServiceLink::internal())
        ->name('services.show');
    Route::get('/sustainability-safety', 'sustainability')->name('sustainability');
    Route::get('/privacy-policy', 'privacy')->name('privacy');
});

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::get('/talk-to-our-team', [ContactController::class, 'team'])->name('team');
Route::post('/talk-to-our-team', [ContactController::class, 'store'])
    ->middleware('throttle:inquiries')
    ->name('team.store');

Route::get('/locale/{locale}', LocaleController::class)->name('locale');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
