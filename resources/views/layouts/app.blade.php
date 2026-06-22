<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'FoodEats' }}</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="FoodEats - Platform Pesan Antar Makanan Tercepat dan Paling Brutal. Tanpa rounded corner, tanpa shadow, hanya rasa yang jujur.">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-brand-white text-brand-black font-sans min-h-screen flex flex-col antialiased">
    
    <div x-data="{ mobileMenuOpen: false, cartSidebarOpen: false }" @show-cart.window="cartSidebarOpen = true" class="relative flex flex-col min-h-screen">
        
        <!-- Navbar -->
        <header class="sticky top-0 z-50 bg-brand-white border-b-3 border-brand-black">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                
                <!-- Logo -->
                <div class="flex items-center gap-8">
                    <a href="/" class="text-2xl font-headline uppercase tracking-wider text-brand-black hover:text-brand-blue transition-colors">
                        FoodEats
                    </a>
                    
                    <!-- Desktop Nav Links -->
                    <nav class="hidden md:flex items-center gap-6 font-mono text-sm uppercase font-semibold">
                        <a href="/menu" class="hover:text-brand-blue hover:underline">MENU</a>
                        <a href="/orders" class="hover:text-brand-blue hover:underline">PESANAN SAYA</a>
                        <a href="/profile" class="hover:text-brand-blue hover:underline">PROFIL</a>
                    </nav>
                </div>
                
                <!-- Actions -->
                <div class="flex items-center gap-4">
                    <!-- Search Bar Shortcut -->
                    <a href="/menu" class="p-2 border-3 border-brand-black hover:bg-brand-black hover:text-brand-white transition-colors" title="Cari Menu">
                        <span class="font-mono font-bold">🔍 CARI</span>
                    </a>
                    
                    <!-- Cart Indicator -->
                    <button @click="cartSidebarOpen = true" class="p-2 border-3 border-brand-black bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-mono font-bold flex items-center gap-2">
                        <span>🛒 KERANJANG</span>
                        <span class="bg-brand-error text-brand-white px-2 py-0.5 border-2 border-brand-black text-xs">
                            @livewire('cart-badge')
                        </span>
                    </button>
                    
                    <!-- Auth Link -->
                    @if(session()->has('user_name'))
                        <div class="hidden sm:flex items-center gap-3 font-mono text-xs">
                            <span class="font-bold border-b-2 border-brand-black">👤 {{ session('user_name') }}</span>
                            <a href="/logout" class="text-brand-error font-bold hover:underline">LOGOUT</a>
                        </div>
                    @else
                        <a href="/login" class="hidden sm:inline-block p-2 border-3 border-brand-black hover:bg-brand-black hover:text-brand-white transition-colors font-mono font-bold">
                            LOGIN
                        </a>
                    @endif
                    
                    <!-- Mobile Menu Hamburger -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 border-3 border-brand-black hover:bg-brand-black hover:text-brand-white transition-colors">
                        <span x-show="!mobileMenuOpen" class="font-mono font-bold">☰</span>
                        <span x-show="mobileMenuOpen" class="font-mono font-bold">✕</span>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu Dropdown -->
            <div x-show="mobileMenuOpen" x-transition class="md:hidden border-t-3 border-brand-black bg-brand-white font-mono uppercase text-lg" style="display: none;">
                <nav class="flex flex-col border-b-3 border-brand-black">
                    <a href="/menu" @click="mobileMenuOpen = false" class="p-4 border-b border-brand-black hover:bg-brand-black hover:text-brand-white">🍔 MENU</a>
                    <a href="/orders" @click="mobileMenuOpen = false" class="p-4 border-b border-brand-black hover:bg-brand-black hover:text-brand-white">📋 PESANAN SAYA</a>
                    <a href="/profile" @click="mobileMenuOpen = false" class="p-4 border-b border-brand-black hover:bg-brand-black hover:text-brand-white">👤 PROFIL</a>
                    @if(session()->has('user_name'))
                        <div class="p-4 bg-gray-100 flex justify-between items-center text-sm">
                            <span class="font-bold">👤 {{ session('user_name') }}</span>
                            <a href="/logout" class="text-brand-error font-bold hover:underline">LOGOUT</a>
                        </div>
                    @else
                        <a href="/login" @click="mobileMenuOpen = false" class="p-4 hover:bg-brand-black hover:text-brand-white">🔑 LOGIN / DAFTAR</a>
                    @endif
                </nav>
            </div>
        </header>

        <!-- Slide-out Cart Sidebar Overlay -->
        <div x-show="cartSidebarOpen" class="fixed inset-0 z-50 overflow-hidden" style="display: none;" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-brand-black/75 transition-opacity" @click="cartSidebarOpen = false"></div>
            
            <div class="absolute inset-y-0 right-0 max-w-full flex">
                <div class="w-screen max-w-md border-l-5 border-brand-black bg-brand-white flex flex-col">
                    <div class="p-6 border-b-3 border-brand-black flex items-center justify-between bg-brand-black text-brand-white">
                        <h2 class="text-lg font-headline uppercase">KERANJANG BELANJA</h2>
                        <button @click="cartSidebarOpen = false" class="p-1 border-2 border-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-mono font-bold text-sm">
                            ✕ TUTUP
                        </button>
                    </div>
                    
                    <div class="flex-1 overflow-y-auto">
                        @livewire('cart-sidebar')
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <main id="main-content" class="flex-grow">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="mt-auto bg-brand-black text-brand-white border-t-5 border-brand-black font-mono">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h3 class="text-xl font-headline uppercase text-brand-white mb-4">FOODEATS</h3>
                        <p class="text-sm text-gray-400 font-sans max-w-xs">
                            Pesan makanan cepat saji dengan desain mentah, jujur, tanpa pemanis buatan. Raw brutalism delivery.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-md font-bold uppercase mb-4 text-brand-white">NAVIGASI UTAMA</h4>
                        <ul class="space-y-2 text-sm uppercase">
                            <li><a href="/menu" class="hover:underline hover:text-brand-blue">🍔 Menu Makanan</a></li>
                            <li><a href="/orders" class="hover:underline hover:text-brand-blue">📋 Pesanan Saya</a></li>
                            <li><a href="/profile" class="hover:underline hover:text-brand-blue">👤 Profil Pengguna</a></li>
                            <li><a href="/login" class="hover:underline hover:text-brand-blue">🔑 Login Member</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-md font-bold uppercase mb-4 text-brand-white">DESIGN STATEMENT</h4>
                        <p class="text-xs text-gray-400 font-sans leading-relaxed">
                            Menerapkan RawBlock Design System: 0px Border-Radius. No Shadows. Inverted hover states. Thick borders. Typografi Archivo Black & Space Mono.
                        </p>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-8 pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-500">
                    <p>© 2026 FOODEATS. SELURUH HAK DILINDUNGI. NO SHADOWS ALLOWED.</p>
                    <p class="mt-2 sm:mt-0">DIBUAT DENGAN BRUTAL & BANGGA</p>
                </div>
            </div>
        </footer>

        <!-- Toast Notifications Global Container -->
        @livewire('toast-notifications')

    </div>
    
    @livewireScripts
</body>
</html>
