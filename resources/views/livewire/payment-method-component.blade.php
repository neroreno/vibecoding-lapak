<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 font-mono text-brand-black">

    <!-- Header -->
    <div class="border-heavy bg-brand-white p-6 mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <h1 class="text-2xl font-headline uppercase leading-none">
                @if($step === 'success') PEMBAYARAN BERHASIL @else METODE PEMBAYARAN @endif
            </h1>
            <span class="text-xs bg-brand-black text-brand-white px-3 py-1 font-bold uppercase tracking-wider">SIMULASI</span>
        </div>
    </div>

    @if($step === 'methods')
        <!-- ========== STEP: SELECT PAYMENT METHOD ========== -->
        <div class="space-y-4">

            <!-- Payment Method Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                @foreach($paymentMethods as $key => $method)
                    <button wire:click="selectMethod('{{ $key }}')"
                            class="border-thick p-6 bg-brand-white text-left transition-all
                            {{ $selectedMethod === $key ? 'bg-brand-black text-brand-white ring-2 ring-brand-black' : 'hover:bg-gray-50' }}">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="text-3xl block mb-2">{{ $method['icon'] }}</span>
                                <h3 class="font-headline text-base uppercase leading-tight">{{ $method['name'] }}</h3>
                                <span class="text-[10px] uppercase font-bold opacity-60">{{ $method['badge'] }}</span>
                            </div>
                            @if($selectedMethod === $key)
                                <span class="text-xl">✓</span>
                            @endif
                        </div>
                    </button>
                @endforeach

            </div>

            <!-- Selected Method Details -->
            @if($selectedMethod)
                @php $method = $paymentMethods[$selectedMethod]; @endphp

                <div class="border-thick p-6 bg-brand-white space-y-4">
                    <h2 class="text-lg font-headline uppercase border-b-2 border-brand-black pb-2">{{ $method['name'] }}</h2>
                    <p class="text-xs text-gray-600 font-sans">{{ $method['description'] }}</p>

                    <!-- Sub-methods selection (VA, Rekening, E-Wallet) -->
                    @if(!empty($method['sub_methods']))
                        <div class="flex flex-wrap gap-3">
                            @foreach($method['sub_methods'] as $subKey => $sub)
                                <button wire:click="selectSubMethod('{{ $selectedMethod }}', '{{ $subKey }}')"
                                        class="px-4 py-3 border-2 border-brand-black bg-white text-brand-black hover:bg-brand-black hover:text-brand-white transition-colors text-sm font-bold uppercase tracking-wide
                                        {{ $selectedSubMethod === $subKey ? 'bg-brand-black text-brand-white' : '' }}">
                                    {{ $sub['name'] }}
                                    @if(isset($sub['atas_nama']))
                                        <span class="block text-[10px] font-normal lowercase opacity-70">{{ $sub['atas_nama'] }}</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <!-- Detail display -->
                    @if($selectedMethod === 'qris')
                        <div class="border-2 border-brand-black p-6 w-48 h-48 flex items-center justify-center bg-white mx-auto">
                            <div class="w-full h-full grid grid-cols-7 grid-rows-7 gap-0 border-2 border-brand-black">
                                @for($i = 0; $i < 49; $i++)
                                    @php $filled = in_array($i, [0,1,2,3,4,5,6,7,8,9,13,14,15,16,17,21,22,23,28,29,30,35,36,37,38,39,40,41,42,43,44,45,46,47,48]) @endphp
                                    <div class="{{ $filled ? 'bg-brand-black' : 'bg-white' }} border border-gray-100"></div>
                                @endfor
                            </div>
                        </div>
                        <p class="text-xs text-center text-gray-500 font-sans">Scan QR ini dengan aplikasi pembayaran Anda</p>

                    @elseif($selectedMethod === 'cash')
                        <div class="border-2 border-brand-black bg-gray-50 p-6 text-center max-w-sm mx-auto w-full">
                            <span class="text-4xl block mb-2">💵</span>
                            <p class="text-sm font-bold uppercase">Bayar Tunai Saat Kurir Tiba</p>
                            <p class="text-xs text-gray-600 font-sans mt-2">Siapkan uang pas untuk memperlancar proses pengantaran.</p>
                        </div>

                    @elseif($paymentDetail)
                        <div class="border-2 border-brand-black bg-gray-50 p-6 text-center max-w-sm mx-auto w-full">
                            <p class="text-[10px] uppercase text-gray-500 mb-1">{{ $method['detail_label'] ?? 'Detail Pembayaran' }}</p>
                            <p class="text-xl font-bold font-mono tracking-widest break-all">{{ $paymentDetail }}</p>
                            @if(isset($method['sub_methods'][$selectedSubMethod]['atas_nama']))
                                <p class="text-xs text-gray-600 mt-2 font-sans">a/n {{ $method['sub_methods'][$selectedSubMethod]['atas_nama'] }}</p>
                            @endif
                        </div>
                        <button @click="navigator.clipboard.writeText('{{ $paymentDetail }}')"
                                class="mx-auto px-4 py-2 border-2 border-brand-black bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors text-xs font-bold uppercase">
                            📋 SALIN NOMOR
                        </button>
                    @endif

                    <!-- Confirm Button -->
                    <div class="border-t-3 border-brand-black pt-4 flex justify-center gap-4">
                        <a href="/menu"
                           class="px-6 py-3 border-2 border-brand-black bg-brand-white text-brand-black hover:bg-brand-black hover:text-brand-white transition-colors font-bold text-xs uppercase">
                            BATAL
                        </a>
                        <button wire:click="confirmPayment"
                                wire:loading.attr="disabled"
                                class="px-8 py-3 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold text-sm uppercase tracking-wider">
                            <span wire:loading.remove>KONFIRMASI PEMBAYARAN ➔</span>
                            <span wire:loading>MEMPROSES...</span>
                        </button>
                    </div>
                </div>
            @endif

        </div>
    @endif

    @if($step === 'success')
        <!-- ========== STEP: PAYMENT SUCCESS ========== -->
        <div class="space-y-6">

            <!-- Success Banner -->
            <div class="border-heavy bg-brand-success text-brand-white p-8 flex flex-col items-center justify-center space-y-4 text-center">
                <span class="text-6xl font-bold border-4 border-white w-20 h-20 flex items-center justify-center">✓</span>
                <h2 class="text-2xl font-headline uppercase tracking-wider">PEMBAYARAN BERHASIL</h2>
                <p class="text-sm font-sans max-w-md text-gray-100">Pembayaran Anda telah berhasil diproses. Pesanan sedang disiapkan oleh mitra dapur kami.</p>
                <div class="border-2 border-white px-4 py-2 text-sm font-bold font-mono">
                    #{{ $order['id'] }}
                </div>
            </div>

            <!-- Receipt Toggle -->
            <button wire:click="toggleReceipt"
                    class="w-full py-3 border-thick bg-brand-white text-brand-black hover:bg-brand-black hover:text-brand-white transition-colors font-bold text-sm uppercase flex items-center justify-center gap-2">
                <span>{{ $showReceipt ? 'SEMBUNYIKAN' : 'LIHAT' }} STRUK PEMBAYARAN</span>
                <span>{{ $showReceipt ? '▲' : '▼' }}</span>
            </button>

            @if($showReceipt)
                <!-- Full Receipt -->
                <div class="border-heavy bg-brand-white p-8 space-y-6 max-w-xl mx-auto w-full">
                    <div class="text-center border-b-3 border-brand-black pb-4 space-y-1">
                        <h2 class="text-xl font-headline uppercase tracking-wider">FOODEATS</h2>
                        <p class="text-[10px] uppercase text-gray-500">STRUK PEMBAYARAN</p>
                        <p class="text-[10px] font-sans text-gray-500">{{ now()->translatedFormat('d F Y H:i') }}</p>
                        <p class="text-[10px] font-mono text-gray-500">#{{ $order['id'] }}</p>
                    </div>

                    <div class="border-b border-brand-black pb-3 text-xs space-y-1">
                        <div class="flex justify-between">
                            <span class="text-gray-500 uppercase">METODE</span>
                            <span class="font-bold uppercase">{{ $order['paymentMethod'] }}</span>
                        </div>
                        @if($order['paymentDetail'])
                            <div class="flex justify-between">
                                <span class="text-gray-500 uppercase">DETAIL</span>
                                <span class="font-bold font-mono">{{ $order['paymentDetail'] }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-500 uppercase">STATUS</span>
                            <span class="font-bold text-brand-success uppercase">LUNAS</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 uppercase">PENGIRIMAN</span>
                            <span class="font-bold uppercase">EST. {{ $order['estimated_arrival'] }}</span>
                        </div>
                    </div>

                    @if($order['address'])
                        <div class="border-b border-brand-black pb-3 text-xs space-y-1">
                            <span class="text-gray-500 uppercase block">ALAMAT PENGIRIMAN</span>
                            <span class="font-bold block">{{ strtoupper($order['name']) }} ({{ $order['phone'] }})</span>
                            <span class="block">{{ strtoupper($order['address']) }}, {{ strtoupper($order['city']) }} {{ $order['postalCode'] }}</span>
                            @if($order['deliveryNotes'])
                                <span class="text-brand-error italic block">"{{ strtoupper($order['deliveryNotes']) }}"</span>
                            @endif
                        </div>
                    @endif

                    <div class="space-y-3 border-b border-brand-black pb-4">
                        <div class="text-xs font-bold uppercase text-gray-500">PESANAN</div>
                        @foreach($order['items'] as $item)
                            <div class="flex justify-between items-start text-xs">
                                <div class="flex-1">
                                    <span class="font-bold uppercase block">{{ $item['name'] }}</span>
                                    @if(!empty($item['variant']))
                                        <span class="text-[10px] text-gray-500 font-sans block">
                                            @foreach($item['variant'] as $vKey => $vVal) {{ $vVal }} @endforeach
                                        </span>
                                    @endif
                                    @if(!empty($item['addons']))
                                        <span class="text-[10px] text-gray-500 font-sans block">
                                            + {{ implode(', ', array_column($item['addons'], 'name')) }}
                                        </span>
                                    @endif
                                    @if(!empty($item['notes']))
                                        <span class="text-[10px] italic text-brand-error block">"{{ $item['notes'] }}"</span>
                                    @endif
                                </div>
                                <span class="font-bold whitespace-nowrap ml-4">{{ $item['quantity'] }}x Rp{{ number_format($item['unit_price'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-1.5 text-xs border-b border-brand-black pb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-500 uppercase">SUBTOTAL</span>
                            <span class="font-bold">Rp{{ number_format($order['totals']['subtotal'], 0, ',', '.') }}</span>
                        </div>
                        @if(($order['totals']['discount'] ?? 0) > 0)
                            <div class="flex justify-between text-brand-success font-bold">
                                <span class="uppercase">POTONGAN VOUCHER</span>
                                <span>-Rp{{ number_format($order['totals']['discount'], 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-500 uppercase">ONGKOS KIRIM</span>
                            <span class="font-bold">Rp{{ number_format($order['totals']['shipping'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center text-lg font-headline bg-brand-black text-brand-white p-4">
                        <span class="uppercase">TOTAL</span>
                        <span>Rp{{ number_format($order['totals']['total'], 0, ',', '.') }}</span>
                    </div>

                    <div class="text-center text-[10px] text-gray-500 font-sans space-y-1 pt-2">
                        <p>TERIMA KASIH ATAS PESANAN ANDA</p>
                        <p>Struk ini adalah bukti pembayaran yang sah secara simulasi.</p>
                    </div>
                </div>
            @endif

            <!-- Back to Menu -->
            <div class="text-center pt-4">
                <a href="/menu"
                   class="inline-block px-10 py-4 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold text-base uppercase tracking-wider">
                    KEMBALI KE MENU AWAL ➔
                </a>
            </div>

        </div>
    @endif

</div>
