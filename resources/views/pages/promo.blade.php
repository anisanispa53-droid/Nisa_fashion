@extends('layouts.app')

@section('title', 'Promo Diskon Spesial Busana Wanita - Nisa Fashion')

@section('content')

<!-- Header Banner -->
<div class="bg-gradient-to-r from-rose-500 via-pink-500 to-[#38BDF8] py-14 text-white text-center">
    <div class="max-w-4xl mx-auto px-4">
        <span class="inline-block px-4 py-1 rounded-full bg-white/20 backdrop-blur-md text-xs font-extrabold uppercase tracking-widest mb-3">
            Mega Sale & Special Offers
        </span>
        <h1 class="font-serif text-3xl sm:text-5xl font-bold tracking-tight">
            Koleksi Promo Diskon Butik Nisa
        </h1>
        <p class="text-sm sm:text-base text-white/90 mt-2 max-w-xl mx-auto">
            Dapatkan potongan harga hemat hingga 50% untuk berbagai model dress, blouse, kulot, dan hijab pilihan terbaik.
        </p>
    </div>
</div>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Promo Banners Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-14">
            @foreach($banners as $banner)
                <div class="relative rounded-3xl overflow-hidden bg-slate-900 text-white min-h-[240px] flex items-center p-8 shadow-lg group">
                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" 
                         class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:scale-105 transition-transform duration-700"
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';">
                    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 to-transparent"></div>
                    <div class="relative z-10 space-y-2 max-w-sm">
                        <span class="inline-block px-3 py-0.5 rounded-full bg-[#38BDF8] text-slate-900 text-[10px] font-extrabold uppercase">
                            {{ $banner->badge_text ?? 'DISCOUNT' }}
                        </span>
                        <h3 class="font-serif text-2xl font-bold">{{ $banner->title }}</h3>
                        <p class="text-xs text-slate-300">{{ $banner->subtitle }}</p>
                        <div class="pt-2">
                            <a href="{{ $banner->button_link ?? route('products.index') }}" class="inline-block px-5 py-2 rounded-full bg-white text-slate-900 font-bold text-xs hover:bg-[#38BDF8] transition">
                                {{ $banner->button_text ?? 'Belanja' }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Products with Discount -->
        <div>
            <div class="flex items-center justify-between mb-8">
                <div>
                    <span class="text-rose-500 text-xs font-bold uppercase tracking-widest block mb-1">Pilihan Berdiskon</span>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900">Daftar Produk Sedang Diskon</h2>
                </div>
                <span class="text-xs text-slate-500 font-semibold">Tersedia {{ $discountProducts->total() }} produk hemat</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($discountProducts as $product)
                    @include('products.partials.card', ['product' => $product])
                @empty
                    <div class="col-span-4 text-center py-16 bg-slate-50 rounded-3xl border border-dashed border-slate-200">
                        <p class="text-slate-500 text-sm">Tidak ada produk diskon saat ini.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $discountProducts->links() }}
            </div>
        </div>

    </div>
</section>

@endsection

