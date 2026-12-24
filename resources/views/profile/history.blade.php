@extends('layouts.app')

@section('title', 'Riwayat Minat & Interaksi WhatsApp - Nisa Fashion')

@section('content')

<div class="bg-gradient-to-b from-sky-50/50 to-white py-10 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-serif text-3xl font-bold text-slate-900">
            Riwayat Minat Produk & Chat WhatsApp
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Daftar produk yang pernah Anda tanyakan atau pesan melalui tombol WhatsApp resmi Nisa Fashion.
        </p>
    </div>
</div>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- WhatsApp Leads List -->
        <div>
            <h3 class="font-serif text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                <i class="fa-brands fa-whatsapp text-emerald-500"></i>
                <span>Riwayat Klik WhatsApp (Pemesanan & Konsultasi)</span>
            </h3>

            @if($leads->count() > 0)
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                                <tr>
                                    <th class="px-6 py-4">Waktu</th>
                                    <th class="px-6 py-4">Produk Pilihan</th>
                                    <th class="px-6 py-4">Ukuran & Jumlah</th>
                                    <th class="px-6 py-4">Catatan Anda</th>
                                    <th class="px-6 py-4 text-center">Aksi Cepat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($leads as $lead)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4 text-slate-400 whitespace-nowrap">
                                            {{ $lead->created_at->format('d M Y, H:i') }} WIB
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($lead->product)
                                                <div class="flex items-center gap-3">
                                                    <img src="{{ $lead->product->image_url }}" alt="{{ $lead->product->name }}" 
                                                         class="w-10 h-10 rounded-lg object-cover"
                                                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';">
                                                    <div>
                                                        <a href="{{ route('products.show', $lead->product->slug) }}" class="font-bold text-slate-800 hover:text-[#0284C7] transition">
                                                            {{ $lead->product->name }}
                                                        </a>
                                                        <span class="block text-[10px] text-[#0284C7] font-semibold">{{ $lead->product->formatted_discount_price }}</span>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-slate-400 italic">Produk telah diperbarui</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded bg-slate-100 font-bold text-slate-700">Size: {{ $lead->selected_size ?? '-' }}</span>
                                            <span class="ml-1 text-slate-500">x{{ $lead->quantity }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600 max-w-xs truncate">
                                            {{ $lead->notes ?: '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            @if($lead->product)
                                                <a href="{{ route('products.wa-click', $lead->product->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 hover:bg-emerald-500 hover:text-white font-bold transition">
                                                    <i class="fa-brands fa-whatsapp"></i> Chat Ulang
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4">
                    {{ $leads->links() }}
                </div>
            @else
                <div class="p-8 text-center bg-slate-50 rounded-3xl border border-dashed border-slate-200 text-slate-500 text-xs">
                    Belum ada riwayat klik WhatsApp yang tercatat untuk akun Anda.
                </div>
            @endif
        </div>

    </div>
</section>

@endsection

