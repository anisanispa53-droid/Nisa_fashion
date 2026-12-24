@extends('layouts.admin')

@section('title', 'Banner Promosi')
@section('page_title', 'Manajemen Banner Promosi')

@section('content')

<div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Banner Hero & Promo Butik</h3>
            <p class="text-xs text-slate-500">Kelola banner visual untuk landing page dan halaman promo</p>
        </div>

        <a href="{{ route('admin.banners.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Banner Baru</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($banners as $banner)
            <div class="rounded-3xl border border-slate-200 overflow-hidden bg-slate-50 flex flex-col justify-between shadow-sm hover:shadow-md transition">
                <div>
                    <!-- Banner Image -->
                    <div class="relative aspect-[16/9] overflow-hidden bg-slate-900">
                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" 
                             class="w-full h-full object-cover"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';">
                        
                        <div class="absolute top-3 left-3 flex gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $banner->type == 'hero' ? 'bg-[#38BDF8] text-slate-900' : 'bg-pink-500 text-white' }}">
                                {{ $banner->type == 'hero' ? 'Hero Utama' : 'Promo Banner' }}
                            </span>
                            @if($banner->badge_text)
                                <span class="px-2 py-0.5 rounded-full bg-slate-900/80 text-white text-[10px] font-bold">
                                    {{ $banner->badge_text }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-5 space-y-2">
                        <h4 class="font-serif text-base font-bold text-slate-900 line-clamp-1">{{ $banner->title }}</h4>
                        <p class="text-xs text-slate-500 line-clamp-2">{{ $banner->subtitle }}</p>
                        <div class="pt-2 text-[11px] text-slate-400">
                            Tombol: <span class="font-bold text-slate-700">{{ $banner->button_text }}</span> → <span class="text-sky-600">{{ $banner->button_link }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="p-4 bg-white border-t border-slate-200 flex items-center justify-between">
                    <span class="text-[11px] font-semibold {{ $banner->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                        ● {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.banners.edit', $banner->id) }}" class="p-1.5 rounded-lg text-[#0284C7] hover:bg-sky-50 transition" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Hapus banner ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50 transition" title="Hapus">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 text-slate-400">Belum ada banner promosi yang dibuat.</div>
        @endforelse
    </div>

    <div>
        {{ $banners->links() }}
    </div>

</div>

@endsection

