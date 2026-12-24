@extends('layouts.app')

@section('title', 'Blog & Tips Fashion Wanita - Nisa Fashion')

@section('content')

<div class="bg-gradient-to-b from-sky-50/50 to-white py-10 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-xs text-slate-400 mb-2 gap-2 items-center">
            <a href="{{ route('home') }}" class="hover:text-[#0284C7]">Home</a>
            <span>/</span>
            <span class="text-slate-700 font-semibold">Blog & Inspirasi Gaya</span>
        </nav>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">
            Inspirasi & Tips Fashion Wanita
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Ulasan tren busana, tips padu padan warna, dan inspirasi tampil anggun dari Nisa Fashion.
        </p>
    </div>
</div>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- Articles Grid (8 cols) -->
            <div class="lg:col-span-8 space-y-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    @forelse($blogs as $blog)
                        <article class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between group">
                            <div>
                                <a href="{{ route('blogs.show', $blog->slug) }}" class="block relative aspect-[16/10] overflow-hidden bg-slate-100">
                                    <img src="{{ $blog->image_url }}" 
                                         alt="{{ $blog->title }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800&auto=format&fit=crop&q=80';">
                                    <span class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-slate-800 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                                        {{ $blog->category_name }}
                                    </span>
                                </a>

                                <div class="p-6">
                                    <div class="flex items-center gap-3 text-xs text-slate-400 mb-2">
                                        <span><i class="fa-regular fa-clock mr-1"></i> {{ $blog->read_time }}</span>
                                        <span>•</span>
                                        <span>{{ $blog->created_at->format('d M Y') }}</span>
                                    </div>

                                    <h3 class="font-serif text-lg font-bold text-slate-900 group-hover:text-[#0284C7] transition line-clamp-2 leading-snug">
                                        <a href="{{ route('blogs.show', $blog->slug) }}">
                                            {{ $blog->title }}
                                        </a>
                                    </h3>

                                    <p class="text-xs text-slate-600 mt-2 line-clamp-3 leading-relaxed">
                                        {{ $blog->excerpt }}
                                    </p>
                                </div>
                            </div>

                            <div class="px-6 pb-6 pt-2">
                                <a href="{{ route('blogs.show', $blog->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0284C7] group-hover:gap-2.5 transition-all">
                                    <span>Baca Selengkapnya</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-2 text-center py-16 bg-slate-50 rounded-3xl border border-dashed border-slate-200">
                            <p class="text-slate-500 text-sm">Belum ada artikel blog yang diterbitkan.</p>
                        </div>
                    @endforelse
                </div>

                <div class="pt-4">
                    {{ $blogs->links() }}
                </div>
            </div>

            <!-- Sidebar (4 cols) -->
            <div class="lg:col-span-4 space-y-8">
                
                <!-- Search Box -->
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200">
                    <h3 class="font-serif text-base font-bold text-slate-900 mb-3">Cari Inspirasi</h3>
                    <form action="{{ route('blogs.index') }}" method="GET" class="relative">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari tips atau artikel..." 
                               class="w-full pl-9 pr-3 py-2.5 rounded-full border border-slate-200 bg-white text-xs focus:outline-none focus:border-[#38BDF8]">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-xs"></i>
                    </form>
                </div>

                <!-- Recent Posts -->
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 space-y-4">
                    <h3 class="font-serif text-base font-bold text-slate-900">Artikel Terbaru</h3>
                    <div class="space-y-4">
                        @foreach($recentBlogs as $rb)
                            <a href="{{ route('blogs.show', $rb->slug) }}" class="flex items-center gap-3 group">
                                <img src="{{ $rb->image_url }}" alt="{{ $rb->title }}" 
                                     class="w-14 h-14 rounded-xl object-cover shrink-0 group-hover:scale-105 transition"
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800&auto=format&fit=crop&q=80';">
                                <div>
                                    <h4 class="text-xs font-bold text-slate-800 group-hover:text-[#0284C7] transition line-clamp-2 leading-snug">
                                        {{ $rb->title }}
                                    </h4>
                                    <span class="text-[10px] text-slate-400">{{ $rb->created_at->format('d M Y') }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Boutique Promo Banner -->
                <div class="p-6 rounded-3xl bg-gradient-to-br from-[#2B2D42] to-slate-900 text-white space-y-3 text-center">
                    <i class="fa-solid fa-gem text-3xl text-[#38BDF8]"></i>
                    <h4 class="font-serif text-lg font-bold">Koleksi Butik Nisa</h4>
                    <p class="text-xs text-slate-300">Temukan busana wanita idaman Anda sekarang dan nikmati diskon istimewa.</p>
                    <a href="{{ route('products.index') }}" class="inline-block mt-2 px-5 py-2 rounded-full bg-[#38BDF8] text-slate-900 font-bold text-xs hover:bg-white transition">
                        Belanja Sekarang
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>

@endsection

