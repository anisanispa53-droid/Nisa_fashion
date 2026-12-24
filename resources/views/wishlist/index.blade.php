@extends('layouts.app')

@section('title', 'Daftar Impian (Wishlist) - Nisa Fashion')

@section('content')

<div class="bg-gradient-to-b from-sky-50/50 to-white py-10 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <nav class="flex text-xs text-slate-400 mb-2 gap-2 items-center">
                    <a href="{{ route('home') }}" class="hover:text-[#0284C7]">Home</a>
                    <span>/</span>
                    <span class="text-slate-700 font-semibold">Wishlist</span>
                </nav>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900">
                    Daftar Impian Anda
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Koleksi busana wanita yang Anda sukai, disimpan sementara di peramban Anda.
                </p>
            </div>

            @if($products->count() > 0)
                <form action="{{ route('wishlist.clear') }}" method="POST">
                    @csrf
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin mengosongkan seluruh daftar impian?')" class="px-4 py-2 rounded-full border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold transition">
                        <i class="fa-regular fa-trash-can mr-1"></i> Kosongkan Wishlist
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="relative group">
                        @include('products.partials.card', ['product' => $product])
                        
                        <!-- Remove button above card -->
                        <form action="{{ route('wishlist.remove', $product->id) }}" method="POST" class="mt-2 text-center">
                            @csrf
                            <button type="submit" class="text-[11px] font-semibold text-rose-500 hover:text-rose-700 transition">
                                <i class="fa-solid fa-xmark mr-1"></i> Hapus dari Wishlist
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20 bg-slate-50 rounded-3xl border border-dashed border-slate-200 max-w-xl mx-auto p-8">
                <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-400 flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fa-regular fa-heart"></i>
                </div>
                <h3 class="font-serif text-xl font-bold text-slate-800">Daftar Impian Masih Kosong</h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                    Anda belum menambahkan produk ke daftar impian. Klik ikon hati pada koleksi pakaian wanita favorit Anda untuk menyimpannya di sini.
                </p>
                <div class="mt-6">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-white font-bold text-xs shadow-md shadow-sky-300 transition">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span>Mulai Jelajahi Busana</span>
                    </a>
                </div>
            </div>
        @endif

    </div>
</section>

@endsection

