<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Nisa Fashion Control Panel</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#38BDF8',
                            hover: '#0284C7',
                        },
                        darkpanel: '#1E202B',
                        darkcard: '#2B2D42',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col md:flex-row">

    <!-- Mobile Header -->
    <div class="md:hidden bg-[#1E202B] text-white p-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-[#38BDF8] flex items-center justify-center text-slate-900 font-bold">
                <i class="fa-solid fa-gem text-xs"></i>
            </div>
            <span class="font-bold text-sm tracking-wide">Nisa Fashion Admin</span>
        </div>
        <button onclick="document.getElementById('adminSidebar').classList.toggle('hidden')" class="p-2 text-slate-300 hover:text-white">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>
    </div>

    <!-- Admin Sidebar -->
    <aside id="adminSidebar" class="hidden md:flex flex-col w-64 bg-[#1E202B] text-slate-300 min-h-screen shrink-0 border-r border-slate-800">
        
        <!-- Sidebar Brand -->
        <div class="p-6 border-b border-slate-800/80">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#38BDF8] to-[#0284C7] flex items-center justify-center text-white shadow-md">
                    <i class="fa-solid fa-gem text-base"></i>
                </div>
                <div>
                    <h2 class="font-bold text-white tracking-wide text-base">Nisa Fashion</h2>
                    <span class="text-[10px] text-sky-400 font-semibold tracking-wider uppercase">Marketing & Admin</span>
                </div>
            </div>
        </div>

        <!-- Admin Profile Pill -->
        <div class="p-4 mx-4 my-3 rounded-xl bg-slate-800/50 border border-slate-700/50 flex items-center gap-3">
            <img src="{{ Auth::user()->avatar ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&auto=format&fit=crop&q=80' }}" 
                 alt="Nisa" 
                 class="w-10 h-10 rounded-full object-cover border border-sky-400"
                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&auto=format&fit=crop&q=80';">
            <div class="overflow-hidden">
                <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-[11px] text-emerald-400 font-medium flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Online (Owner)
                </p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-4 py-2 space-y-1 text-sm font-medium">
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#38BDF8] text-slate-900 font-bold shadow-md shadow-sky-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                <span>Dashboard Pemasaran</span>
            </a>

            <a href="{{ route('admin.wa-leads') }}" 
               class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.wa-leads') ? 'bg-[#38BDF8] text-slate-900 font-bold shadow-md shadow-sky-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <i class="fa-brands fa-whatsapp w-5 text-center text-emerald-400"></i>
                    <span>Leads WhatsApp</span>
                </div>
                @php $waCount = \App\Models\WaClick::count(); @endphp
                <span class="px-2 py-0.5 text-[10px] rounded-full {{ request()->routeIs('admin.wa-leads') ? 'bg-slate-900 text-white' : 'bg-emerald-500/20 text-emerald-300' }}">
                    {{ $waCount }}
                </span>
            </a>

            <div class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                Manajemen Katalog
            </div>

            <a href="{{ route('admin.categories.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#38BDF8] text-slate-900 font-bold shadow-md shadow-sky-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-layer-group w-5 text-center"></i>
                <span>Kategori Pakaian</span>
            </a>

            <a href="{{ route('admin.products.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.products.*') ? 'bg-[#38BDF8] text-slate-900 font-bold shadow-md shadow-sky-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-vest-patches w-5 text-center"></i>
                <span>Produk Busana</span>
            </a>

            <div class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                Media Promosi & Konten
            </div>

            <a href="{{ route('admin.banners.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.banners.*') ? 'bg-[#38BDF8] text-slate-900 font-bold shadow-md shadow-sky-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-regular fa-images w-5 text-center"></i>
                <span>Banner Promosi</span>
            </a>

            <a href="{{ route('admin.testimonials.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.testimonials.*') ? 'bg-[#38BDF8] text-slate-900 font-bold shadow-md shadow-sky-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-regular fa-comment-dots w-5 text-center"></i>
                <span>Testimoni Pelanggan</span>
            </a>

            <a href="{{ route('admin.blogs.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.blogs.*') ? 'bg-[#38BDF8] text-slate-900 font-bold shadow-md shadow-sky-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-newspaper w-5 text-center"></i>
                <span>Blog Tips Fashion</span>
            </a>
        </nav>

        <!-- Sidebar Footer Action -->
        <div class="p-4 border-t border-slate-800 space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Lihat Web Toko</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white text-xs font-semibold transition">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Admin Topbar -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30 px-6 py-4 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900">@yield('page_title', 'Dashboard')</h1>
                <p class="text-xs text-slate-500">Kelola operasional dan strategi pemasaran digital toko Nisa Fashion</p>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-[#0284C7] bg-slate-100 hover:bg-sky-50 px-3 py-2 rounded-lg transition">
                    <i class="fa-solid fa-eye"></i>
                    <span>Preview Toko</span>
                </a>

                <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                    <span class="text-xs font-bold text-slate-700 hidden sm:inline">Nisa (Administrator)</span>
                    <img src="{{ Auth::user()->avatar ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&auto=format&fit=crop&q=80' }}" 
                         alt="Nisa" 
                         class="w-9 h-9 rounded-full object-cover border border-slate-200 shadow-sm"
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&auto=format&fit=crop&q=80';">
                </div>
            </div>
        </header>

        <!-- Page Body Content -->
        <main class="flex-1 p-6 max-w-7xl w-full mx-auto">
            @include('partials.alerts')
            @yield('content')
        </main>

        <!-- Admin Footer -->
        <footer class="bg-white border-t border-slate-200 px-6 py-4 text-xs text-slate-500 flex flex-col sm:flex-row justify-between items-center gap-2">
            <span>© {{ date('Y') }} Nisa Fashion Back-Office Control Panel.</span>
            <span>Platform Digital Commerce Berbasis Web Sebagai Media Pemasaran Online</span>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>

