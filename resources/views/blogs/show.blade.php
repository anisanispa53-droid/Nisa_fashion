@extends('layouts.app')

@section('title', $blog->title . ' - Nisa Fashion')
@section('meta_description', Str::limit(strip_tags($blog->excerpt), 150))

@section('content')

<!-- Article Header -->
<div class="bg-gradient-to-b from-sky-50/50 to-white py-10 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <nav class="flex text-xs text-slate-400 gap-2 items-center justify-center">
            <a href="{{ route('home') }}" class="hover:text-[#0284C7]">Home</a>
            <span>/</span>
            <a href="{{ route('blogs.index') }}" class="hover:text-[#0284C7]">Blog</a>
            <span>/</span>
            <span class="text-slate-700 font-semibold">{{ $blog->category_name }}</span>
        </nav>

        <span class="inline-block px-3 py-1 bg-sky-100 text-[#0284C7] text-xs font-bold uppercase tracking-wider rounded-full">
            {{ $blog->category_name }}
        </span>

        <h1 class="font-serif text-3xl sm:text-5xl font-bold text-slate-900 leading-tight">
            {{ $blog->title }}
        </h1>

        <div class="flex items-center justify-center gap-4 text-xs text-slate-500 pt-2">
            <span class="flex items-center gap-1.5">
                <i class="fa-regular fa-user text-[#0284C7]"></i> Oleh {{ $blog->author }} (Owner)
            </span>
            <span>•</span>
            <span class="flex items-center gap-1.5">
                <i class="fa-regular fa-calendar text-[#0284C7]"></i> {{ $blog->created_at->format('d F Y') }}
            </span>
            <span>•</span>
            <span class="flex items-center gap-1.5">
                <i class="fa-regular fa-clock text-[#0284C7]"></i> {{ $blog->read_time }}
            </span>
        </div>
    </div>
</div>

<!-- Article Content -->
<article class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Hero Image -->
        <div class="rounded-3xl overflow-hidden aspect-[16/9] shadow-lg mb-10 bg-slate-100 border border-slate-100">
            <img src="{{ $blog->image_url }}" 
                 alt="{{ $blog->title }}" 
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800&auto=format&fit=crop&q=80';">
        </div>

        <!-- Excerpt Callout -->
        <div class="p-6 rounded-2xl bg-sky-50/70 border-l-4 border-[#38BDF8] text-slate-700 text-base italic leading-relaxed mb-8">
            {{ $blog->excerpt }}
        </div>

        <!-- Body Content -->
        <div class="prose prose-slate max-w-none text-slate-700 text-sm sm:text-base leading-relaxed space-y-6 whitespace-pre-line">
            {{ $blog->content }}
        </div>

        <!-- Author Bio Card -->
        <div class="mt-14 p-6 rounded-3xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-center gap-5">
            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&auto=format&fit=crop&q=80" 
                 alt="Nisa" 
                 class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-md">
            <div class="text-center sm:text-left">
                <h4 class="font-serif text-lg font-bold text-slate-900">Ditulis oleh Nisa</h4>
                <p class="text-xs text-[#0284C7] font-semibold">Fashion Designer & Founder Nisa Fashion</p>
                <p class="text-xs text-slate-500 mt-1">
                    Berdedikasi menghadirkan busana wanita berkualitas tinggi dengan sentuhan estetika modern yang membuat setiap wanita merasa percaya diri.
                </p>
            </div>
        </div>

        <!-- Related Recent Blogs -->
        @if($recentBlogs->count() > 0)
            <div class="mt-16 pt-10 border-t border-slate-100">
                <h3 class="font-serif text-2xl font-bold text-slate-900 mb-6">Artikel Menarik Lainnya</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($recentBlogs as $rb)
                        <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition">
                            <a href="{{ route('blogs.show', $rb->slug) }}" class="block aspect-[16/10] overflow-hidden">
                                <img src="{{ $rb->image_url }}" alt="{{ $rb->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                            </a>
                            <div class="p-4">
                                <span class="text-[10px] text-[#0284C7] font-bold uppercase">{{ $rb->category_name }}</span>
                                <h4 class="font-serif text-sm font-bold text-slate-900 line-clamp-2 mt-1 hover:text-[#0284C7] transition">
                                    <a href="{{ route('blogs.show', $rb->slug) }}">{{ $rb->title }}</a>
                                </h4>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</article>

@endsection

