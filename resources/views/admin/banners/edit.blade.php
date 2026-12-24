@extends('layouts.admin')

@section('title', 'Edit Banner: ' . $banner->title)
@section('page_title', 'Edit Banner Promosi')

@section('content')

<div class="max-w-2xl bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Edit Banner: {{ $banner->title }}</h3>
            <p class="text-xs text-slate-500">Perbarui konten teks, link promosi, atau gambar banner</p>
        </div>
        <a href="{{ route('admin.banners.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">
            ← Kembali
        </a>
    </div>

    <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Tipe Banner <span class="text-rose-500">*</span>
                </label>
                <select name="type" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
                    <option value="promo" {{ old('type', $banner->type) == 'promo' ? 'selected' : '' }}>Promo Banner (Koleksi / Diskon)</option>
                    <option value="hero" {{ old('type', $banner->type) == 'hero' ? 'selected' : '' }}>Hero Banner (Halaman Utama Depan)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Urutan Tampil (Order)
                </label>
                <input type="number" name="order" value="{{ old('order', $banner->order) }}" min="0" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Judul Banner <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="title" value="{{ old('title', $banner->title) }}" required 
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Subjudul / Deskripsi Pendek
            </label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" 
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Badge Diskon
                </label>
                <input type="text" name="badge_text" value="{{ old('badge_text', $banner->badge_text) }}" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Teks Tombol
                </label>
                <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text) }}" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Link Tombol
                </label>
                <input type="text" name="button_link" value="{{ old('button_link', $banner->button_link) }}" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>
        </div>

        <!-- Current Image Preview -->
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Gambar Saat Ini</label>
            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" 
                 class="w-48 h-24 rounded-xl object-cover border border-slate-200 shadow-sm"
                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Ganti via URL Gambar
                </label>
                <input type="url" name="image_url" value="{{ old('image_url', Str::startsWith($banner->image, ['http://', 'https://']) ? $banner->image : '') }}" placeholder="https://..." 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Atau Upload Gambar Baru
                </label>
                <input type="file" name="image" accept="image/*" 
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-[#0284C7] hover:file:bg-sky-100">
            </div>
        </div>

        <div class="pt-2">
            <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }} class="rounded text-[#38BDF8] focus:ring-0">
                <span>Aktifkan Banner Ini di Website</span>
            </label>
        </div>

        <div class="pt-4 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.banners.index') }}" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs transition">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection

