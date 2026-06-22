<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 font-mono text-brand-black pb-24 md:pb-8">
    
    <!-- Breadcrumbs -->
    <nav class="text-xs uppercase font-bold text-gray-500 mb-6 flex gap-2">
        <a href="/" class="hover:underline hover:text-brand-blue">BERANDA</a>
        <span>/</span>
        <a href="/menu" class="hover:underline hover:text-brand-blue">MENU</a>
        <span>/</span>
        <span class="text-brand-black">{{ $product['name'] }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        
        <!-- Left Column: Image Area -->
        <div class="space-y-4">
            <div class="w-full h-[320px] md:h-[480px] bg-brand-black text-brand-white border-heavy flex items-center justify-center p-6 text-center">
                <div class="space-y-4">
                    <span class="text-6xl">
                        @if($product['category'] === 'pizza-pasta') 🍕
                        @elseif($product['category'] === 'mie-nasi') 🍜
                        @elseif($product['category'] === 'ayam-daging') 🍗
                        @elseif($product['category'] === 'salad-sehat') 🥗
                        @else ☕
                        @endif
                    </span>
                    <h2 class="font-headline text-2xl md:text-3xl uppercase tracking-wider leading-tight">{{ $product['name'] }}</h2>
                </div>
            </div>
            
            <div class="grid grid-cols-4 gap-2">
                @for($i = 0; $i < 4; $i++)
                    <div class="border-thick p-2 bg-brand-black text-brand-white text-center cursor-pointer text-xs font-bold uppercase hover:bg-brand-white hover:text-brand-black">
                        PHOTO 0{{ $i + 1 }}
                    </div>
                @endfor
            </div>
        </div>

        <!-- Right Column: Product Operations -->
        <div class="space-y-6">
            
            <!-- Header Product Info -->
            <div class="space-y-2 border-b-3 border-brand-black pb-4">
                <span class="bg-brand-black text-brand-white px-2 py-0.5 text-xs font-bold uppercase">{{ $categories[$product['category']] }}</span>
                <h1 class="text-3xl md:text-4xl font-headline uppercase leading-none mt-2">{{ $product['name'] }}</h1>
                
                <div class="flex items-center gap-4 text-sm font-bold text-gray-600 mt-2">
                    <span>⭐ {{ $product['rating'] }} ({{ $product['review_count'] }} ulasan)</span>
                    <span>🕐 Estimasi: {{ $product['estimated_time'] }} menit</span>
                </div>
            </div>

            <!-- Description -->
            <div class="font-sans text-sm text-gray-700 leading-relaxed">
                {{ $product['description'] }}
            </div>

            <!-- Variants selector -->
            @foreach($product['variants'] as $vKey => $options)
                <div class="space-y-2 border-t border-brand-black pt-4">
                    <label class="text-xs font-bold uppercase block text-gray-500">PILIH {{ $vKey }}</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($options as $option)
                            <button wire:click="selectVariant('{{ $vKey }}', '{{ $option }}')" class="px-4 py-2 border-thick text-xs font-bold uppercase transition-colors"
                                    :class="'{{ $selectedVariant[$vKey] ?? '' }}' === '{{ $option }}' ? 'bg-brand-black text-brand-white' : 'bg-brand-white text-brand-black hover:bg-gray-100'">
                                {{ $option }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Addons Selector checkboxes -->
            @if(!empty($product['addons']))
                <div class="space-y-2 border-t border-brand-black pt-4">
                    <label class="text-xs font-bold uppercase block text-gray-500">TAMBAHAN / TOPPING (OPSIONAL)</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach($product['addons'] as $addon)
                            <label class="flex items-center justify-between p-3 border-2 border-brand-black cursor-pointer bg-white">
                                <span class="flex items-center gap-2 text-xs font-bold uppercase">
                                    <input type="checkbox" wire:model.live="selectedAddonIds" value="{{ $addon['id'] }}" class="w-5 h-5 border-3 border-brand-black rounded-none checked:bg-brand-black focus:ring-0">
                                    <span>{{ $addon['name'] }}</span>
                                </span>
                                <span class="text-xs font-bold font-mono">+Rp{{ number_format($addon['price'], 0, ',', '.') }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Kitchen notes -->
            <div class="space-y-2 border-t border-brand-black pt-4">
                <label class="text-xs font-bold uppercase block text-gray-500">CATATAN UNTUK DAPUR</label>
                <textarea wire:model="notes" placeholder="CONTOH: TIDAK PEDAS, EXTRA KECAP, DLL." rows="2" class="w-full border-thick p-3 text-xs placeholder:text-gray-400 focus:outline-none focus:ring-0 bg-white font-mono uppercase"></textarea>
            </div>

            <!-- Interactive Actions & Pricing Desktop -->
            <div class="border-t-3 border-brand-black pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <!-- Quantity selector -->
                <div class="flex items-center border-thick font-bold text-lg">
                    <button wire:click="decrementQty" class="px-4 py-2 bg-gray-100 border-r-3 border-brand-black hover:bg-brand-black hover:text-brand-white transition-colors">-</button>
                    <span class="px-6 py-2 bg-brand-white font-mono">{{ $quantity }}</span>
                    <button wire:click="incrementQty" class="px-4 py-2 bg-gray-100 border-l-3 border-brand-black hover:bg-brand-black hover:text-brand-white transition-colors">+</button>
                </div>

                <!-- Add to Cart CTA -->
                <button wire:click="addToCart" class="flex-grow w-full sm:w-auto py-4 px-8 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold tracking-widest text-sm uppercase flex items-center justify-center gap-2">
                    <span>TAMBAH KE KERANJANG</span>
                    <span class="border-l border-brand-white pl-2">Rp{{ number_format($totalPricePreview, 0, ',', '.') }}</span>
                </button>
            </div>

        </div>
    </div>

    <!-- Testimonial / Review List inside Details -->
    <section class="mt-16 space-y-6 border-t-5 border-brand-black pt-12">
        <h3 class="text-xl font-headline uppercase border-b-2 border-brand-black pb-2">Ulasan Pembeli ({{ $product['review_count'] }})</h3>
        
        <div class="space-y-4">
            <div class="border-thick p-4 bg-brand-white space-y-2">
                <div class="flex justify-between items-center text-xs font-bold">
                    <span>👤 RAFI M.</span>
                    <span class="text-brand-success">⭐⭐⭐⭐⭐ 5.0</span>
                </div>
                <p class="text-sm font-sans text-gray-700">"Porsi gila sangat memuaskan, sangat kenyang dan rasanya tidak main-main. Rempahnya kuat dan pedasnya pas."</p>
                <span class="text-[10px] text-gray-400 block font-mono uppercase">POSTED ON 20 JUNI 2026</span>
            </div>
            
            <div class="border-thick p-4 bg-brand-white space-y-2">
                <div class="flex justify-between items-center text-xs font-bold">
                    <span>👤 SARI W.</span>
                    <span class="text-brand-success">⭐⭐⭐⭐☆ 4.0</span>
                </div>
                <p class="text-sm font-sans text-gray-700">"Anak-anak suka sekali dengan rotinya. Lain kali mau pesan lagi tapi dikurangi tingkat pedasnya. Recommended!"</p>
                <span class="text-[10px] text-gray-400 block font-mono uppercase">POSTED ON 18 JUNI 2026</span>
            </div>
        </div>
    </section>

    <!-- Similar Products -->
    <section class="mt-16 space-y-6 border-t-5 border-brand-black pt-12">
        <h3 class="text-xl font-headline uppercase border-b-2 border-brand-black pb-2">MUNGKIN KAMU SUKA</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            @foreach($similarProducts as $item)
                <div class="border-thick bg-brand-white flex flex-col justify-between transition-transform hover:-translate-y-1">
                    <a href="/menu/{{ $item['slug'] }}">
                        <div class="w-full h-40 border-b border-brand-black bg-brand-black flex items-center justify-center text-brand-white p-4 text-center text-xs uppercase font-headline">
                            {{ $item['name'] }}
                        </div>
                    </a>
                    <div class="p-4 space-y-2">
                        <span class="font-mono text-xs text-gray-500 uppercase">{{ $categories[$item['category']] }}</span>
                        <a href="/menu/{{ $item['slug'] }}" class="block font-headline text-sm uppercase hover:text-brand-blue line-clamp-1">{{ $item['name'] }}</a>
                        <div class="flex justify-between items-center pt-2 border-t border-brand-black">
                            <span class="font-bold text-sm">Rp{{ number_format($item['discount_price'] ?? $item['price'], 0, ',', '.') }}</span>
                            <a href="/menu/{{ $item['slug'] }}" class="px-2 py-1 border border-brand-black bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors text-xs font-bold uppercase">Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Sticky Mobile Bottom Bar Action -->
    <div class="fixed bottom-0 inset-x-0 bg-brand-white border-t-5 border-brand-black p-4 z-40 md:hidden flex justify-between items-center gap-4">
        <!-- Quantity -->
        <div class="flex items-center border-2 border-brand-black font-bold">
            <button wire:click="decrementQty" class="px-3 py-1.5 bg-gray-100 border-r-2 border-brand-black hover:bg-brand-black hover:text-brand-white transition-colors">-</button>
            <span class="px-4 py-1.5 bg-brand-white font-mono text-sm">{{ $quantity }}</span>
            <button wire:click="incrementQty" class="px-3 py-1.5 bg-gray-100 border-l-2 border-brand-black hover:bg-brand-black hover:text-brand-white transition-colors">+</button>
        </div>

        <!-- Submit Button -->
        <button wire:click="addToCart" class="flex-grow py-3 px-4 border-2 border-brand-black bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-1">
            <span>TAMBAH</span>
            <span>Rp{{ number_format($totalPricePreview, 0, ',', '.') }}</span>
        </button>
    </div>

</div>
