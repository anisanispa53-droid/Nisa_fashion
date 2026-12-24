@extends('layouts.app')

@section('title', 'Katalog Busana Wanita - Nisa Fashion')

@section('content')

<!-- Header Breadcrumb & Title -->
<section class="bg-gradient-to-b from-sky-50/50 to-white py-8 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-xs text-slate-400 mb-2 gap-2 items-center">
            <a href="{{ route('home') }}" class="hover:text-[#0284C7]">Home</a>
            <span>/</span>
            <span class="text-slate-700 font-semibold">Katalog Produk</span>
            @if($activeCategory)
                <span>/</span>
                <span class="text-[#0284C7] font-bold">{{ $activeCategory->name }}</span>
            @endif
        </nav>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">
            {{ $activeCategory ? 'Koleksi ' . $activeCategory->name : 'Semua Koleksi Busana Wanita' }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Menampilkan {{ $products->total() }} pilihan busana anggun berkualitas premium
        </p>
    </div>
</section>

<!-- Main Catalog Container -->
<section class="py-10 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <!-- Sidebar Filter Column -->
            <div class="lg:col-span-1">
                <form action="{{ route('products.index') }}" method="GET" class="space-y-6 bg-slate-50 p-6 rounded-3xl border border-slate-200">
                    
                    <!-- Search Input -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Cari Produk</label>
                        <div class="relative">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik nama busana..." 
                                class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-white text-xs focus:outline-none focus:border-[#38BDF8]">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-xs"></i>
                        </div>
                    </div>

                    <!-- Kategori List -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kategori Pakaian</label>
                        <div class="space-y-1 text-xs">
                            <a href="{{ route('products.index', request()->except('kategori', 'page')) }}" 
                               class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ !request('kategori') ? 'bg-[#38BDF8] text-white font-bold' : 'text-slate-600 hover:bg-white' }}">
                                <span>Semua Kategori</span>
                                <span class="text-[10px]">{{ \App\Models\Product::where('is_active', true)->count() }}</span>
                            </a>
                            @foreach($categories as $cat)
                                <a href="{{ route('products.index', array_merge(request()->except('page'), ['kategori' => $cat->slug])) }}" 
                                   class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request('kategori') == $cat->slug ? 'bg-[#38BDF8] text-white font-bold' : 'text-slate-600 hover:bg-white' }}">
                                    <span>{{ $cat->name }}</span>
                                    <span class="text-[10px] opacity-70">({{ $cat->products_count }})</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Checkbox Filters -->
                    <div class="pt-2 border-t border-slate-200 space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Filter Tambahan</label>
                        
                        <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                            <input type="checkbox" name="diskon" value="1" {{ request('diskon') ? 'checked' : '' }} class="rounded text-[#38BDF8] focus:ring-0">
                            <span>Sedang Promo Diskon</span>
                        </label>

                        <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                            <input type="checkbox" name="trending" value="1" {{ request('trending') ? 'checked' : '' }} class="rounded text-[#38BDF8] focus:ring-0">
                            <span>Produk Trending</span>
                        </label>

                        <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                            <input type="checkbox" name="bestseller" value="1" {{ request('bestseller') ? 'checked' : '' }} class="rounded text-[#38BDF8] focus:ring-0">
                            <span>Produk Bestseller</span>
                        </label>
                    </div>

                    <!-- Price Range -->
                    <div class="pt-2 border-t border-slate-200">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Rentang Harga (Rp)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" 
                                   class="w-full p-2 rounded-xl border border-slate-200 bg-white text-xs">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" 
                                   class="w-full p-2 rounded-xl border border-slate-200 bg-white text-xs">
                        </div>
                    </div>

                    <!-- Submit & Reset Buttons -->
                    <div class="pt-2 space-y-2">
                        <button type="submit" class="w-full py-2.5 rounded-full bg-slate-900 hover:bg-[#38BDF8] hover:text-slate-900 text-white font-bold text-xs transition shadow-sm">
                            Terapkan Filter
                        </button>
                        <a href="{{ route('products.index') }}" class="block text-center text-xs text-slate-400 hover:text-slate-700">
                            Reset Filter
                        </a>
                    </div>

                </form>
            </div>

            <!-- Product Grid Column -->
            <div class="lg:col-span-3">
                
                <!-- Sort & View Controls Bar -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 mb-6 border-b border-slate-100 gap-4">
                    <p class="text-xs text-slate-500 font-medium">
                        Menampilkan <span class="font-bold text-slate-800">{{ $products->count() }}</span> dari <span class="font-bold text-slate-800">{{ $products->total() }}</span> produk
                    </p>

                    <!-- Sort Select -->
                    <form action="{{ route('products.index') }}" method="GET" class="flex items-center gap-2">
                        @foreach(request()->except('sort', 'page') as $key => $val)
                            @if(is_array($val))
                                @foreach($val as $subVal)
                                    <input type="hidden" name="{{ $key }}[]" value="{{ $subVal }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endif
                        @endforeach

                        <span class="text-xs text-slate-500 whitespace-nowrap">Urutkan:</span>
                        <select name="sort" onchange="this.form.submit()" class="text-xs border border-slate-200 rounded-full px-3 py-1.5 bg-white text-slate-700 font-semibold focus:outline-none focus:border-[#38BDF8]">
                            <option value="terbaru" {{ $sort == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="termurah" {{ $sort == 'termurah' ? 'selected' : '' }}>Harga: Termurah</option>
                            <option value="termahal" {{ $sort == 'termahal' ? 'selected' : '' }}>Harga: Termahal</option>
                            <option value="terlaris" {{ $sort == 'terlaris' ? 'selected' : '' }}>Paling Laris</option>
                            <option value="rating" {{ $sort == 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                            <option value="terpopuler" {{ $sort == 'terpopuler' ? 'selected' : '' }}>Paling Banyak Dilihat</option>
                        </select>
                    </form>
                </div>

                <!-- Product Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($products as $product)
                        @include('products.partials.card', ['product' => $product])
                    @empty
                        <div class="col-span-3 py-16 text-center bg-slate-50 rounded-3xl border border-dashed border-slate-200">
                            <i class="fa-solid fa-box-open text-4xl text-slate-300 mb-3 block"></i>
                            <h3 class="font-serif text-lg font-bold text-slate-700">Tidak ada produk ditemukan</h3>
                            <p class="text-xs text-slate-500 mt-1">Coba gunakan kata kunci lain atau reset filter yang dipilih.</p>
                            <a href="{{ route('products.index') }}" class="inline-block mt-4 px-6 py-2 rounded-full bg-[#38BDF8] text-white text-xs font-bold shadow-md">
                                Lihat Semua Produk
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="mt-10">
                    {{ $products->links() }}
                </div>

            </div>

        </div>
    </div>
</section>

@endsection

