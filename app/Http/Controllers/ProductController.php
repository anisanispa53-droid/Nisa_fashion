<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\WaClick;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        // Filter Search
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter Kategori
        $activeCategory = null;
        if ($request->filled('kategori')) {
            $catSlug = $request->kategori;
            $activeCategory = Category::where('slug', $catSlug)->first();
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        // Filter Diskon
        if ($request->boolean('diskon')) {
            $query->whereNotNull('discount_price')
                  ->whereColumn('discount_price', '<', 'price');
        }

        // Filter Trending / Bestseller
        if ($request->boolean('trending')) {
            $query->where('is_trending', true);
        }
        if ($request->boolean('bestseller')) {
            $query->where('is_bestseller', true);
        }

        // Filter Rentang Harga
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->max_price);
        }

        // Sorting
        $sort = $request->get('sort', 'terbaru');
        switch ($sort) {
            case 'termurah':
                $query->orderByRaw('COALESCE(discount_price, price) ASC');
                break;
            case 'termahal':
                $query->orderByRaw('COALESCE(discount_price, price) DESC');
                break;
            case 'terlaris':
                $query->orderByDesc('is_bestseller')->orderByDesc('wa_clicks_count');
                break;
            case 'rating':
                $query->orderByDesc('rating');
                break;
            case 'terpopuler':
                $query->orderByDesc('views_count');
                break;
            case 'terbaru':
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->get();

        return view('products.index', compact('products', 'categories', 'activeCategory', 'sort'));
    }

    public function show($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();

        // Increment total views
        $product->increment('views_count');

        // Produk Terkait (kategori serupa)
        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function waClick(Request $request, $id)
    {
        $product = Product::with('category')->findOrFail($id);

        $customerName = $request->input('customer_name');
        if (empty($customerName) && Auth::check()) {
            $customerName = Auth::user()->name;
        }
        if (empty($customerName)) {
            $customerName = 'Pelanggan Nisa Fashion';
        }

        $selectedSize = $request->input('size', $product->sizes_array[0] ?? 'All Size');
        $quantity = max(1, (int) $request->input('quantity', 1));
        $notes = $request->input('notes');

        // Simpan data lead klik WhatsApp ke database
        WaClick::create([
            'product_id' => $product->id,
            'customer_name' => $customerName,
            'selected_size' => $selectedSize,
            'quantity' => $quantity,
            'notes' => $notes,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Increment count di tabel produk
        $product->increment('wa_clicks_count');

        // Format pesan WhatsApp
        $effectivePrice = $product->formatted_discount_price;
        $waNumber = env('WHATSAPP_NUMBER', '6281234567890');
        // Bersihkan karakter non digit dari no WA
        $cleanWaNumber = preg_replace('/[^0-9]/', '', $waNumber);

        $message = "Halo Nisa Fashion (Mbak Nisa),\n";
        $message .= "Saya *{$customerName}* tertarik dan ingin memesan produk berikut:\n\n";
        $message .= "👗 *Produk:* {$product->name}\n";
        $message .= "📂 *Kategori:* " . ($product->category ? $product->category->name : 'Pakaian Wanita') . "\n";
        $message .= "📏 *Pilihan Ukuran:* {$selectedSize}\n";
        $message .= "🔢 *Jumlah:* {$quantity} pcs\n";
        $message .= "💰 *Harga Satuan:* {$effectivePrice}\n";
        $totalEstimate = 'Rp ' . number_format($product->effective_price * $quantity, 0, ',', '.');
        $message .= "💵 *Total Estimasi:* {$totalEstimate}\n";

        if (!empty($notes)) {
            $message .= "📝 *Catatan Khusus:* {$notes}\n";
        }

        $message .= "\n🔗 Link Produk: " . route('products.show', $product->slug) . "\n\n";
        $message .= "Mohon konfirmasi ketersediaan stok & cara pembayarannya. Terima kasih banyak!";

        $waUrl = "https://wa.me/{$cleanWaNumber}?text=" . rawurlencode($message);

        return redirect()->away($waUrl);
    }
}

