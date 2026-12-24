@extends('layouts.admin')

@section('title', 'Tulis Artikel Blog Baru')
@section('page_title', 'Tulis Artikel Blog')

@section('content')

<div class="max-w-3xl bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Formulir Artikel Baru</h3>
            <p class="text-xs text-slate-500">Tulis tips berbusana, panduan warna, atau edukasi fashion wanita</p>
        </div>
        <a href="{{ route('admin.blogs.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">
            ← Kembali
        </a>
    </div>

    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Judul Artikel <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: 5 Rahasia Tampil Anggun dengan Pakaian Pastel" 
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Kategori Topik
                </label>
                <input type="text" name="category_name" value="{{ old('category_name', 'Fashion Tips') }}" placeholder="Fashion Tips" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Penulis
                </label>
                <input type="text" name="author" value="{{ old('author', 'Nisa') }}" placeholder="Nisa" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Waktu Baca
                </label>
                <input type="text" name="read_time" value="{{ old('read_time', '4 min read') }}" placeholder="4 min read" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Ringkasan Singkat (Excerpt) <span class="text-rose-500">*</span>
            </label>
            <textarea name="excerpt" rows="2" required placeholder="Ringkasan 1-2 kalimat pengantar artikel..." 
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">{{ old('excerpt') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Konten Lengkap Artikel <span class="text-rose-500">*</span>
            </label>
            <textarea name="content" rows="8" required placeholder="Tuliskan isi artikel panduan fashion lengkap di sini..." 
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">{{ old('content') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    URL Gambar (Unsplash / Web)
                </label>
                <input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://images.unsplash.com/..." 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Atau Upload Gambar Artikel
                </label>
                <input type="file" name="image" accept="image/*" 
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-[#0284C7] hover:file:bg-sky-100">
            </div>
        </div>

        <div class="pt-2">
            <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                <input type="checkbox" name="is_published" value="1" checked class="rounded text-[#38BDF8] focus:ring-0">
                <span>Publikasikan Artikel Ini Langsung ke Website</span>
            </label>
        </div>

        <div class="pt-4 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition">
                Terbitkan Artikel
            </button>
            <a href="{{ route('admin.blogs.index') }}" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs transition">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection

