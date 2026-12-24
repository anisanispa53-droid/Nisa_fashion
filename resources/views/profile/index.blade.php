@extends('layouts.app')

@section('title', 'Profil Akun - Nisa Fashion')

@section('content')

<div class="bg-gradient-to-b from-sky-50/50 to-white py-10 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-serif text-3xl font-bold text-slate-900">
            Profil Pengguna
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Kelola data akun, informasi kontak, dan keamanan kata sandi Anda.
        </p>
    </div>
</div>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Info Card (4 cols) -->
            <div class="lg:col-span-4 bg-slate-50 p-6 rounded-3xl border border-slate-200 text-center space-y-4">
                <img src="{{ $user->avatar ?? 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&auto=format&fit=crop&q=80' }}" 
                     alt="{{ $user->name }}" 
                     class="w-24 h-24 rounded-full object-cover mx-auto border-4 border-white shadow-md"
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&auto=format&fit=crop&q=80';">
                
                <div>
                    <h3 class="font-serif text-xl font-bold text-slate-900">{{ $user->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    <span class="inline-block mt-2 px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $user->isAdmin() ? 'bg-purple-100 text-purple-700' : 'bg-sky-100 text-[#0284C7]' }}">
                        {{ $user->isAdmin() ? 'Administrator Butik' : 'Pelanggan Setia' }}
                    </span>
                </div>

                <div class="pt-4 border-t border-slate-200 grid grid-cols-2 gap-2 text-left">
                    <a href="{{ route('wishlist.index') }}" class="p-3 rounded-2xl bg-white border border-slate-200/80 hover:border-[#38BDF8] transition">
                        <span class="block text-[11px] text-slate-400">Wishlist</span>
                        <strong class="text-lg text-rose-500">{{ $wishlistCount }}</strong>
                    </a>
                    <a href="{{ route('profile.history') }}" class="p-3 rounded-2xl bg-white border border-slate-200/80 hover:border-[#38BDF8] transition">
                        <span class="block text-[11px] text-slate-400">Minat WA</span>
                        <strong class="text-lg text-[#0284C7]">{{ $userLeadsCount }}</strong>
                    </a>
                </div>
            </div>

            <!-- Right Edit Form (8 cols) -->
            <div class="lg:col-span-8 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
                <h3 class="font-serif text-xl font-bold text-slate-900 mb-6">
                    Perbarui Informasi Akun
                </h3>

                <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nama Lengkap
                        </label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alamat Email (Tidak Dapat Diubah)
                        </label>
                        <input type="email" value="{{ $user->email }}" disabled
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-xs text-slate-500 cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nomor WhatsApp
                        </label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <h4 class="text-sm font-bold text-slate-800 mb-3">Ubah Password (Kosongkan jika tidak ingin ganti)</h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Password Saat Ini
                                </label>
                                <input type="password" name="current_password" placeholder="••••••••" 
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Password Baru
                                </label>
                                <input type="password" name="new_password" placeholder="••••••••" 
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Ulangi Password Baru
                            </label>
                            <input type="password" name="new_password_confirmation" placeholder="••••••••" 
                                   class="w-full sm:w-1/2 px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8]">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="px-8 py-3 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-white font-bold text-xs shadow-md transition">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</section>

@endsection

