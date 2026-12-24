@extends('layouts.admin')

@section('title', 'Dashboard Pemasaran & Operasional')
@section('page_title', 'Dashboard Pemasaran Digital')

@section('content')

<!-- Welcome Banner -->
<div class="mb-8 p-6 rounded-3xl bg-gradient-to-r from-[#2B2D42] via-slate-800 to-[#1E202B] text-white shadow-lg flex flex-col md:flex-row items-center justify-between gap-6">
    <div class="space-y-2">
        <span class="px-3 py-1 bg-[#38BDF8] text-slate-900 text-[10px] font-extrabold uppercase tracking-widest rounded-full">
            Online Commerce Overview
        </span>
        <h2 class="text-2xl font-bold font-serif">Selamat Datang di Panel Toko, Nisa!</h2>
        <p class="text-xs text-slate-300 max-w-xl">
            Pantau efektivitas pemasaran digital butik Anda melalui jumlah tayangan produk dan konversi klik calon pelanggan ke WhatsApp secara realtime.
        </p>
    </div>

    <div class="flex items-center gap-3">
        <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Produk Baru</span>
        </a>
    </div>
</div>

<!-- 4 Key Marketing Statistics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <!-- Card 1: Total Produk -->
    <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center justify-between hover:shadow-md transition">
        <div>
            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Total Produk</span>
            <span class="text-3xl font-extrabold text-slate-900 mt-1 block">{{ $stats['total_products'] }}</span>
            <span class="text-[11px] text-slate-500 mt-0.5 block">Di {{ $stats['total_categories'] }} Kategori Busana</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-sky-50 text-[#0284C7] flex items-center justify-center text-xl">
            <i class="fa-solid fa-vest-patches"></i>
        </div>
    </div>

    <!-- Card 2: Produk Promo -->
    <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center justify-between hover:shadow-md transition">
        <div>
            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Produk Promo</span>
            <span class="text-3xl font-extrabold text-rose-600 mt-1 block">{{ $stats['total_promo'] }}</span>
            <span class="text-[11px] text-rose-500 mt-0.5 block">Sedang Diskon Spesial</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center text-xl">
            <i class="fa-solid fa-percent"></i>
        </div>
    </div>

    <!-- Card 3: Total Views Produk -->
    <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center justify-between hover:shadow-md transition">
        <div>
            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Total Views Produk</span>
            <span class="text-3xl font-extrabold text-purple-600 mt-1 block">{{ number_format($stats['total_views'], 0, ',', '.') }}</span>
            <span class="text-[11px] text-purple-500 mt-0.5 block">Kunjungan Halaman</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
            <i class="fa-regular fa-eye"></i>
        </div>
    </div>

    <!-- Card 4: Total Klik WhatsApp (Leads) -->
    <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center justify-between hover:shadow-md transition">
        <div>
            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Total Leads WA</span>
            <span class="text-3xl font-extrabold text-emerald-600 mt-1 block">{{ $stats['total_leads'] }}</span>
            <span class="text-[11px] text-emerald-600 font-semibold mt-0.5 block">Calon Pembeli Masuk</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
            <i class="fa-brands fa-whatsapp"></i>
        </div>
    </div>

</div>

<!-- Middle Section: Table of Most Popular Products & Categories Breakdown -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">
    
    <!-- Left: Tabel Performa Produk Paling Diminati (8 cols) -->
    <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-serif text-lg font-bold text-slate-900">Performa Produk Paling Diminati</h3>
                <p class="text-xs text-slate-400">Peringkat berdasarkan jumlah klik pesanan WhatsApp dan jumlah tayangan</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-[#0284C7] hover:underline">
                Kelola Semua Produk →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider border-y border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Nama Produk</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Harga Promo</th>
                        <th class="py-3 px-4 text-center">Tayangan</th>
                        <th class="py-3 px-4 text-center">Leads WA</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($popularProducts as $prod)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" 
                                         class="w-10 h-10 rounded-lg object-cover"
                                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';">
                                    <a href="{{ route('admin.products.edit', $prod->id) }}" class="font-bold text-slate-800 hover:text-[#0284C7] truncate max-w-[180px]">
                                        {{ $prod->name }}
                                    </a>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-slate-500">
                                {{ $prod->category ? $prod->category->name : '-' }}
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-900">
                                {{ $prod->formatted_discount_price }}
                            </td>
                            <td class="py-3 px-4 text-center font-semibold text-slate-600">
                                {{ $prod->views_count }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[11px]">
                                    {{ $prod->wa_clicks_count }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($prod->is_bestseller)
                                    <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">Bestseller</span>
                                @elseif($prod->is_trending)
                                    <span class="px-2 py-0.5 rounded bg-sky-100 text-[#0284C7] text-[10px] font-bold">Trending</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px]">Reguler</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-slate-400">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right: Kategori Statistik & Quick Shortcut (4 cols) -->
    <div class="lg:col-span-4 space-y-6">
        
        <!-- Category Breakdown Card -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-serif text-base font-bold text-slate-900">Sebaran Kategori Busana</h3>
            <div class="space-y-3">
                @foreach($categoriesStats as $cat)
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-semibold text-slate-700">{{ $cat->name }}</span>
                            <span class="font-bold text-[#0284C7]">{{ $cat->products_count }} Produk</span>
                        </div>
                        @php
                            $pct = $stats['total_products'] > 0 ? ($cat->products_count / $stats['total_products']) * 100 : 0;
                        @endphp
                        <div class="w-full bg-slate-100 rounded-full h-2">
                            <div class="bg-[#38BDF8] h-2 rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Quick Content Actions -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="font-serif text-base font-bold text-slate-900">Aksi Cepat Konten</h3>
            <div class="grid grid-cols-2 gap-2 text-xs">
                <a href="{{ route('admin.banners.create') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-sky-50 hover:text-[#0284C7] font-semibold border border-slate-100 transition text-center block">
                    <i class="fa-regular fa-image mb-1 text-base block text-[#38BDF8]"></i>
                    + Banner Promo
                </a>
                <a href="{{ route('admin.blogs.create') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-sky-50 hover:text-[#0284C7] font-semibold border border-slate-100 transition text-center block">
                    <i class="fa-solid fa-pen-nib mb-1 text-base block text-purple-400"></i>
                    + Artikel Blog
                </a>
                <a href="{{ route('admin.testimonials.create') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-sky-50 hover:text-[#0284C7] font-semibold border border-slate-100 transition text-center block">
                    <i class="fa-regular fa-comment mb-1 text-base block text-amber-400"></i>
                    + Testimoni
                </a>
                <a href="{{ route('admin.categories.create') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-sky-50 hover:text-[#0284C7] font-semibold border border-slate-100 transition text-center block">
                    <i class="fa-solid fa-tags mb-1 text-base block text-emerald-400"></i>
                    + Kategori
                </a>
            </div>
        </div>

    </div>

</div>

<!-- Bottom Section: Aktivitas Leads WhatsApp Terbaru -->
<div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-brands fa-whatsapp text-emerald-500"></i>
                <span>Aktivitas Leads WhatsApp Terbaru</span>
            </h3>
            <p class="text-xs text-slate-400">Daftar calon pelanggan yang menekan tombol pemesanan WhatsApp</p>
        </div>
        <a href="{{ route('admin.wa-leads') }}" class="text-xs font-bold text-emerald-600 hover:underline">
            Lihat Semua Leads ({{ $stats['total_leads'] }}) →
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider border-y border-slate-100">
                <tr>
                    <th class="py-3 px-4">Waktu</th>
                    <th class="py-3 px-4">Nama Pelanggan</th>
                    <th class="py-3 px-4">Produk Ditanyakan</th>
                    <th class="py-3 px-4 text-center">Ukuran & Qty</th>
                    <th class="py-3 px-4">Catatan</th>
                    <th class="py-3 px-4 text-center">Aksi Hubungi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentLeads as $lead)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3 px-4 text-slate-400 whitespace-nowrap">
                            {{ $lead->created_at->diffForHumans() }}
                        </td>
                        <td class="py-3 px-4 font-bold text-slate-900">
                            {{ $lead->customer_name }}
                        </td>
                        <td class="py-3 px-4">
                            @if($lead->product)
                                <a href="{{ route('products.show', $lead->product->slug) }}" target="_blank" class="font-medium text-[#0284C7] hover:underline">
                                    {{ $lead->product->name }}
                                </a>
                            @else
                                <span class="text-slate-400 italic">-</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded bg-slate-100 font-bold text-slate-700">{{ $lead->selected_size }}</span>
                            <span class="text-slate-400 ml-1">({{ $lead->quantity }} pcs)</span>
                        </td>
                        <td class="py-3 px-4 text-slate-600 max-w-xs truncate">
                            {{ $lead->notes ?: '-' }}
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($lead->product)
                                <a href="{{ route('products.wa-click', $lead->product->id) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-500 hover:text-white rounded-full font-bold transition">
                                    <i class="fa-brands fa-whatsapp"></i> Chat
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-slate-400">Belum ada leads WhatsApp yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

