@php
    $wishlistCount = count(session('wishlist', []));
@endphp

<!-- Top Notification Bar -->
<div class="bg-gradient-to-r from-slate-900 via-[#2B2D42] to-slate-900 text-white text-xs py-2 px-4">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
        <div class="flex items-center gap-2">
            <span class="bg-[#38BDF8] text-slate-900 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Hot Promo</span>
            <span>Spesial Bulan Ini: Diskon s/d 50% Koleksi Busana Wanita Terbaru!</span>
        </div>
        <div class="flex items-center gap-4 text-slate-300">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', env('WHATSAPP_NUMBER', '6281234567890')) }}" target="_blank" class="hover:text-[#38BDF8] flex items-center gap-1 transition">
                <i class="fa-brands fa-whatsapp text-emerald-400"></i>
                <span>WA Order: +62 812-3456-7890 (Mbak Nisa)</span>
            </a>
            <span class="hidden md:inline text-slate-500">|</span>
            <span class="hidden md:inline"><i class="fa-solid fa-store mr-1 text-[#38BDF8]"></i> Jam Buka: 08.00 - 21.00 WIB</span>
        </div>
    </div>
</div>

<!-- Main Header & Navigation -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-sm transition-all duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 gap-4">
            
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-full bg-gradient-to-br from-[#38BDF8] to-[#0284C7] flex items-center justify-center text-white shadow-md shadow-sky-100 group-hover:scale-105 transition-transform duration-300">
                    <i class="fa-solid fa-gem text-lg"></i>
                </div>
                <div>
                    <span class="font-serif text-2xl font-bold tracking-tight text-slate-900 group-hover:text-[#0284C7] transition">
                        Nisa<span class="text-[#38BDF8]">.</span>Fashion
                    </span>
                    <span class="block text-[10px] uppercase tracking-widest text-slate-400 font-semibold -mt-1">
                        Women's Exclusive Boutique
                    </span>
                </div>
            </a>

            <!-- Search Bar (Desktop) -->
            <div class="hidden lg:flex flex-1 max-w-md mx-6">
                <form action="{{ route('products.index') }}" method="GET" class="w-full relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari dress, blouse, kulot, outer..." 
                        class="w-full pl-11 pr-4 py-2.5 rounded-full border border-slate-200 bg-slate-50 text-sm focus:bg-white focus:outline-none focus:border-[#38BDF8] focus:ring-2 focus:ring-[#38BDF8]/20 transition-all placeholder:text-slate-400">
                    <button type="submit" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-[#0284C7] transition">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </button>
                </form>
            </div>

            <!-- Navigation Links (Desktop) -->
            <nav class="hidden md:flex items-center space-x-7 text-sm font-semibold text-slate-600">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-[#0284C7] font-bold' : 'hover:text-[#0284C7]' }} transition py-1">
                    Home
                </a>
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.index') ? 'text-[#0284C7] font-bold' : 'hover:text-[#0284C7]' }} transition py-1">
                    Katalog
                </a>
                <a href="{{ route('promo') }}" class="{{ request()->routeIs('promo') ? 'text-[#0284C7] font-bold' : 'hover:text-[#0284C7]' }} transition py-1 relative">
                    Promo
                    <span class="absolute -top-2 -right-3 px-1.5 py-0.2 bg-rose-500 text-[9px] text-white font-bold rounded-full animate-pulse">UP TO 50%</span>
                </a>
                <a href="{{ route('blogs.index') }}" class="{{ request()->routeIs('blogs.*') ? 'text-[#0284C7] font-bold' : 'hover:text-[#0284C7]' }} transition py-1">
                    Blog
                </a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-[#0284C7] font-bold' : 'hover:text-[#0284C7]' }} transition py-1">
                    Tentang Nisa
                </a>
            </nav>

            <!-- Action Buttons (Wishlist & Auth) -->
            <div class="flex items-center gap-3">
                
                <!-- Wishlist Button -->
                <a href="{{ route('wishlist.index') }}" class="relative p-2.5 rounded-full text-slate-600 hover:text-rose-500 hover:bg-rose-50 transition" title="Daftar Impian">
                    <i class="fa-regular fa-heart text-xl"></i>
                    <span id="wishlist-badge" class="absolute -top-1 -right-1 w-5 h-5 bg-rose-500 text-white text-[11px] font-bold rounded-full flex items-center justify-center shadow-sm">
                        {{ $wishlistCount }}
                    </span>
                </a>

                @auth
                    <!-- User Dropdown Menu -->
                    <div class="relative" x-data="{ open: false }" id="userMenu">
                        <button onclick="toggleUserDropdown()" class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-slate-200 hover:border-[#38BDF8] bg-slate-50 transition">
                            <img src="{{ Auth::user()->avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80' }}" 
                                alt="{{ Auth::user()->name }}" 
                                class="w-8 h-8 rounded-full object-cover border border-white shadow-sm"
                                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80';">
                            <span class="text-xs font-semibold text-slate-700 max-w-[90px] truncate hidden sm:inline">{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                        </button>

                        <div id="dropdownContent" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="text-xs text-slate-400">Masuk sebagai</p>
                                <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-semibold rounded-full {{ Auth::user()->isAdmin() ? 'bg-purple-100 text-purple-700' : 'bg-sky-100 text-sky-700' }}">
                                    {{ Auth::user()->isAdmin() ? 'Admin / Pemilik Toko' : 'Pelanggan' }}
                                </span>
                            </div>

                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-purple-700 font-semibold hover:bg-purple-50 transition">
                                    <i class="fa-solid fa-gauge-high w-4"></i>
                                    <span>Dashboard Admin</span>
                                </a>
                            @endif

                            <a href="{{ route('profile.index') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition">
                                <i class="fa-regular fa-user w-4 text-slate-400"></i>
                                <span>Profil Akun</span>
                            </a>

                            <a href="{{ route('profile.history') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition">
                                <i class="fa-solid fa-clock-rotate-left w-4 text-slate-400"></i>
                                <span>Riwayat Minat & WA</span>
                            </a>

                            <a href="{{ route('wishlist.index') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition">
                                <i class="fa-regular fa-heart w-4 text-slate-400"></i>
                                <span>Daftar Impian ({{ $wishlistCount }})</span>
                            </a>

                            <div class="border-t border-slate-100 my-1"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 transition font-medium text-left">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-4"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-slate-200 text-xs font-bold text-slate-700 hover:border-[#38BDF8] hover:text-[#0284C7] hover:bg-sky-50/50 transition">
                        <i class="fa-regular fa-user text-sm"></i>
                        <span>Login</span>
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center px-4 py-2 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-white text-xs font-bold shadow-md shadow-sky-200 transition">
                        Daftar
                    </a>
                @endauth

                <!-- Mobile Menu Button -->
                <button type="button" onclick="toggleMobileNav()" class="md:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Search Form -->
        <div class="lg:hidden pb-4">
            <form action="{{ route('products.index') }}" method="GET" class="relative">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari dress, blouse, kulot, outer..." 
                    class="w-full pl-10 pr-4 py-2 rounded-full border border-slate-200 bg-slate-50 text-xs focus:bg-white focus:outline-none focus:border-[#38BDF8]">
                <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </button>
            </form>
        </div>

        <!-- Mobile Nav Menu (Toggled) -->
        <div id="mobileNavMenu" class="hidden md:hidden border-t border-slate-100 py-3 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-sky-50 text-[#0284C7]' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fa-solid fa-house w-6 text-slate-400"></i> Home
            </a>
            <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('products.*') ? 'bg-sky-50 text-[#0284C7]' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fa-solid fa-tags w-6 text-slate-400"></i> Katalog Produk
            </a>
            <a href="{{ route('promo') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('promo') ? 'bg-sky-50 text-[#0284C7]' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fa-solid fa-percent w-6 text-slate-400"></i> Promo Spesial
            </a>
            <a href="{{ route('blogs.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('blogs.*') ? 'bg-sky-50 text-[#0284C7]' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fa-solid fa-newspaper w-6 text-slate-400"></i> Blog Tips Fashion
            </a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('about') ? 'bg-sky-50 text-[#0284C7]' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fa-solid fa-circle-info w-6 text-slate-400"></i> Tentang Nisa Fashion
            </a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('contact') ? 'bg-sky-50 text-[#0284C7]' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fa-solid fa-phone w-6 text-slate-400"></i> Hubungi Kami
            </a>
        </div>
    </div>
</header>

<script>
    function toggleUserDropdown() {
        const el = document.getElementById('dropdownContent');
        if (el) el.classList.toggle('hidden');
    }
    function toggleMobileNav() {
        const el = document.getElementById('mobileNavMenu');
        if (el) el.classList.toggle('hidden');
    }
    window.addEventListener('click', function(e) {
        const menu = document.getElementById('userMenu');
        const content = document.getElementById('dropdownContent');
        if (menu && content && !menu.contains(e.target)) {
            content.classList.add('hidden');
        }
    });
</script>

