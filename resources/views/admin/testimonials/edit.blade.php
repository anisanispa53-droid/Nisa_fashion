@extends('layouts.admin')

@section('title', 'Edit Testimoni: ' . $testimonial->name)
@section('page_title', 'Edit Testimoni Pelanggan')

@section('content')

<div class="max-w-2xl bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Edit Testimoni: {{ $testimonial->name }}</h3>
            <p class="text-xs text-slate-500">Perbarui ulasan atau foto pelanggan</p>
        </div>
        <a href="{{ route('admin.testimonials.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">
            ← Kembali
        </a>
    </div>

    <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Pelanggan <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" required 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Profesi / Domisili
                </label>
                <input type="text" name="role_or_city" value="{{ old('role_or_city', $testimonial->role_or_city) }}" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Rating Bintang
            </label>
            <select name="rating" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
                <option value="5" {{ old('rating', $testimonial->rating) == 5 ? 'selected' : '' }}>5 Bintang (Sangat Puas ★★★★★)</option>
                <option value="4" {{ old('rating', $testimonial->rating) == 4 ? 'selected' : '' }}>4 Bintang (Puas ★★★★☆)</option>
                <option value="3" {{ old('rating', $testimonial->rating) == 3 ? 'selected' : '' }}>3 Bintang (Cukup ★★★☆☆)</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Isi Ulasan / Testimoni <span class="text-rose-500">*</span>
            </label>
            <textarea name="content" rows="4" required 
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">{{ old('content', $testimonial->content) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Foto Saat Ini</label>
            <img src="{{ $testimonial->photo_url }}" alt="{{ $testimonial->name }}" class="w-14 h-14 rounded-full object-cover border-2 border-white shadow">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Ganti via URL Foto
                </label>
                <input type="url" name="photo_url" value="{{ old('photo_url', Str::startsWith($testimonial->photo, ['http://', 'https://']) ? $testimonial->photo : '') }}" placeholder="https://..." 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Atau Upload Foto Baru
                </label>
                <input type="file" name="photo" accept="image/*" 
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-[#0284C7] hover:file:bg-sky-100">
            </div>
        </div>

        <div class="pt-2">
            <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }} class="rounded text-[#38BDF8] focus:ring-0">
                <span>Tampilkan di Halaman Utama (Home)</span>
            </label>
        </div>

        <div class="pt-4 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs transition">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection

