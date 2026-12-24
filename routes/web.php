<?php

use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Platform Digital Commerce Nisa Fashion
|--------------------------------------------------------------------------
*/

// Front-Office Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::match(['GET', 'POST'], '/produk/{id}/wa-click', [ProductController::class, 'waClick'])->name('products.wa-click');
Route::get('/promo', [HomeController::class, 'promo'])->name('promo');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');

// Blog Routes
Route::get('/blog', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blogs.show');

// Wishlist (Session-based, works without login)
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/toggle/{id}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::post('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
Route::post('/wishlist/clear', [WishlistController::class, 'clear'])->name('wishlist.clear');

// Authentication Routes (Manual Session / Auth::attempt)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Customer Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profil/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/riwayat-minat', [ProfileController::class, 'interestHistory'])->name('profile.history');
});

// Admin Panel Routes (Owner Nisa, Protected by Admin Middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    
    // Dashboard & WhatsApp Leads
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/wa-leads', [AdminDashboardController::class, 'waLeads'])->name('wa-leads');
    Route::delete('/wa-leads/{id}', [AdminDashboardController::class, 'destroyWaLead'])->name('wa-leads.destroy');

    // CRUD Kategori
    Route::resource('categories', AdminCategoryController::class);

    // CRUD Produk
    Route::resource('products', AdminProductController::class);
    Route::post('/products/{id}/toggle-trending', [AdminProductController::class, 'toggleTrending'])->name('products.toggle-trending');
    Route::post('/products/{id}/toggle-bestseller', [AdminProductController::class, 'toggleBestseller'])->name('products.toggle-bestseller');

    // CRUD Banner Promosi
    Route::resource('banners', AdminBannerController::class);

    // CRUD Testimoni
    Route::resource('testimonials', AdminTestimonialController::class);

    // CRUD Blog Tips Fashion
    Route::resource('blogs', AdminBlogController::class);
});
