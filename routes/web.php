<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\Admin\CompanyProfileController as AdminCompanyProfileController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\AuthController;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;

// Route Halaman Company Profile Mixue
Route::get('/', [CompanyProfileController::class, 'home'])->name('home');
Route::get('/about', [CompanyProfileController::class, 'about'])->name('about');
Route::get('/products', [CompanyProfileController::class, 'products'])->name('products');
Route::get('/contact', [CompanyProfileController::class, 'contact'])->name('contact');
Route::post('/contact', [CompanyProfileController::class, 'sendContact'])->name('contact.send');
Route::get('/developer', [CompanyProfileController::class, 'developer'])->name('developer');

// Route Autentikasi Admin
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route Halaman Admin (wajib login)
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', function () {
        $totalMenu = Product::count();
        $totalArtikel = Article::count();
        $totalProfil = CompanyProfile::count();
        $totalGaleri = Gallery::count();

        return view('admin.home', compact(
            'totalMenu',
            'totalArtikel',
            'totalProfil',
            'totalGaleri'
        ));
    })->name('admin_dashboard');

    Route::get('projects/export-pdf', [AdminProjectController::class, 'exportPdf'])->name('admin.projects.export-pdf');
    Route::resource('projects', AdminProjectController::class);
    Route::resource('articles', ArticleController::class);

    Route::get('company-profile', [AdminCompanyProfileController::class, 'index'])->name('admin.company-profile.index');
    Route::post('company-profile', [AdminCompanyProfileController::class, 'store'])->name('admin.company-profile.store');
    Route::put('company-profile/{id}', [AdminCompanyProfileController::class, 'update'])->name('admin.company-profile.update');
    Route::delete('company-profile/{id}', [AdminCompanyProfileController::class, 'destroy'])->name('admin.company-profile.destroy');

    Route::resource('galleries', GalleryController::class)->names('admin.galleries');
});