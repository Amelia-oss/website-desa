<?php

use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\OfficialController;
use App\Http\Controllers\Admin\PotentialController;
use App\Http\Controllers\Admin\StatisticController;
use App\Http\Controllers\Admin\VillageProfileController;
use App\Http\Controllers\AgendaController as PublicAgendaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BeritaController as PublicBeritaController;
use App\Http\Controllers\ContactController as PublicContactController;
use App\Http\Controllers\GalleryController as PublicGalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfficialController as PublicOfficialController;
use App\Http\Controllers\PotentialController as PublicPotentialController;
use App\Http\Controllers\ProfileController as PublicProfileController;
use App\Http\Controllers\StatistikController as PublicStatistikController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profil', [PublicProfileController::class, 'index'])->name('profil');
Route::get('/struktur', [PublicOfficialController::class, 'index'])->name('struktur');
Route::get('/statistik', [PublicStatistikController::class, 'index'])->name('statistik');
Route::get('/potensi', [PublicPotentialController::class, 'index'])->name('potensi');
Route::get('/agenda', [PublicAgendaController::class, 'index'])->name('agenda');
Route::get('/berita', [PublicBeritaController::class, 'index'])->name('berita');
Route::get('/berita/{slug}', [PublicBeritaController::class, 'detail'])->name('berita.detail');
Route::get('/galeri', [PublicGalleryController::class, 'index'])->name('galeri');
Route::get('/kontak', [PublicContactController::class, 'index'])->name('kontak');
Route::post('/kontak/kirim', [PublicContactController::class, 'kirim'])->name('kontak.kirim');

Route::prefix('auth')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('auth.login.form');
    Route::post('/login', [LoginController::class, 'login'])->name('auth.login');
    Route::post('/logout', [LoginController::class, 'logout'])->name('auth.logout');
});

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/profil', [VillageProfileController::class, 'edit'])->name('admin.profil');
    Route::post('/profil', [VillageProfileController::class, 'update'])->name('admin.profil.update');

    Route::resource('/officials', OfficialController::class)->names('admin.officials');
    Route::resource('/statistics', StatisticController::class)->names('admin.statistics');
    Route::resource('/potentials', PotentialController::class)->names('admin.potentials');
    Route::resource('/agendas', AgendaController::class)->names('admin.agendas');
    Route::resource('/berita', BeritaController::class)->names('admin.berita');
    Route::resource('/galleries', GalleryController::class)->names('admin.galleries');

    Route::get('/contacts', [ContactController::class, 'index'])->name('admin.contacts.index');
    Route::post('/contacts/{contact}/read', [ContactController::class, 'markRead'])->name('admin.contacts.markread');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('admin.contacts.destroy');
});
