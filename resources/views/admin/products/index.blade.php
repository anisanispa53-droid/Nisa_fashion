@extends('layouts.admin')

@section('title', 'Katalog Produk Busana')
@section('page_title', 'Manajemen Produk Busana Wanita')

@section('content')

<div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    
    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Daftar Produk Busana</h3>
            <p class="text-xs text-slate-500">Kelola harga, diskon, stok, dan status promosi (trending & bestseller)</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Produk Busana</span>
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 bg-slate-50 rounded-2xl border border-slate-200">
        <div>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama busana..." 
                   class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:outline-none focus:border-[#38BDF8]">
        </div>
        <div>
            <select name="kategori" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:outline-none focus:border-[#38BDF8]">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('kategori') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-[#38BDF8] hover:text-slate-900 transition">
                Filter
            </button>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-slate-400 hover:text-slate-700">
                Reset
            </a>
        </div>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider border-y border-slate-100">
                <tr>
                    <th class="py-3.5 px-4">Foto Busana</th>
                    <th class="py-3.5 px-4">Nama Produk</th>
                    <th class="py-3.5 px-4">Kategori</th>
                    <th class="py-3.5 px-4">Harga Normal</th>
                    <th class="py-3.5 px-4">Harga Promo</th>
                    <th class="py-3.5 px-4 text-center">Ukuran</th>
                    <th class="py-3.5 px-4 text-center">Stok</th>
                    <th class="py-3.5 px-4 text-center">Highlight</th>
                    <th class="py-3.5 px-4 text-center">Leads WA</th>
                    <th class="py-3.5 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $prod)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3.5 px-4">
                            <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" 
                                 class="w-12 h-14 rounded-xl object-cover border border-slate-200 shadow-sm"
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';">
                        </td>
                        <td class="py-3.5 px-4">
                            <a href="{{ route('products.show', $prod->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-[#0284C7] block max-w-xs truncate">
                                {{ $prod->name }}
                            </a>
                            <span class="text-[10px] text-slate-400">Rating {{ $prod->rating }} ★ ({{ $prod->reviews_count }} ulasan)</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            {{ $prod->category ? $prod->category->name : '-' }}
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-500 {{ $prod->has_discount ? 'line-through' : '' }}">
                            {{ $prod->formatted_price }}
                        </td>
                        <td class="py-3.5 px-4">
                            @if($prod->has_discount)
                                <span class="font-bold text-[#0284C7]">{{ $prod->formatted_discount_price }}</span>
                                <span class="ml-1 text-[10px] text-rose-500 font-bold">(-{{ $prod->discount_percentage }}%)</span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <div class="flex flex-wrap justify-center gap-1">
                                @foreach($prod->sizes_array as $s)
                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-[10px] font-bold text-slate-600">{{ $s }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="font-bold {{ $prod->stock < 10 ? 'text-rose-500' : 'text-slate-700' }}">{{ $prod->stock }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1">
                                <!-- Quick Toggle Trending -->
                                <form action="{{ route('admin.products.toggle-trending', $prod->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold transition {{ $prod->is_trending ? 'bg-sky-100 text-[#0284C7]' : 'bg-slate-100 text-slate-400 hover:text-slate-600' }}" title="Toggle Trending">
                                        Trending
                                    </button>
                                </form>

                                <!-- Quick Toggle Bestseller -->
                                <form action="{{ route('admin.products.toggle-bestseller', $prod->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold transition {{ $prod->is_bestseller ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-400 hover:text-slate-600' }}" title="Toggle Bestseller">
                                        Best
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">
                                {{ $prod->wa_clicks_count }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('products.show', $prod->slug) }}" target="_blank" class="p-1.5 text-slate-400 hover:text-slate-700" title="Lihat Halaman Produk">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="p-1.5 text-[#0284C7] hover:bg-sky-50 rounded" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded" title="Hapus">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-8 text-slate-400">Belum ada produk yang cocok dengan pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $products->links() }}
    </div>

</div>

@endsection

