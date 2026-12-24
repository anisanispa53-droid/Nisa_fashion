@extends('layouts.admin')

@section('title', 'Laporan Leads WhatsApp')
@section('page_title', 'Data Calon Pembeli (Leads WhatsApp)')

@section('content')

<div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    
    <!-- Top Filter & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif text-lg font-bold text-slate-900">Rekap Interaksi WhatsApp</h3>
            <p class="text-xs text-slate-500">Mencatat data pengunjung yang menekan tombol pemesanan WhatsApp pada setiap produk</p>
        </div>

        <form action="{{ route('admin.wa-leads') }}" method="GET" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau produk..." 
                   class="px-4 py-2 rounded-full border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
            <button type="submit" class="px-4 py-2 rounded-full bg-slate-900 text-white font-bold text-xs hover:bg-[#38BDF8] hover:text-slate-900 transition">
                Cari
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider border-y border-slate-100">
                <tr>
                    <th class="py-3.5 px-4">Waktu</th>
                    <th class="py-3.5 px-4">Nama Pelanggan</th>
                    <th class="py-3.5 px-4">Produk Busana</th>
                    <th class="py-3.5 px-4 text-center">Ukuran & Qty</th>
                    <th class="py-3.5 px-4">Catatan Tambahan</th>
                    <th class="py-3.5 px-4">IP / Browser</th>
                    <th class="py-3.5 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($leads as $lead)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3.5 px-4 text-slate-400 whitespace-nowrap">
                            {{ $lead->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">
                            {{ $lead->customer_name }}
                        </td>
                        <td class="py-3.5 px-4">
                            @if($lead->product)
                                <a href="{{ route('products.show', $lead->product->slug) }}" target="_blank" class="font-medium text-[#0284C7] hover:underline flex items-center gap-2">
                                    <img src="{{ $lead->product->image_url }}" alt="" class="w-7 h-7 rounded object-cover">
                                    <span>{{ $lead->product->name }}</span>
                                </a>
                            @else
                                <span class="text-slate-400 italic">Produk dihapus</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded bg-sky-50 text-[#0284C7] font-bold">{{ $lead->selected_size }}</span>
                            <span class="text-slate-500 ml-1">x{{ $lead->quantity }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-xs">
                            {{ $lead->notes ?: '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-400 text-[11px]">
                            <span class="block">{{ $lead->ip_address }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <form action="{{ route('admin.wa-leads.destroy', $lead->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat leads ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50 transition" title="Hapus Data">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-slate-400">Belum ada catatan leads WhatsApp.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $leads->links() }}
    </div>

</div>

@endsection

