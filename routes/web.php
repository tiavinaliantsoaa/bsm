<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\JobOfferController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\RecrutementController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', HomeController::class)->name('home');

// Company
Route::get('/a-propos', AboutController::class)->name('about');
Route::redirect('/bsm-services', '/a-propos', 301);

// Services (index + individual service pages)
Route::get('/nos-prestations', [ServiceController::class, 'index'])->name('services.index');
Route::redirect('/nos-prestations/marketing', '/nos-prestations/web-marketing', 301);
Route::get('/nos-prestations/{slug}', [ServiceController::class, 'show'])->name('services.show')->where('slug', '[a-z0-9\-]+');

// Recrutement (replaces the former blog)
Route::get('/recrutement', RecrutementController::class)->name('recrutement');
Route::redirect('/blog', '/recrutement', 301);
Route::redirect('/blog/{slug}', '/recrutement', 301)->where('slug', '[a-z0-9\-]+');

// Contact (GET + POST)
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// Legal
Route::get('/mentions-legales', [LegalController::class, 'mentions'])->name('legal.mentions');
Route::get('/plan-du-site', [LegalController::class, 'sitemap'])->name('legal.sitemap');

// XML sitemap for search engines
Route::get('/sitemap.xml', SitemapController::class);

// Back-office (job offers + admin accounts)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/connexion', [AuthController::class, 'show'])->name('login');
        Route::post('/connexion', [AuthController::class, 'login'])
            ->middleware('throttle:admin-login')
            ->name('login.attempt');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::redirect('/', '/admin/offres')->name('home');
        Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

        Route::get('/offres', [JobOfferController::class, 'index'])->name('jobs.index');
        Route::get('/offres/nouvelle', [JobOfferController::class, 'create'])->name('jobs.create');
        Route::post('/offres', [JobOfferController::class, 'store'])->name('jobs.store');
        Route::get('/offres/{id}/modifier', [JobOfferController::class, 'edit'])->whereNumber('id')->name('jobs.edit');
        Route::put('/offres/{id}', [JobOfferController::class, 'update'])->whereNumber('id')->name('jobs.update');
        Route::patch('/offres/{id}/publication', [JobOfferController::class, 'toggle'])->whereNumber('id')->name('jobs.toggle');
        Route::delete('/offres/{id}', [JobOfferController::class, 'destroy'])->whereNumber('id')->name('jobs.destroy');

        Route::get('/administrateurs', [AdminUserController::class, 'index'])->name('admins.index');
        Route::get('/administrateurs/nouveau', [AdminUserController::class, 'create'])->name('admins.create');
        Route::post('/administrateurs', [AdminUserController::class, 'store'])->name('admins.store');
        Route::delete('/administrateurs/{id}', [AdminUserController::class, 'destroy'])->whereNumber('id')->name('admins.destroy');

        Route::get('/mot-de-passe', [AdminUserController::class, 'editPassword'])->name('password.edit');
        Route::put('/mot-de-passe', [AdminUserController::class, 'updatePassword'])->name('password.update');
    });
});
