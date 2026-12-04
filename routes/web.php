<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CandidateController;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Service;

// Menu Publik
Route::get('/', function () {
    return view('home', [
        'profile'  => class_exists(CompanyProfile::class) ? CompanyProfile::first() : null,
        'services' => class_exists(Service::class) ? Service::latest()->take(6)->get() : collect(),
        'articles' => class_exists(Article::class) ? Article::latest()->take(6)->get() : collect(),
    ]);
})->name('home');

Route::get('/about', function () {
    return view('about', [
        'profile' => class_exists(CompanyProfile::class) ? CompanyProfile::first() : null,
    ]);
})->name('about');

Route::get('/services', function () {
    return view('services', [
        'services' => class_exists(Service::class) ? Service::latest()->get() : collect(),
    ]);
})->name('services');

Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');

// Login & Logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Panel Admin (/admin) - Pindah Halaman per Menu
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [CandidateController::class, 'index'])->name('dashboard');

    // Halaman Menu Kandidat & Galeri (Terpisah dari Dashboard)
    Route::get('/candidates', [CandidateController::class, 'candidatesIndex'])->name('candidates.index');
    Route::post('/candidates', [CandidateController::class, 'store'])->name('candidates.store');
    Route::put('/candidates/{candidate}', [CandidateController::class, 'update'])->name('candidates.update');
    Route::delete('/candidates/{candidate}', [CandidateController::class, 'destroy'])->name('candidates.destroy');
    Route::get('/candidates/export-pdf', [CandidateController::class, 'exportPdf'])->name('candidates.exportPdf');

    // Halaman Menu Artikel / Berita
    Route::get('/articles', [CandidateController::class, 'articlesIndex'])->name('articles.index');
    Route::post('/articles', [CandidateController::class, 'storeArticle'])->name('articles.store');
    Route::put('/articles/{article}', [CandidateController::class, 'updateArticle'])->name('articles.update');
    Route::delete('/articles/{article}', [CandidateController::class, 'destroyArticle'])->name('articles.destroy');

    // Halaman Menu Produk / Layanan
    Route::get('/services', [CandidateController::class, 'servicesIndex'])->name('services.index');
    Route::post('/services', [CandidateController::class, 'storeService'])->name('services.store');
    Route::put('/services/{service}', [CandidateController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [CandidateController::class, 'destroyService'])->name('services.destroy');

    // Halaman Menu Profil Perusahaan
    Route::get('/profile', [CandidateController::class, 'profileIndex'])->name('profile.index');
    Route::put('/profile', [CandidateController::class, 'updateProfile'])->name('profile.update');
});