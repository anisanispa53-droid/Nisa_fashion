@extends('layouts.admin')

@section('title', 'Edit Kategori: ' . $category->name)
@section('page_title', 'Edit Kategori Pakaian')

@section('content')

<div class="max-w-2xl bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Edit Kategori: {{ $category->name }}</h3>
            <p class="text-xs text-slate-500">Perbarui informasi nama atau gambar kategori</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">
            ← Kembali
        </a>
    </div>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Nama Kategori <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required 
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Deskripsi Singkat
            </label>
            <textarea name="description" rows="3" 
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">{{ old('description', $category->description) }}</textarea>
        </div>

        <!-- Current Image Preview -->
        @if($category->image)
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Gambar Saat Ini</label>
                <img src="{{ Str::startsWith($category->image, ['http://', 'https://']) ? $category->image : asset($category->image) }}" 
                     alt="{{ $category->name }}" 
                     class="w-20 h-20 rounded-xl object-cover border border-slate-200">
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Ganti via URL Gambar
                </label>
                <input type="url" name="image_url" value="{{ old('image_url', Str::startsWith($category->image, ['http://', 'https://']) ? $category->image : '') }}" placeholder="https://..." 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Atau Upload File Gambar Baru
                </label>
                <input type="file" name="image" accept="image/*" 
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-[#0284C7] hover:file:bg-sky-100">
            </div>
        </div>

        <div class="pt-4 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs transition">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection

