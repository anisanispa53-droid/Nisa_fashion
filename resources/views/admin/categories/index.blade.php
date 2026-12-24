@extends('layouts.admin')

@section('title', 'Kategori Pakaian')
@section('page_title', 'Manajemen Kategori Pakaian Wanita')

@section('content')

<div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Daftar Kategori</h3>
            <p class="text-xs text-slate-500">Kelola kategori untuk mempermudah navigasi belanja calon pembeli</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Kategori</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider border-y border-slate-100">
                <tr>
                    <th class="py-3.5 px-4">Gambar / Ikon</th>
                    <th class="py-3.5 px-4">Nama Kategori</th>
                    <th class="py-3.5 px-4">Slug URL</th>
                    <th class="py-3.5 px-4">Deskripsi</th>
                    <th class="py-3.5 px-4 text-center">Jumlah Produk</th>
                    <th class="py-3.5 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($categories as $category)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3.5 px-4">
                            @if($category->image)
                                <img src="{{ Str::startsWith($category->image, ['http://', 'https://']) ? $category->image : asset($category->image) }}" 
                                     alt="{{ $category->name }}" 
                                     class="w-12 h-12 rounded-xl object-cover border border-slate-200"
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400&auto=format&fit=crop&q=80';">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-sky-50 text-[#0284C7] flex items-center justify-center text-lg font-bold">
                                    <i class="fa-solid {{ $category->icon ?: 'fa-tag' }}"></i>
                                </div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-900 text-sm">
                            {{ $category->name }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 font-mono text-[11px]">
                            /katalog?kategori={{ $category->slug }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-sm">
                            {{ $category->description ?: '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-xs">
                                {{ $category->products_count }} item
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="p-2 rounded-lg text-slate-600 hover:text-[#0284C7] hover:bg-sky-50 transition" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg text-rose-500 hover:bg-rose-50 transition" title="Hapus">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-slate-400">Belum ada kategori yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $categories->links() }}
    </div>

</div>

@endsection

