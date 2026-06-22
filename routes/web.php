<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\SearchController;



Route::get('/', [LandingController::class, 'home'])
    ->middleware('track.visitor')
    ->name('home');


Route::prefix('guest')->middleware('track.visitor')->group(function () {

    Route::get('/visidanmisi', [LandingController::class, 'showVisi'])->name('guest.visimisi');
    Route::get('/struktur-organisasi', [LandingController::class, 'showStruktur'])->name('guest.strukturorganisasi');
    Route::get('/peta-wilayah-kerja', [LandingController::class, 'showPeta'])->name('guest.petawilayahkerja');

    // Route untuk Berita Balai & Arboretum
    Route::get('/arboretum', [NewsController::class, 'aboretumindex'])->name('guest.arboretum');
    Route::get('/arboretum/{id}', [NewsController::class, 'showaboretum'])->name('guest.arboretum.show');

    // Rute Daftar Berita Balai
    Route::get('/berita-balai', [NewsController::class, 'balaiindex'])->name('guest.beritabalai');
    Route::get('/berita-balai/{id}', [NewsController::class, 'showberitabalai'])->name('guest.beritabalai.show');

    // Galeri video dan foto
    Route::get('galeri-foto', [GalleryController::class, 'gallerypic'])->name('guest.galerifoto');
    Route::get('/galeri-foto/{id}', [GalleryController::class, 'show'])->name('guest.galerifoto.show');
    Route::get('/galeri-video', [VideoController::class, 'galerividio'])->name('guest.galerivideo');

    // Rute untuk menampilkan list semua berita
    Route::get('/berita-selengkapnya', [NewsController::class, 'showallnews'])->name('guest.news.show');

    Route::get('/detail-berita/{id}', [NewsController::class, 'showdetail'])->name('guest.news.detail');

    // Layanan & Informasi
    Route::get('/layananprosedure', [InformasiController::class, 'showprosedure'])->name('user.layanan.prosedurpelayanan');
    Route::get('/daftarinformasipublik', [InformasiController::class, 'daftarinfromasi'])->name('user.layanan.daftarinformasi');
    Route::get('/permohonaninformasi', [InformasiController::class, 'showpermohonaninformasi'])->name('user.layanan.permohonaninformasi');
    Route::post('/permohonaninformasi', [InformasiController::class, 'store'])->name('admin.information.store');
    Route::get('/survey', [InformasiController::class, 'showsurvey'])->name('user.layanan.survey');

    Route::get('/stats', [VisitorController::class, 'getStats']);

    Route::get('/search', [SearchController::class, 'index'])->name('search');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'dashboardindex'])->name('admin.dashboard');

    Route::get('/management', [LandingController::class, 'index'])->name('admin.management');
    Route::get('/management/konten', [LandingController::class, 'adminIndex'])->name('management.konten');
    Route::put('/gratifikasi/update', [LandingController::class, 'updateGratifikasi'])->name('gratifikasi.update');
    Route::post('/management/banner', [LandingController::class, 'storeBanner'])->name('admin.banner.store');
    Route::delete('/management/banner/{id}', [LandingController::class, 'destroyBanner'])->name('admin.banner.destroy');
    Route::put('/management/about', [LandingController::class, 'updateAbout'])->name('admin.about.update');
    Route::post('/management/socials', [LandingController::class, 'store'])->name('socials.store');
    Route::delete('/management/socials/{id}', [LandingController::class, 'destroy'])->name('admin.social.destroy');

    Route::controller(NewsController::class)->group(function () {
        Route::get('/berita', 'index')->name('admin.publication.news');
        Route::post('/berita/simpan', 'store')->name('admin.publication.news.store');
        Route::get('/berita/{id}/edit', 'edit')->name('admin.publication.news.edit');
        Route::put('/berita/{id}', 'update')->name('admin.publication.news.update');
        Route::delete('/berita/{id}', 'destroy')->name('admin.publication.news.destroy');
    });

    Route::controller(GalleryController::class)->group(function () {
        Route::get('/publikasi/addpicture', 'index')->name('admin.publication.addpicture');
        Route::post('/publikasi/addpicture/store', 'store')->name('admin.gallery.store');
        Route::put('/publikasi/addpicture/{id}', 'update')->name('admin.gallery.update');
        Route::delete('/publikasi/addpicture/{id}', 'destroy')->name('admin.gallery.destroy');
    });

    Route::controller(VideoController::class)->group(function () {
        Route::get('/publikasi/addvideo', 'index')->name('admin.publication.addvideo');
        Route::post('/publikasi/addvideo', 'store')->name('admin.publication.storevideo');
        Route::put('/publikasi/addvideo/{id}', 'update')->name('admin.publication.video.update');
        Route::delete('/publikasi/addvideo/{id}', 'destroy')->name('admin.publication.video.destroy');
    });

    Route::controller(FileController::class)->group(function () {
        Route::get('/filedownload', 'index')->name('admin.layanan.filedownload');
        Route::post('/filedownload-request', 'store')->name('admin.file.store');
        Route::put('/filedownload/{id}', 'update')->name('admin.file.update');
        Route::delete('/filedownload-request/{id}', 'destroy')->name('admin.file.destroy');
    });

    Route::controller(InformasiController::class)->group(function () {
        Route::get('/permohonan-informasi-publik', 'index')->name('admin.layanan.informasipublik');
        Route::put('/information/{id}', 'update')->name('information.update');
        Route::delete('/information-informasi-publik/{id}', 'destroy')->name('admin.information.destroy');
    });

    Route::middleware(['role:2'])->group(function () {
        Route::get('/super-dashboard', function () {
            return view('admin.dashboard.content');
        })->name('superadmin.dashboard');

        Route::get('/management/user', [LandingController::class, 'userManagement'])->name('admin.management.user');
        Route::post('/user/store', [LandingController::class, 'storeUser'])->name('admin.user.store');
        Route::put('/user/{id}', [LandingController::class, 'updateUser'])->name('admin.user.update');
        Route::delete('/user/{id}', [LandingController::class, 'userdestroy'])->name('admin.user.destroy');
    });

    Route::middleware(['role:1'])->group(function () {
        Route::get('/profile', function () {
            return view('admin.dashboard.content');
        })->name('admin.profile');
    });
});
