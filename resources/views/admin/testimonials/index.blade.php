@extends('layouts.admin')

@section('title', 'Testimoni Pelanggan')
@section('page_title', 'Manajemen Testimoni Pelanggan')

@section('content')

<div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Ulasan & Testimoni Pelanggan</h3>
            <p class="text-xs text-slate-500">Tampilkan cerita nyata kepuasan pelanggan untuk membangun kredibilitas butik</p>
        </div>

        <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-slate-900 hover:text-white font-bold text-xs shadow-md transition">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Testimoni</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider border-y border-slate-100">
                <tr>
                    <th class="py-3.5 px-4">Foto Pelanggan</th>
                    <th class="py-3.5 px-4">Nama Pelanggan</th>
                    <th class="py-3.5 px-4">Peran / Kota</th>
                    <th class="py-3.5 px-4">Isi Testimoni</th>
                    <th class="py-3.5 px-4 text-center">Rating</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($testimonials as $testi)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3.5 px-4">
                            <img src="{{ $testi->photo_url }}" alt="{{ $testi->name }}" 
                                 class="w-11 h-11 rounded-full object-cover border-2 border-white shadow-sm"
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80';">
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">
                            {{ $testi->name }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-500">
                            {{ $testi->role_or_city ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-sm italic">
                            "{{ Str::limit($testi->content, 120) }}"
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <div class="flex items-center justify-center text-amber-400 text-xs">
                                @for($i = 1; $i <= $testi->rating; $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $testi->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-400' }}">
                                {{ $testi->is_active ? 'Aktif' : 'Draft' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.testimonials.edit', $testi->id) }}" class="p-2 rounded-lg text-slate-600 hover:text-[#0284C7] hover:bg-sky-50 transition" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <form action="{{ route('admin.testimonials.destroy', $testi->id) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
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
                        <td colspan="7" class="text-center py-8 text-slate-400">Belum ada testimoni.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $testimonials->links() }}
    </div>

</div>

@endsection

