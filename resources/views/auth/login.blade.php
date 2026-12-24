@extends('layouts.app')

@section('title', 'Login Akun - Nisa Fashion')

@section('content')

<div class="py-16 bg-gradient-to-b from-sky-50/50 via-white to-white flex items-center justify-center min-h-[75vh]">
    <div class="w-full max-w-md mx-auto px-4">
        
        <!-- Login Card -->
        <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-200/50">
            
            <!-- Logo & Heading -->
            <div class="text-center mb-8">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#38BDF8] to-[#0284C7] flex items-center justify-center text-white mx-auto mb-3 shadow-md">
                    <i class="fa-solid fa-gem text-lg"></i>
                </div>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900">
                    Masuk ke Akun
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Silakan masuk untuk mengelola toko atau melihat riwayat minat belanja Anda.
                </p>
            </div>

            <!-- Demo Account Helper Box -->
            <div class="mb-6 p-3.5 rounded-2xl bg-sky-50 border border-sky-100 text-xs text-slate-600 space-y-1.5">
                <div class="flex items-center gap-1.5 font-bold text-[#0284C7]">
                    <i class="fa-solid fa-key"></i>
                    <span>Akun Demo Tersedia:</span>
                </div>
                <div class="flex flex-col gap-1 text-[11px]">
                    <div class="flex justify-between items-center bg-white p-1.5 rounded-lg border border-sky-100">
                        <span><strong>Admin:</strong> nisa@nisafashion.com</span>
                        <button type="button" onclick="fillCreds('nisa@nisafashion.com', 'password123')" class="text-[#0284C7] font-bold hover:underline">Gunakan</button>
                    </div>
                    <div class="flex justify-between items-center bg-white p-1.5 rounded-lg border border-sky-100">
                        <span><strong>User:</strong> customer@gmail.com</span>
                        <button type="button" onclick="fillCreds('customer@gmail.com', 'password123')" class="text-[#0284C7] font-bold hover:underline">Gunakan</button>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="nama@email.com" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8] focus:ring-2 focus:ring-[#38BDF8]/20 transition">
                        <i class="fa-regular fa-envelope text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kata Sandi (Password)
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               placeholder="••••••••" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#38BDF8] focus:ring-2 focus:ring-[#38BDF8]/20 transition">
                        <i class="fa-solid fa-lock text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 text-xs"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                        <input type="checkbox" name="remember" class="rounded text-[#38BDF8] focus:ring-0">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-white font-bold text-xs tracking-wide shadow-md shadow-sky-400/30 transition">
                        Masuk Sekarang
                    </button>
                </div>
            </form>

            <!-- Register Link -->
            <div class="mt-8 pt-6 border-t border-slate-100 text-center text-xs text-slate-500">
                Belum memiliki akun pelanggan? 
                <a href="{{ route('register') }}" class="font-bold text-[#0284C7] hover:underline">
                    Daftar di sini
                </a>
            </div>

        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    function fillCreds(email, pass) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = pass;
    }
</script>
@endpush

