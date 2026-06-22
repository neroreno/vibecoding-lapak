<div class="h-full flex flex-col font-mono text-brand-black bg-brand-white">
    
    @if(empty($items))
        <!-- Empty State -->
        <div class="flex-1 flex flex-col items-center justify-center p-8 text-center">
            <span class="text-4xl mb-4">🫙</span>
            <h3 class="text-lg font-headline uppercase mb-2">KOSONG MELOMPONG</h3>
            <p class="text-sm text-gray-500 font-sans mb-6">Anda belum menambahkan makanan apa pun ke keranjang Anda.</p>
            <a href="/menu" @click="cartSidebarOpen = false" class="inline-block w-full py-3 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black text-center font-bold tracking-wider transition-colors uppercase">
                MULAI BELANJA ➔
            </a>
        </div>
    @else
        <!-- Cart Items List -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
            @foreach($items as $key => $item)
                <div class="border-thick p-4 bg-brand-white relative flex flex-col gap-3">
                    
                    <!-- Remove Item Button -->
                    <button wire:click="removeItem('{{ $key }}')" class="absolute top-2 right-2 p-1 border border-brand-black hover:bg-brand-error hover:text-brand-white text-xs font-bold transition-colors" title="Hapus Item">
                        ✕ HAPUS
                    </button>
                    
                    <!-- Item Title -->
                    <div class="pr-16">
                        <h4 class="font-headline text-sm uppercase leading-tight">{{ $item['name'] }}</h4>
                        
                        <!-- Details (Variants & Addons) -->
                        <div class="text-xs text-gray-500 font-sans mt-1 space-y-0.5">
                            @if(!empty($item['variant']))
                                <div>
                                    <span class="font-bold font-mono">VARIAN:</span> 
                                    @foreach($item['variant'] as $vKey => $vVal)
                                        {{ $vKey }}: {{ $vVal }}
                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($item['addons']))
                                <div>
                                    <span class="font-bold font-mono">TOPPING:</span> 
                                    {{ implode(', ', array_column($item['addons'], 'name')) }}
                                </div>
                            @endif
                            @if(!empty($item['notes']))
                                <div class="italic text-brand-error">
                                    <span class="font-bold font-mono not-italic text-gray-500">CATATAN:</span> "{{ $item['notes'] }}"
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Price and Quantity Adjuster -->
                    <div class="flex items-center justify-between border-t border-brand-black pt-3 mt-1">
                        <div class="text-sm font-bold">
                            Rp{{ number_format($item['unit_price'] * $item['quantity'], 0, ',', '.') }}
                            @if($item['quantity'] > 1)
                                <span class="text-xs font-normal text-gray-500">({{ $item['quantity'] }}x Rp{{ number_format($item['unit_price'], 0, ',', '.') }})</span>
                            @endif
                        </div>
                        
                        <!-- Adjuster -->
                        <div class="flex items-center border-2 border-brand-black font-bold">
                            <button wire:click="decrementQuantity('{{ $key }}', {{ $item['quantity'] }})" class="px-2 py-1 bg-gray-100 border-r-2 border-brand-black hover:bg-brand-black hover:text-brand-white transition-colors">-</button>
                            <span class="px-3 py-1 bg-brand-white font-mono text-sm">{{ $item['quantity'] }}</span>
                            <button wire:click="incrementQuantity('{{ $key }}', {{ $item['quantity'] }})" class="px-2 py-1 bg-gray-100 border-l-2 border-brand-black hover:bg-brand-black hover:text-brand-white transition-colors">+</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Voucher & Summary Container -->
        <div class="border-t-5 border-brand-black p-6 bg-brand-white space-y-4">
            
            <!-- Voucher Field -->
            <div class="space-y-1">
                <label class="text-xs font-bold uppercase block text-brand-black">KODE VOUCHER</label>
                @if($coupon)
                    <div class="flex border-3 border-brand-black bg-brand-white p-2 justify-between items-center bg-gray-100">
                        <div class="text-sm">
                            <span class="bg-brand-success text-brand-white px-2 py-0.5 font-bold mr-1">{{ $coupon['code'] }}</span>
                            <span class="text-xs font-bold font-sans text-gray-600">({{ $coupon['description'] }})</span>
                        </div>
                        <button wire:click="removeCoupon" class="text-xs text-brand-error font-bold hover:underline">HAPUS</button>
                    </div>
                @else
                    <div class="flex gap-2">
                        <input wire:model="couponCode" type="text" placeholder="MISAL: DISKON10" class="flex-grow border-3 border-brand-black p-2 text-sm uppercase placeholder:text-gray-400 focus:outline-none focus:ring-0">
                        <button wire:click="applyCoupon" class="px-4 py-2 border-3 border-brand-black bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold text-sm">
                            PAKAI
                        </button>
                    </div>
                    @if($errorMessage)
                        <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $errorMessage }}</span>
                    @endif
                    <div class="text-[10px] text-gray-500 font-sans">
                        Tip: Coba kode <span class="font-bold font-mono bg-gray-100 px-1 border">DISKON10</span> (10%) atau <span class="font-bold font-mono bg-gray-100 px-1 border">PUASKENYANG</span> (Rp15k)
                    </div>
                @endif
            </div>
            
            <!-- Recalculation Table -->
            <div class="space-y-2 border-t border-brand-black pt-3">
                <div class="flex justify-between text-sm uppercase">
                    <span>SUBTOTAL</span>
                    <span class="font-bold">Rp{{ number_format($totals['subtotal'], 0, ',', '.') }}</span>
                </div>
                
                @if($totals['discount'] > 0)
                    <div class="flex justify-between text-sm uppercase text-brand-success">
                        <span>DISKON VOUCHER</span>
                        <span class="font-bold">-Rp{{ number_format($totals['discount'], 0, ',', '.') }}</span>
                    </div>
                @endif
                
                <div class="flex justify-between text-sm uppercase">
                    <span>ONGKOS KIRIM</span>
                    <span class="font-bold">Rp{{ number_format($totals['shipping'], 0, ',', '.') }}</span>
                </div>
                
                <div class="flex justify-between text-lg uppercase border-t-3 border-dashed border-brand-black pt-3 font-bold bg-brand-black text-brand-white p-2">
                    <span>TOTAL BAYAR</span>
                    <span>Rp{{ number_format($totals['total'], 0, ',', '.') }}</span>
                </div>
            </div>
            
            <!-- Checkout CTA Button -->
            <a href="/checkout" @click="cartSidebarOpen = false" class="block w-full py-4 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black text-center font-bold tracking-widest text-base transition-colors uppercase">
                LANJUT KE CHECKOUT ➔
            </a>
            <a href="/payment" @click="cartSidebarOpen = false" class="block w-full py-3 border-2 border-brand-black bg-brand-white text-brand-black hover:bg-brand-black hover:text-brand-white text-center font-bold text-xs tracking-wider transition-colors uppercase mt-2">
                💳 LIHAT METODE PEMBAYARAN
            </a>
        </div>
    @endif
</div>
