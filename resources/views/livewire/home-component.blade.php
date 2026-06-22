<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">
    
    <!-- Hero Carousel Section -->
    <section aria-label="Promo Banner">
        <div x-data="{ 
            active: 0,
            slides: [
                { title: 'MAKANAN CEPAT, DESAIN LAMBAT', desc: 'Nikmati Pizza Pepperoni Brutal kami dengan tumpukan pepperoni sapi pilihan dan mozzarella melimpah.', link: '/menu/pizza-pepperoni-brutal' },
                { title: 'DOUBLE BEEF DOUBLE SMASH', desc: 'Burger Double Smash Black dengan roti arang bambu premium dan dua beef patty tipis garing.', link: '/menu/burger-double-smash-black' },
                { title: 'ES KOPI AREN GULA GANDA', desc: 'Espresso ganda, susu segar kental, dan gula aren organik cair kental gurih legit.', link: '/menu/es-kopi-susu-aren-brutal' }
            ],
            paused: false,
            init() {
                setInterval(() => {
                    if(!this.paused) {
                        this.active = (this.active + 1) % this.slides.length;
                    }
                }, 5000);
            }
        }" 
        @mouseenter="paused = true" 
        @mouseleave="paused = false"
        class="border-heavy p-8 md:p-16 bg-brand-black text-brand-white relative min-h-[320px] flex flex-col justify-between">
            <template x-for="(slide, index) in slides" :key="index">
                <div x-show="active === index" x-transition.opacity class="space-y-6">
                    <span class="inline-block bg-brand-error text-brand-white px-3 py-1 font-mono text-xs font-bold uppercase tracking-widest border-2 border-brand-white">PROMO HARI INI</span>
                    <h1 class="text-3xl md:text-6xl font-headline uppercase leading-none" x-text="slide.title"></h1>
                    <p class="text-sm md:text-lg font-sans max-w-2xl text-gray-400" x-text="slide.desc"></p>
                    <div>
                        <a :href="slide.link" class="inline-block px-6 py-3 border-thick border-white bg-brand-white text-brand-black font-mono font-bold uppercase hover:bg-brand-black hover:text-brand-white hover:border-white transition-colors">
                            PESAN SEKARANG ➔
                        </a>
                    </div>
                </div>
            </template>
            
            <!-- Indicators / Controls -->
            <div class="flex items-center justify-between mt-8 border-t border-gray-800 pt-6">
                <div class="flex gap-2">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button @click="active = index" class="w-4 h-4 border-2 border-brand-white transition-all" :class="active === index ? 'bg-brand-white' : 'bg-brand-black'"></button>
                    </template>
                </div>
                <div class="font-mono text-xs text-gray-500 uppercase tracking-widest">
                    ARAHKAN KURSOR UNTUK BERHENTI MENGEPUL
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="space-y-6">
        <h2 class="text-2xl font-headline uppercase border-b-3 border-brand-black pb-2">KATEGORI PILIHAN</h2>
        <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-none font-mono">
            @foreach($categories as $slug => $name)
                <a href="/menu?categories[]={{ $slug }}" class="flex-shrink-0 border-thick p-4 bg-brand-white text-brand-black hover:bg-brand-black hover:text-brand-white hover:border-brand-black transition-colors font-bold uppercase flex items-center gap-2">
                    <span>
                        @if($slug === 'pizza-pasta') 🍕
                        @elseif($slug === 'mie-nasi') 🍜
                        @elseif($slug === 'ayam-daging') 🍗
                        @elseif($slug === 'salad-sehat') 🥗
                        @else ☕
                        @endif
                    </span>
                    <span>{{ $name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Flash Sale Counter -->
    <section x-data="{
        time: 2 * 3600 + 14 * 60 + 45, // 2 hours, 14 mins, 45 secs
        init() {
            setInterval(() => {
                if (this.time > 0) this.time--;
            }, 1000);
        },
        format(sec) {
            let h = Math.floor(sec / 3600).toString().padStart(2, '0');
            let m = Math.floor((sec % 3600) / 60).toString().padStart(2, '0');
            let s = (sec % 60).toString().padStart(2, '0');
            return `${h}:${m}:${s}`;
        }
    }" class="border-heavy p-6 bg-brand-warning text-brand-black flex flex-col md:flex-row justify-between items-center gap-4 font-mono">
        <div class="flex items-center gap-3">
            <span class="text-2xl font-bold font-headline uppercase tracking-wider">🔥 PENAWARAN HARI INI</span>
            <span class="bg-brand-black text-brand-white px-2 py-0.5 text-xs font-bold uppercase">DISCOUNTED</span>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-sm font-bold uppercase">BERAKHIR DALAM:</span>
            <div class="text-3xl font-bold tracking-widest border-3 border-brand-black bg-brand-white px-4 py-1" x-text="format(time)"></div>
        </div>
    </section>

    <!-- Flash Sale Products Grid -->
    <section class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($flashSaleProducts as $product)
                <div class="border-thick bg-brand-white flex flex-col justify-between transition-transform hover:-translate-y-1 relative">
                    <!-- Category Badge -->
                    <span class="absolute top-2 left-2 z-10 bg-brand-error text-brand-white px-2 py-0.5 border border-brand-black font-mono text-[10px] font-bold uppercase">
                        PROMO
                    </span>
                    
                    <!-- Image -->
                    <a href="/menu/{{ $product['slug'] }}">
                        <div class="w-full h-48 border-b-3 border-brand-black bg-brand-black flex items-center justify-center text-brand-white p-4 text-center">
                            <span class="font-headline text-lg uppercase tracking-wide">{{ $product['name'] }}</span>
                        </div>
                    </a>

                    <!-- Body -->
                    <div class="p-4 space-y-2 flex-grow flex flex-col justify-between">
                        <div>
                            <span class="font-mono text-xs text-gray-500 uppercase">{{ $categories[$product['category']] }}</span>
                            <a href="/menu/{{ $product['slug'] }}" class="block hover:text-brand-blue">
                                <h3 class="font-headline text-sm uppercase line-clamp-1">{{ $product['name'] }}</h3>
                            </a>
                            
                            <!-- Rating -->
                            <div class="flex items-center gap-1 font-mono text-xs text-gray-600 mt-1">
                                <span>⭐</span>
                                <span class="font-bold">{{ $product['rating'] }}</span>
                                <span>({{ $product['review_count'] }} ulasan)</span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-brand-black flex items-end justify-between">
                            <div class="font-mono">
                                <span class="text-xs text-gray-400 line-through block">Rp{{ number_format($product['price'], 0, ',', '.') }}</span>
                                <span class="text-base font-bold text-brand-error">Rp{{ number_format($product['discount_price'], 0, ',', '.') }}</span>
                            </div>
                            <a href="/menu/{{ $product['slug'] }}" class="p-2 border-2 border-brand-black bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold text-xs uppercase font-mono">
                                DETAIL
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Popular Products Section -->
    <section class="space-y-6">
        <div class="flex justify-between items-end border-b-3 border-brand-black pb-2">
            <h2 class="text-2xl font-headline uppercase">PRODUK TERPOPULER</h2>
            <a href="/menu" class="font-mono text-sm font-bold uppercase hover:text-brand-blue hover:underline">LIHAT SEMUA MENU ➔</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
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
                            <span class="font-mono text-xs text-gray-500 uppercase">{{ $categories[$product['category']] }}</span>
                            <a href="/menu/{{ $product['slug'] }}" class="block hover:text-brand-blue">
                                <h3 class="font-headline text-sm uppercase line-clamp-1">{{ $product['name'] }}</h3>
                            </a>
                            
                            <!-- Rating -->
                            <div class="flex items-center gap-1 font-mono text-xs text-gray-600 mt-1">
                                <span>⭐</span>
                                <span class="font-bold">{{ $product['rating'] }}</span>
                                <span>({{ $product['review_count'] }} ulasan)</span>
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
    </section>

    <!-- Testimonials Section -->
    <section class="space-y-6">
        <h2 class="text-2xl font-headline uppercase border-b-3 border-brand-black pb-2 text-center">APA KATA PELANGGAN</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 font-mono">
            
            <div class="border-thick p-6 bg-brand-white flex flex-col justify-between space-y-4">
                <p class="text-sm font-sans italic text-gray-700">"Pesanannya cepat sampai, pizza pepperoni gila tebal porsinya melimpah, dan rasa bumbunya luar biasa mantap!"</p>
                <div>
                    <span class="font-headline text-xs block uppercase">RAFI M.</span>
                    <span class="text-xs text-gray-500">KARYAWAN KANTORAN (JAKARTA)</span>
                </div>
            </div>
            
            <div class="border-thick p-6 bg-brand-white flex flex-col justify-between space-y-4">
                <p class="text-sm font-sans italic text-gray-700">"Sistem navigasinya mudah, mie ayam porsi jumbonya enak, kuahnya gurih kental terpisah rapi."</p>
                <div>
                    <span class="font-headline text-xs block uppercase">SARI W.</span>
                    <span class="text-xs text-gray-500">IBU RUMAH TANGGA (BANDUNG)</span>
                </div>
            </div>
            
            <div class="border-thick p-6 bg-brand-white flex flex-col justify-between space-y-4">
                <p class="text-sm font-sans italic text-gray-700">"Sebagai anak kosan, promo diskon voucher DISKON10 sangat menolong, pengirimannya tepat waktu."</p>
                <div>
                    <span class="font-headline text-xs block uppercase">BUDI S.</span>
                    <span class="text-xs text-gray-500">MAHASISWA (DEPOK)</span>
                </div>
            </div>

        </div>
    </section>

</div>
