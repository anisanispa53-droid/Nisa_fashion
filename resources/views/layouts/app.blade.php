<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nisa Fashion - Platform Digital Commerce Busana Wanita Modern')</title>
    <meta name="description" content="@yield('meta_description', 'Koleksi busana wanita eksklusif: dress anggun, blouse chic, outer stylish, rok kulot, dan hijab berkualitas dari Nisa Fashion.')">

    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
                            light: '#E0F2FE',
                        },
                        darkbox: '#2B2D42',
                        cardbg: '#F8FAFC',
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FFFFFF;
            color: #1E293B;
        }
        h1, h2, h3, .font-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }
        [x-cloak] { display: none !important; }
        
        /* Custom subtle scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F1F5F9;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-white text-slate-800 antialiased min-h-screen flex flex-col selection:bg-[#38BDF8] selection:text-white">

    <!-- Header & Navigation -->
    @include('partials.navbar')

    <!-- Flash Messages / Alerts Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full">
        @include('partials.alerts')
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Floating WhatsApp Action Button -->
    <aside aria-label="WhatsApp Contact Button" class="fixed bottom-6 right-6 z-50 group">
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', env('WHATSAPP_NUMBER', '6281234567890')) }}?text=Halo%20Nisa%20Fashion%2C%20saya%20tertarik%20dengan%20koleksi%20pakaian%20wanita%20Anda." 
           target="_blank" 
           class="flex items-center gap-2.5 bg-emerald-500 hover:bg-emerald-600 text-white pl-4 pr-5 py-3.5 rounded-full shadow-xl shadow-emerald-500/30 transition-all duration-300 hover:scale-105">
            <i class="fa-brands fa-whatsapp text-2xl animate-bounce"></i>
            <span class="text-xs font-bold tracking-wide hidden sm:inline">Pesan via WA (Nisa)</span>
        </a>
    </aside>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Global Scripts -->
    <script>
        // Global Wishlist AJAX Toggle
        function toggleWishlist(productId, btnElement) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(`/wishlist/toggle/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(res => res.json())
            .then(data => {
                const badge = document.getElementById('wishlist-badge');
                if (badge && data.count !== undefined) {
                    badge.innerText = data.count;
                }

                // Ubah icon button jika element ada
                if (btnElement) {
                    const icon = btnElement.querySelector('i');
                    if (icon) {
                        if (data.status === 'added') {
                            icon.classList.remove('fa-regular', 'text-slate-400');
                            icon.classList.add('fa-solid', 'text-rose-500');
                        } else {
                            icon.classList.remove('fa-solid', 'text-rose-500');
                            icon.classList.add('fa-regular', 'text-slate-400');
                        }
                    }
                }

                // Show notification toast
                showToast(data.message, data.status === 'added' ? 'success' : 'info');
            })
            .catch(err => {
                console.error(err);
                // Fallback: Submit form biasa jika AJAX terkendala
                const form = document.getElementById(`wishlist-form-${productId}`);
                if (form) form.submit();
            });
        }

        // Simple lightweight toast
        function showToast(message, type = 'success') {
            const existing = document.getElementById('app-toast');
            if (existing) existing.remove();

            const toast = document.createElement('div');
            toast.id = 'app-toast';
            toast.className = `fixed bottom-20 left-1/2 -translate-x-1/2 z-50 flex items-center gap-3 px-5 py-3 rounded-full text-white text-xs font-semibold shadow-2xl transition-all duration-300 ${type === 'success' ? 'bg-slate-900 border border-sky-400' : 'bg-slate-800'}`;
            toast.innerHTML = `<i class="fa-solid fa-${type === 'success' ? 'circle-check text-sky-400' : 'info-circle text-amber-400'}"></i> <span>${message}</span>`;
            
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    </script>

    @stack('scripts')
</body>
</html>

