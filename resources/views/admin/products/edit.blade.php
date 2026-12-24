@extends('layouts.admin')

@section('title', 'Edit Produk: ' . $product->name)
@section('page_title', 'Edit Produk Busana')

@section('content')

<div class="max-w-4xl bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Edit Produk: {{ $product->name }}</h3>
            <p class="text-xs text-slate-500">Perbarui spesifikasi, harga promo, atau foto busana</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">
            ← Kembali ke Katalog
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Busana Wanita <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Kategori Pakaian <span class="text-rose-500">*</span>
                </label>
                <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Harga Normal (Rp) <span class="text-rose-500">*</span>
                </label>
                <input type="number" name="price" value="{{ old('price', (int)$product->price) }}" required min="0" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Harga Diskon / Promo (Rp)
                </label>
                <input type="number" name="discount_price" value="{{ old('discount_price', $product->discount_price ? (int)$product->discount_price : '') }}" min="0" placeholder="Kosongkan jika tidak promo" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Stok Tersedia (Pcs) <span class="text-rose-500">*</span>
                </label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>
        </div>

        <!-- Ukuran Pakaian -->
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                Pilihan Ukuran
            </label>
            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-700 mb-2">
                @foreach(['S', 'M', 'L', 'XL', 'All Size'] as $sz)
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" name="sizes_array[]" value="{{ $sz }}" {{ in_array($sz, $product->sizes_array) ? 'checked' : '' }} class="rounded text-[#38BDF8] focus:ring-0">
                        <span>{{ $sz }}</span>
                    </label>
                @endforeach
            </div>
            <input type="text" name="sizes" value="{{ old('sizes', $product->sizes) }}" 
                   class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs bg-slate-50 focus:outline-none focus:border-[#38BDF8]">
        </div>

        <!-- Image Preview & Update -->
        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Foto Produk</h4>
            
            <div class="flex items-center gap-4">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                     class="w-20 h-24 rounded-xl object-cover border border-slate-200 shadow-sm"
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';">
                <div class="text-xs text-slate-500">
                    <span class="block font-semibold text-slate-700">Foto Saat Ini</span>
                    <span class="text-[11px] break-all max-w-sm block">{{ $product->image }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        Ganti dengan URL Gambar Baru
                    </label>
                    <input type="url" name="image_url" value="{{ old('image_url', Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : '') }}" placeholder="https://..." 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-xs focus:outline-none focus:border-[#38BDF8]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        Atau Upload File Gambar Baru
                    </label>
                    <input type="file" name="image" accept="image/*" 
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-[#0284C7] hover:file:bg-sky-100">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Deskripsi Lengkap Busana <span class="text-rose-500">*</span>
            </label>
            <textarea name="description" rows="5" required 
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="flex flex-wrap gap-6 pt-2 border-t border-slate-100 text-xs font-semibold text-slate-700">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_trending" value="1" {{ old('is_trending', $product->is_trending) ? 'checked' : '' }} class="rounded text-[#38BDF8] focus:ring-0">
                <span>Tandai Sebagai "Trending Fashion"</span>
            </label>

            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller', $product->is_bestseller) ? 'checked' : '' }} class="rounded text-amber-500 focus:ring-0">
                <span>Tandai Sebagai "Bestseller"</span>
            </label>

            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded text-emerald-500 focus:ring-0">
                <span>Aktif di Web Toko</span>
            </label>
        </div>

        <div class="pt-4 flex items-center gap-3">
            <button type="submit" class="px-8 py-3 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.products.index') }}" class="px-5 py-3 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs transition">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection

