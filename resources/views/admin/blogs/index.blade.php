@extends('layouts.admin')

@section('title', 'Blog Tips Fashion')
@section('page_title', 'Manajemen Artikel Blog & Tips Fashion')

@section('content')

<div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Artikel & Konten Edukasi Mode</h3>
            <p class="text-xs text-slate-500">Tingkatkan visibilitas SEO toko dan jangkau lebih banyak pelanggan wanita melalui artikel bermanfaat</p>
        </div>

        <a href="{{ route('admin.blogs.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition">
            <i class="fa-solid fa-plus"></i>
            <span>Tulis Artikel Baru</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider border-y border-slate-100">
                <tr>
                    <th class="py-3.5 px-4">Gambar</th>
                    <th class="py-3.5 px-4">Judul Artikel</th>
                    <th class="py-3.5 px-4">Topik Kategori</th>
                    <th class="py-3.5 px-4">Penulis</th>
                    <th class="py-3.5 px-4">Estimasi Baca</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($blogs as $blog)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3.5 px-4">
                            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" 
                                 class="w-14 h-10 rounded-lg object-cover border border-slate-200"
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800&auto=format&fit=crop&q=80';">
                        </td>
                        <td class="py-3.5 px-4">
                            <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-[#0284C7] block max-w-sm truncate">
                                {{ $blog->title }}
                            </a>
                            <span class="text-[10px] text-slate-400">Diterbitkan: {{ $blog->created_at->format('d M Y') }}</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-[#0284C7] font-bold text-[10px]">
                                {{ $blog->category_name }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            {{ $blog->author }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-500">
                            {{ $blog->read_time }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $blog->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-400' }}">
                                {{ $blog->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="p-1.5 text-slate-400 hover:text-slate-700" title="Buka Artikel">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                                <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="p-1.5 text-[#0284C7] hover:bg-sky-50 rounded" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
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
                        <td colspan="7" class="text-center py-8 text-slate-400">Belum ada artikel blog.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $blogs->links() }}
    </div>

</div>

@endsection

