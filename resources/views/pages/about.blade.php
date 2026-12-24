@extends('layouts.app')

@section('title', 'Tentang Butik Nisa Fashion - Profil & Cerita Pemilik')

@section('content')

<!-- Header Banner -->
<div class="bg-gradient-to-b from-sky-50/50 to-white py-12 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 text-center space-y-3">
        <span class="inline-block px-3 py-1 bg-sky-100 text-[#0284C7] text-xs font-bold uppercase tracking-wider rounded-full">
            Our Story & Heritage
        </span>
        <h1 class="font-serif text-3xl sm:text-5xl font-bold text-slate-900">
            Kisah & Dedikasi di Balik Nisa Fashion
        </h1>
        <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto">
            "Platform Digital Commerce Berbasis Web Sebagai Media Pemasaran Online" — Menghubungkan keanggunan busana wanita berkelas dengan kemudahan pemesanan langsung.
        </p>
    </div>
</div>

<section class="py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        
        <!-- Story Section -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl overflow-hidden aspect-[4/5] shadow-2xl border-4 border-white bg-slate-100">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=800&auto=format&fit=crop&q=80" 
                         alt="Nisa - Owner & Designer" 
                         class="w-full h-full object-cover"
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=800&auto=format&fit=crop&q=80';">
                </div>
                <div class="absolute -bottom-6 -right-6 bg-[#2B2D42] text-white p-5 rounded-2xl shadow-xl max-w-xs hidden sm:block">
                    <p class="font-serif text-base font-bold text-[#38BDF8]">"Pakaian terbaik adalah pakaian yang membuat wanita merasa utuh dan berharga."</p>
                    <p class="text-[11px] text-slate-400 mt-1">— Nisa, Pemilik & Kurator</p>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-5">
                <span class="text-xs font-bold text-[#0284C7] uppercase tracking-widest">Sentuhan Hangat Butik</span>
                <h2 class="font-serif text-3xl font-bold text-slate-900 leading-tight">
                    Mengapa Nisa Fashion Menjadi Pilihan Ribuan Wanita?
                </h2>
                <p class="text-slate-600 text-sm leading-relaxed">
                    Berawal dari kecintaan terhadap dunia mode dan keinginan untuk menyediakan busana wanita yang anggun, santun, dan nyaman dipakai seharian di iklim tropis, <strong>Nisa Fashion</strong> didirikan oleh Nisa sebagai ruang berbusana khusus wanita modern.
                </p>
                <p class="text-slate-600 text-sm leading-relaxed">
                    Setiap helai pakaian—mulai dari dress pesta, blouse kasual, kemeja kerja, hingga outer rajut dan pashmina silk—dipilih melalui proses seleksi bahan yang ketat. Kami memastikan serat kain lembut di kulit, tidak mudah kusut, dan memiliki daya tahan jahitan berstandar butik mall.
                </p>

                <div class="grid grid-cols-2 gap-4 pt-4">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <i class="fa-solid fa-gem text-[#38BDF8] text-xl mb-2"></i>
                        <h4 class="font-bold text-slate-800 text-sm">Bahan Premium Teruji</h4>
                        <p class="text-xs text-slate-500 mt-1">Katun viscose, linen rami, voal silk import terbaik.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <i class="fa-brands fa-whatsapp text-emerald-500 text-xl mb-2"></i>
                        <h4 class="font-bold text-slate-800 text-sm">Konsultasi Ramah</h4>
                        <p class="text-xs text-slate-500 mt-1">Layanan chat konsultasi ukuran & warna via WhatsApp.</p>
                    </div>
                </div>

                <div class="pt-4">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-white font-bold text-xs shadow-md transition">
                        <span>Lihat Semua Koleksi</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection

