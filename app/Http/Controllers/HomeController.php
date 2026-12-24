<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $heroBanner = Banner::where('type', 'hero')->where('is_active', true)->orderBy('order')->first();
        $promoBanners = Banner::where('type', 'promo')->where('is_active', true)->orderBy('order')->take(2)->get();
        
        $categories = Category::withCount('products')->get();

        // 3 Produk Trending untuk Dark Container
        $trendingProducts = Product::with('category')
            ->where('is_active', true)
            ->where('is_trending', true)
            ->take(3)
            ->get();

        // Jika kurang dari 3, ambil dari rating tertinggi
        if ($trendingProducts->count() < 3) {
            $trendingProducts = Product::with('category')
                ->where('is_active', true)
                ->orderByDesc('rating')
                ->take(3)
                ->get();
        }

        // 8 Produk untuk Section Our Products
        $allProducts = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $bestsellerProducts = Product::with('category')
            ->where('is_active', true)
            ->where('is_bestseller', true)
            ->take(8)
            ->get();

        $discountProducts = Product::with('category')
            ->where('is_active', true)
            ->whereNotNull('discount_price')
            ->whereColumn('discount_price', '<', 'price')
            ->take(8)
            ->get();

        $testimonials = Testimonial::where('is_active', true)->take(3)->get();
        $latestBlogs = Blog::where('is_published', true)->latest()->take(3)->get();

        return view('home', compact(
            'heroBanner',
            'promoBanners',
            'categories',
            'trendingProducts',
            'allProducts',
            'bestsellerProducts',
            'discountProducts',
            'testimonials',
            'latestBlogs'
        ));
    }

    public function promo()
    {
        $banners = Banner::where('is_active', true)->orderBy('order')->get();
        $discountProducts = Product::with('category')
            ->where('is_active', true)
            ->whereNotNull('discount_price')
            ->whereColumn('discount_price', '<', 'price')
            ->paginate(12);

        return view('pages.promo', compact('banners', 'discountProducts'));
    }

    public function about()
    {
        $testimonials = Testimonial::where('is_active', true)->get();
        return view('pages.about', compact('testimonials'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}

