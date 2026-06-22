<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 font-mono text-brand-black" x-data="{ mobileFiltersOpen: false }">
    
    <!-- Title Page & Search -->
    <div class="space-y-6 pb-6 border-b-5 border-brand-black">
        <h1 class="text-3xl md:text-5xl font-headline uppercase leading-none">KATALOG MENU</h1>
        
        <!-- Search and Sort Bar -->
        <div class="flex flex-col md:flex-row gap-4">
            <div class="relative flex-grow">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="CARI MAKANAN BRUTAL DI SINI..." class="w-full border-thick p-3 text-base placeholder:text-gray-400 focus:outline-none focus:ring-0 bg-white">
            </div>
            
            <div class="flex gap-2">
                <!-- Sorting Dropdown -->
                <div class="flex items-center border-thick px-3 bg-white">
                    <span class="text-xs font-bold mr-2 uppercase text-gray-500">URUTKAN:</span>
                    <select wire:model.live="sortBy" class="border-0 p-1 font-mono text-sm focus:ring-0 focus:outline-none bg-transparent">
                        <option value="relevansi">RELEVANSI</option>
                        <option value="harga-terendah">HARGA TERENDAH</option>
                        <option value="harga-tertinggi">HARGA TERTINGGI</option>
                        <option value="rating">RATING TERTINGGI</option>
                        <option value="terbaru">TERBARU</option>
                    </select>
                </div>
                
                <!-- Reset Button -->
                <button wire:click="resetFilters" class="p-3 border-thick bg-brand-white hover:bg-brand-black hover:text-brand-white transition-colors font-bold text-sm uppercase">
                    RESET
                </button>

                <!-- Mobile Filter Trigger -->
                <button @click="mobileFiltersOpen = !mobileFiltersOpen" class="md:hidden p-3 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold text-sm uppercase">
                    FILTER <span x-text="mobileFiltersOpen ? '▲' : '▼'"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content Panel (Sidebar Filter + Grid) -->
    <div class="flex flex-col md:flex-row gap-8 mt-8">
        
        <!-- Filter Sidebar (Desktop: Left side, Mobile: Toggleable Box) -->
        <aside class="w-full md:w-64 flex-shrink-0" :class="mobileFiltersOpen ? 'block' : 'hidden md:block'">
            <div class="border-thick p-6 bg-brand-white space-y-6">
                <h2 class="text-lg font-headline uppercase border-b-2 border-brand-black pb-2">FILTER CARI</h2>
                
                <!-- Category Select Checklist -->
                <div class="space-y-2">
                    <span class="text-xs font-bold uppercase block text-gray-500">KATEGORI Makanan</span>
                    <div class="space-y-1">
                        @foreach($categories as $slug => $name)
                            <label class="flex items-center gap-2 text-sm uppercase cursor-pointer">
                                <input type="checkbox" wire:model.live="selectedCategories" value="{{ $slug }}" class="w-5 h-5 border-3 border-brand-black rounded-none checked:bg-brand-black focus:ring-0">
                                <span class="font-bold">{{ $name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Price Range Box Inputs -->
                <div class="space-y-2">
                    <span class="text-xs font-bold uppercase block text-gray-500">RENTANG HARGA (Rp)</span>
                    <div class="flex gap-2 items-center">
                        <input wire:model.live.debounce.500ms="priceMin" type="number" placeholder="MIN" class="w-full border-2 border-brand-black p-2 text-xs placeholder:text-gray-400 focus:outline-none">
                        <span class="text-xs font-bold">-</span>
                        <input wire:model.live.debounce.500ms="priceMax" type="number" placeholder="MAKS" class="w-full border-2 border-brand-black p-2 text-xs placeholder:text-gray-400 focus:outline-none">
                    </div>
                </div>

                <!-- Rating minimum radio buttons -->
                <div class="space-y-2">
                    <span class="text-xs font-bold uppercase block text-gray-500">BINTANG SELEKTOR</span>
                    <div class="space-y-1">
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="radio" wire:model.live="minRating" value="" name="rating" class="w-5 h-5 border-3 border-brand-black focus:ring-0">
                            <span class="font-bold">SEMUA BINTANG</span>
                        </label>
                        @foreach([4.5, 4.0, 3.5] as $rate)
                            <label class="flex items-center gap-2 text-sm cursor-pointer">
                                <input type="radio" wire:model.live="minRating" value="{{ $rate }}" name="rating" class="w-5 h-5 border-3 border-brand-black focus:ring-0">
                                <span class="font-bold">⭐ {{ number_format($rate, 1) }}+</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Labels Checklist -->
                <div class="space-y-2">
                    <span class="text-xs font-bold uppercase block text-gray-500">LABEL DIET</span>
                    <div class="space-y-1">
                        @foreach(['Halal', 'Vegetarian', 'Vegan', 'Bebas Gluten'] as $label)
                            <label class="flex items-center gap-2 text-sm uppercase cursor-pointer">
                                <input type="checkbox" wire:model.live="dietLabels" value="{{ $label }}" class="w-5 h-5 border-3 border-brand-black rounded-none checked:bg-brand-black focus:ring-0">
                                <span class="font-bold">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Reset Filter CTA -->
                <button wire:click="resetFilters" class="w-full py-2 border-2 border-brand-black bg-brand-white hover:bg-brand-black hover:text-brand-white transition-colors text-xs font-bold uppercase">
                    BERSIHKAN FILTER
                </button>
            </div>
        </aside>

        <!-- Product Listing Grid Area -->
        <div class="flex-grow space-y-8">
            <div class="flex justify-between items-center text-xs font-bold text-gray-500 border-b border-brand-black pb-2">
                <span>DITEMUKAN: {{ $totalCount }} PRODUK MAKANAN</span>
                <span class="font-mono text-gray-400">PAGE SIZE: {{ count($products) }} OF {{ $totalCount }}</span>
            </div>

            @if(empty($products))
                <!-- Empty State -->
                <div class="border-thick p-12 bg-white text-center flex flex-col items-center justify-center space-y-4">
                    <span class="text-5xl">🥫</span>
                    <h3 class="text-xl font-headline uppercase">TIADA HASIL DITEMUKAN</h3>
                    <p class="text-sm text-gray-500 font-sans max-w-md">Kami tidak menemukan makanan yang sesuai dengan kata kunci atau filter Anda. Silakan bersihkan pencarian atau atur ulang filter.</p>
                    <button wire:click="resetFilters" class="px-6 py-3 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold uppercase text-sm">
                        ULANGI FILTER KEMBALI
                    </button>
                </div>
            @else
                <!-- Grid list -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div class="border-thick bg-brand-white flex flex-col justify-between transition-transform hover:-translate-y-1 relative">
                            <!-- Image -->
                            <a href="/menu/{{ $product['slug'] }}">
                                <div class="w-full h-48 border-b-3 border-brand-black bg-brand-black flex items-center justify-center text-brand-white p-4 text-center">
                                    <span class="font-headline text-lg uppercase tracking-wide">{{ $product['name'] }}</span>
                                </div>
                            </a>

                            <!-- Body -->
                            <div class="p-4 space-y-2 flex-grow flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-center">
                                        <span class="font-mono text-xs text-gray-500 uppercase">{{ $categories[$product['category']] }}</span>
                                        <span class="border border-brand-black px-1.5 py-0.5 text-[9px] font-bold bg-gray-100 uppercase">🕐 {{ $product['estimated_time'] }} MIN</span>
                                    </div>
                                    <a href="/menu/{{ $product['slug'] }}" class="block hover:text-brand-blue">
                                        <h3 class="font-headline text-sm uppercase line-clamp-1 mt-1">{{ $product['name'] }}</h3>
                                    </a>
                                    
                                    <!-- Rating -->
                                    <div class="flex items-center gap-1 font-mono text-xs text-gray-600 mt-1">
                                        <span>★</span>
                                        <span class="font-bold">{{ $product['rating'] }}</span>
                                        <span>({{ $product['review_count'] }} ulasan)</span>
                                    </div>
                                    
                                    <!-- Diet labels -->
                                    <div class="flex flex-wrap gap-1 mt-2">
                                        @foreach($product['diet_labels'] as $label)
                                            <span class="border border-brand-black text-[9px] font-bold px-1 uppercase bg-white">
                                                {{ $label }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-brand-black flex items-end justify-between">
                                    <div class="font-mono">
                                        @if($product['discount_price'])
                                            <span class="text-xs text-gray-400 line-through block">Rp{{ number_format($product['price'], 0, ',', '.') }}</span>
                                            <span class="text-base font-bold text-brand-error">Rp{{ number_format($product['discount_price'], 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-base font-bold">Rp{{ number_format($product['price'], 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                    <a href="/menu/{{ $product['slug'] }}" class="p-2 border-2 border-brand-black bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold text-xs uppercase font-mono">
                                        DETAIL
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Load More Button -->
                @if($hasMore)
                    <div class="pt-6">
                        <button wire:click="loadMore" class="w-full py-4 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors text-center font-bold tracking-widest text-sm uppercase">
                            MUAT LEBIH BANYAK MENU PILIHAN ➔
                        </button>
                    </div>
                @endif
            @endif
        </div>

    </div>
</div>
