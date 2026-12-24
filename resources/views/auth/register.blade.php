@extends('layouts.app')

@section('title', 'Daftar Akun Pelanggan - Nisa Fashion')

@section('content')

<div class="py-16 bg-gradient-to-b from-sky-50/50 via-white to-white flex items-center justify-center min-h-[80vh]">
    <div class="w-full max-w-md mx-auto px-4">
        
        <!-- Register Card -->
        <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-200/50">
            
            <div class="text-center mb-8">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#38BDF8] to-[#0284C7] flex items-center justify-center text-white mx-auto mb-3 shadow-md">
                    <i class="fa-solid fa-gem text-lg"></i>
                </div>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900">
                    Daftar Akun Baru
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Bergabunglah untuk menikmati pengalaman berbelanja busana wanita terbaik.
                </p>
            </div>

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                               placeholder="Nama lengkap Anda" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8] focus:ring-2 focus:ring-[#38BDF8]/20 transition">
                        <i class="fa-regular fa-user text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               placeholder="nama@email.com" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8] focus:ring-2 focus:ring-[#38BDF8]/20 transition">
                        <i class="fa-regular fa-envelope text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nomor WhatsApp (Opsional)
                    </label>
                    <div class="relative">
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                               placeholder="081234567890" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8] focus:ring-2 focus:ring-[#38BDF8]/20 transition">
                        <i class="fa-brands fa-whatsapp text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kata Sandi (Min. 6 Karakter)
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               placeholder="••••••••" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8] focus:ring-2 focus:ring-[#38BDF8]/20 transition">
                        <i class="fa-solid fa-lock text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Ulangi Kata Sandi
                    </label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               placeholder="••••••••" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8] focus:ring-2 focus:ring-[#38BDF8]/20 transition">
                        <i class="fa-solid fa-lock text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 text-xs"></i>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-white font-bold text-xs tracking-wide shadow-md shadow-sky-400/30 transition">
                        Daftar Akun Pelanggan
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 text-center text-xs text-slate-500">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="font-bold text-[#0284C7] hover:underline">
                    Login di sini
                </a>
            </div>

        </div>

    </div>
</div>

@endsection

