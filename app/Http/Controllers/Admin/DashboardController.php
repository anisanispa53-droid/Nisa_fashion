<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\WaClick;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalPromoProducts = Product::whereNotNull('discount_price')
            ->whereColumn('discount_price', '<', 'price')
            ->count();
        $totalViews = Product::sum('views_count');
        $totalWaClicks = WaClick::count();

        // 5 Produk Paling Diminati (Berdasarkan jumlah klik WA & Views)
        $popularProducts = Product::with('category')
            ->orderByDesc('wa_clicks_count')
            ->orderByDesc('views_count')
            ->take(6)
            ->get();

        // 8 Riwayat Leads WhatsApp Terbaru
        $recentLeads = WaClick::with('product')
            ->latest()
            ->take(8)
            ->get();

        // Kategori breakdown
        $categoriesStats = Category::withCount('products')->get();

        $stats = [
            'total_products' => $totalProducts,
            'total_promo' => $totalPromoProducts,
            'total_views' => $totalViews,
            'total_leads' => $totalWaClicks,
            'total_categories' => Category::count(),
            'total_blogs' => Blog::count(),
            'total_testimonials' => Testimonial::count(),
            'total_banners' => Banner::count(),
        ];

        return view('admin.dashboard', compact('stats', 'popularProducts', 'recentLeads', 'categoriesStats'));
    }

    public function waLeads(Request $request)
    {
        $query = WaClick::with('product.category');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($p) use ($search) {
                      $p->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $leads = $query->latest()->paginate(15)->withQueryString();

        return view('admin.wa-leads.index', compact('leads'));
    }

    public function destroyWaLead($id)
    {
        $lead = WaClick::findOrFail($id);
        $lead->delete();

        return back()->with('success', 'Data interaksi WhatsApp berhasil dihapus.');
    }
}

