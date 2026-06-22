<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 font-mono text-brand-black space-y-8" x-data="{ trackingOpen: false }">
    
    <!-- Big Success Banner -->
    <div class="border-heavy bg-brand-success text-brand-white p-8 flex flex-col items-center justify-center space-y-4 text-center">
        <span class="text-7xl font-bold border-4 border-white w-20 h-20 flex items-center justify-center">✓</span>
        <h1 class="text-3xl font-headline uppercase tracking-wider">PESANAN BERHASIL</h1>
        <p class="text-sm font-sans max-w-md text-gray-100">Pesanan makanan Anda sedang diproses oleh dapur mitra kami. Silakan tunggu kedatangan kurir.</p>
    </div>

    <!-- Order ID and Copy Tool -->
    <div x-data="{ copied: false }" class="border-thick p-4 bg-brand-white flex justify-between items-center text-sm">
        <span>NOMOR PESANAN: <strong class="underline">#{{ $order['id'] }}</strong></span>
        <button @click="navigator.clipboard.writeText('{{ $order['id'] }}'); copied = true; setTimeout(() => copied = false, 2000)" 
                class="border-2 border-brand-black px-3 py-1 text-xs font-bold hover:bg-brand-black hover:text-brand-white uppercase transition-colors bg-gray-50">
            <span x-text="copied ? '✓ TERSALIN' : '📋 SALIN' "></span>
        </button>
    </div>

    <!-- Details Container -->
    <div class="border-thick p-6 bg-brand-white space-y-6">
        <h2 class="text-lg font-headline uppercase border-b-2 border-brand-black pb-2">RINCIAN PENGIRIMAN</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div class="space-y-1">
                <div><span class="text-gray-500 uppercase block">PENERIMA</span> <span class="font-bold text-sm">{{ strtoupper($order['name']) }}</span></div>
                <div><span class="text-gray-500 uppercase block">TELEPON</span> <span class="font-bold text-sm">{{ $order['phone'] }}</span></div>
            </div>
            <div class="space-y-1">
                <div><span class="text-gray-500 uppercase block">ALAMAT TUJUAN</span> <span class="font-bold text-sm">{{ strtoupper($order['address']) }}, {{ strtoupper($order['city']) }} {{ $order['postalCode'] }}</span></div>
                @if($order['deliveryNotes'])
                    <div><span class="text-gray-500 uppercase block">CATATAN KURIR</span> <span class="font-bold text-sm text-brand-error">"{{ strtoupper($order['deliveryNotes']) }}"</span></div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-brand-black pt-4 text-xs">
            <div>
                <span class="text-gray-500 uppercase block">METODE PEMBAYARAN</span> 
                <span class="font-bold text-sm uppercase bg-brand-black text-brand-white px-2 py-0.5 inline-block mt-1">
                    {{ str_replace('_', ' ', $order['paymentMethod']) }}
                </span>
            </div>
            <div>
                <span class="text-gray-500 uppercase block">ESTIMASI KEDATANGAN</span> 
                <span class="font-bold text-sm text-brand-error block mt-1">🕐 {{ $order['estimated_arrival'] }}</span>
            </div>
        </div>
    </div>

    <!-- Items summary table -->
    <div class="border-thick p-6 bg-brand-white space-y-4">
        <h2 class="text-lg font-headline uppercase border-b-2 border-brand-black pb-2">MAKANAN YANG DIPESAN</h2>
        
        <div class="space-y-3">
            @foreach($order['items'] as $item)
                <div class="flex justify-between items-center text-sm border-b border-gray-200 pb-2">
                    <div class="space-y-1">
                        <span class="font-bold uppercase block">{{ $item['name'] }}</span>
                        @if(!empty($item['variant']))
                            <div class="text-[10px] text-gray-500 font-sans">
                                @foreach($item['variant'] as $vKey => $vVal) {{ $vKey }}: {{ $vVal }} @endforeach
                            </div>
                        @endif
                        @if(!empty($item['addons']))
                            <div class="text-[10px] text-gray-500 font-sans">
                                TOPPING: {{ implode(', ', array_column($item['addons'], 'name')) }}
                            </div>
                        @endif
                        @if(!empty($item['notes']))
                            <div class="text-[10px] italic text-brand-error">
                                CATATAN: "{{ $item['notes'] }}"
                            </div>
                        @endif
                    </div>
                    <span class="font-bold">
                        {{ $item['quantity'] }}x Rp{{ number_format($item['unit_price'], 0, ',', '.') }}
                    </span>
                </div>
            @endforeach
        </div>

        <div class="pt-4 border-t border-brand-black space-y-1 text-xs">
            <div class="flex justify-between uppercase">
                <span>SUBTOTAL</span>
                <span class="font-bold">Rp{{ number_format($order['totals']['subtotal'], 0, ',', '.') }}</span>
            </div>
            @if($order['totals']['discount'] > 0)
                <div class="flex justify-between uppercase text-brand-success font-bold">
                    <span>POTONGAN VOUCHER</span>
                    <span>-Rp{{ number_format($order['totals']['discount'], 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between uppercase">
                <span>ONGKOS KIRIM</span>
                <span class="font-bold">Rp{{ number_format($order['totals']['shipping'], 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between uppercase text-base font-bold bg-brand-black text-brand-white p-2 mt-2">
                <span>TOTAL TRANSAKSI</span>
                <span>Rp{{ number_format($order['totals']['total'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- CTA & Simulated Tracking -->
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row gap-4">
            <button @click="trackingOpen = !trackingOpen" class="flex-1 py-4 border-thick bg-brand-white text-brand-black hover:bg-brand-black hover:text-brand-white transition-colors font-bold text-center uppercase text-sm">
                🔍 LACAK PESANAN
            </button>
            <a href="/menu" class="flex-1 py-4 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold text-center uppercase text-sm">
                MULAI BELANJA LAGI ➔
            </a>
        </div>

        <!-- Simulated Tracker Drawer Box -->
        <div x-show="trackingOpen" class="border-thick p-6 bg-brand-white space-y-4" style="display: none;">
            <h3 class="font-headline text-sm uppercase border-b border-brand-black pb-1">STATUS PENGIRIMAN</h3>
            <div class="space-y-4 text-xs font-mono relative pl-6 before:absolute before:left-2 before:top-1 before:bottom-1 before:w-1 before:bg-brand-black">
                <div class="relative">
                    <span class="absolute -left-[22px] top-0 w-3 h-3 bg-brand-success border border-brand-black"></span>
                    <span class="font-bold uppercase text-brand-success">[13:30] PESANAN DIKONFIRMASI - DAPUR SEDANG MEMASAK</span>
                </div>
                <div class="relative text-gray-400">
                    <span class="absolute -left-[22px] top-0 w-3 h-3 bg-brand-white border border-gray-400"></span>
                    <span class="font-bold uppercase">[ESTIMASI +15 MIN] KURIR MENGAMBIL PAKET</span>
                </div>
                <div class="relative text-gray-400">
                    <span class="absolute -left-[22px] top-0 w-3 h-3 bg-brand-white border border-gray-400"></span>
                    <span class="font-bold uppercase">[ESTIMASI +30 MIN] PESANAN TIBA DI ALAMAT</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Upsell Section -->
    <section class="border-t-5 border-brand-black pt-8 space-y-6">
        <h3 class="text-xl font-headline uppercase border-b-2 border-brand-black pb-2 text-center">MENARIK UNTUK DICOBA JUGA</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            @foreach($upsellProducts as $item)
                <div class="border-thick bg-brand-white flex flex-col justify-between transition-transform hover:-translate-y-1">
                    <a href="/menu/{{ $item['slug'] }}">
                        <div class="w-full h-32 border-b border-brand-black bg-brand-black flex items-center justify-center text-brand-white p-4 text-center text-xs uppercase font-headline">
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

</div>
