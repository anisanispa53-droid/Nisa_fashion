@extends('layouts.admin')

@section('title', 'Tambah Produk Busana Baru')
@section('page_title', 'Tambah Produk Busana')

@section('content')

<div class="max-w-4xl bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Formulir Produk Baru</h3>
            <p class="text-xs text-slate-500">Tambahkan koleksi pakaian wanita baru lengkap dengan harga dan opsi ukuran</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">
            ← Kembali ke Katalog
        </a>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Busana Wanita <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Jasmine Floral Maxi Dress" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Kategori Pakaian <span class="text-rose-500">*</span>
                </label>
                <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
                    <option value="">Pilih Kategori...</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Harga Normal (Rp) <span class="text-rose-500">*</span>
                </label>
                <input type="number" name="price" value="{{ old('price') }}" required min="0" placeholder="Contoh: 250000" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Harga Diskon / Promo (Rp)
                </label>
                <input type="number" name="discount_price" value="{{ old('discount_price') }}" min="0" placeholder="Kosongkan jika harga normal" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Stok Tersedia (Pcs) <span class="text-rose-500">*</span>
                </label>
                <input type="number" name="stock" value="{{ old('stock', 25) }}" required min="0" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>
        </div>

        <!-- Ukuran Pakaian Checkbox & Custom Input -->
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                Pilihan Ukuran
            </label>
            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-700 mb-2">
                @foreach(['S', 'M', 'L', 'XL', 'All Size'] as $sz)
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" name="sizes_array[]" value="{{ $sz }}" {{ in_array($sz, ['S','M','L','XL']) ? 'checked' : '' }} class="rounded text-[#38BDF8] focus:ring-0">
                        <span>{{ $sz }}</span>
                    </label>
                @endforeach
            </div>
            <input type="text" name="sizes" value="{{ old('sizes', 'S,M,L,XL') }}" placeholder="Atau tulis manual dipisah koma (contoh: S, M, L, XL, XXL)" 
                   class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs bg-slate-50 focus:outline-none focus:border-[#38BDF8]">
        </div>

        <!-- Image Input: File Upload + URL -->
        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Foto Produk (Pilih Salah Satu atau Keduanya)</h4>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        URL Gambar Unsplash / Web
                    </label>
                    <input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://images.unsplash.com/..." 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-xs focus:outline-none focus:border-[#38BDF8]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        Upload File dari Komputer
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
            <textarea name="description" rows="5" required placeholder="Jelaskan detail material kain, karakteristik serat, kenyamanan pakai, dan panduan gaya..." 
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">{{ old('description') }}</textarea>
        </div>

        <!-- Promosi & Status Toggles -->
        <div class="flex flex-wrap gap-6 pt-2 border-t border-slate-100 text-xs font-semibold text-slate-700">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_trending" value="1" {{ old('is_trending') ? 'checked' : '' }} class="rounded text-[#38BDF8] focus:ring-0">
                <span>Tandai Sebagai "Trending Fashion" (Tampil di Home Dark Box)</span>
            </label>

            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller') ? 'checked' : '' }} class="rounded text-amber-500 focus:ring-0">
                <span>Tandai Sebagai "Bestseller" (Produk Terlaris)</span>
            </label>

            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="rounded text-emerald-500 focus:ring-0">
                <span>Aktifkan Produk di Katalog</span>
            </label>
        </div>

        <div class="pt-4 flex items-center gap-3">
            <button type="submit" class="px-8 py-3 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition">
                Simpan & Terbitkan Produk
            </button>
            <a href="{{ route('admin.products.index') }}" class="px-5 py-3 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs transition">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection

