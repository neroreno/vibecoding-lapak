<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 font-mono text-brand-black">

    <!-- Header -->
    <div class="border-heavy bg-brand-white p-6 mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <h1 class="text-2xl font-headline uppercase leading-none">CHECKOUT PESANAN</h1>
            <span class="text-xs bg-brand-black text-brand-white px-3 py-1 font-bold uppercase tracking-wider">ALAMAT PENGIRIMAN</span>
        </div>
    </div>

    <!-- Content Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left: Shipping Form -->
        <div class="lg:col-span-2 space-y-6">
            <div class="border-thick p-6 bg-brand-white space-y-6">

                <div class="space-y-4">
                    <h2 class="text-lg font-headline uppercase border-b-2 border-brand-black pb-2">ALAMAT PENGIRIMAN</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Name -->
                        <div class="space-y-1">
                            <label class="text-xs font-bold uppercase block">NAMA PENERIMA</label>
                            <input wire:model.blur="name" type="text" placeholder="MISAL: RAFI M." class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                            @error('name')
                                <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="space-y-1">
                            <label class="text-xs font-bold uppercase block">NOMOR TELEPON</label>
                            <input wire:model.blur="phone" type="text" placeholder="MISAL: 08123456789" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                            @error('phone')
                                <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold uppercase block">ALAMAT LENGKAP</label>
                        <textarea wire:model.blur="address" placeholder="NAMA JALAN, NOMOR RUMAH, DETIL RUMAH/APARTEMEN..." rows="3" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0 font-mono uppercase"></textarea>
                        @error('address')
                            <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- City -->
                        <div class="space-y-1">
                            <label class="text-xs font-bold uppercase block">KOTA / KABUPATEN</label>
                            <input wire:model.blur="city" type="text" placeholder="MISAL: JAKARTA SELATAN" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                            @error('city')
                                <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Postal Code -->
                        <div class="space-y-1">
                            <label class="text-xs font-bold uppercase block">KODE POS</label>
                            <input wire:model.blur="postalCode" type="text" placeholder="MISAL: 12345" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                            @error('postalCode')
                                <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Delivery Notes -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold uppercase block">CATATAN UNTUK KURIR (OPSIONAL)</label>
                        <input wire:model.blur="deliveryNotes" type="text" placeholder="CONTOH: PAGAR HITAM, SEBELAH WARUNG KOPI, DLL." class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0 uppercase">
                        @error('deliveryNotes')
                            <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Delivery Time -->
                    <div class="space-y-2 border-t border-brand-black pt-4">
                        <label class="text-xs font-bold uppercase block text-gray-500">WAKTU PENGIRIMAN</label>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <label class="flex items-center gap-2 p-3 border-2 border-brand-black bg-white flex-1 cursor-pointer">
                                <input type="radio" wire:model.live="deliveryTime" value="now" class="w-5 h-5 border-3 border-brand-black focus:ring-0">
                                <span class="font-bold text-xs uppercase">SEKARANG (KIRIM CEPAT)</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 border-2 border-brand-black bg-white flex-1 cursor-pointer">
                                <input type="radio" wire:model.live="deliveryTime" value="scheduled" class="w-5 h-5 border-3 border-brand-black focus:ring-0">
                                <span class="font-bold text-xs uppercase">JADWALKAN WAKTU</span>
                            </label>
                        </div>

                        @if($deliveryTime === 'scheduled')
                            <div class="mt-2 p-3 border border-brand-black bg-gray-50 flex gap-2">
                                <input wire:model="deliverySchedule" type="text" placeholder="CONTOH: HARI INI JAM 17:00" class="w-full border p-2 text-xs focus:outline-none">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="border-t-3 border-brand-black pt-6 flex justify-end">
                    <button wire:click="nextStep"
                            class="px-8 py-4 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold tracking-widest text-base uppercase">
                        LANJUT KE PEMBAYARAN ➔
                    </button>
                </div>

            </div>
        </div>

        <!-- Right: Fixed Order Summary Panel -->
        <div class="space-y-6">
            <div class="border-heavy p-6 bg-brand-white space-y-4">
                <h2 class="text-md font-headline uppercase border-b-2 border-brand-black pb-2">RINGKASAN BELANJA</h2>

                <!-- Items list -->
                <div class="space-y-3 max-h-[240px] overflow-y-auto pr-2">
                    @foreach($cartItems as $item)
                        <div class="text-xs flex justify-between items-start border-b border-gray-200 pb-2">
                            <div>
                                <span class="font-bold uppercase block">{{ $item['name'] }}</span>
                                @if(!empty($item['variant']))
                                    <span class="text-[10px] text-gray-500 font-sans block">
                                        @foreach($item['variant'] as $vKey => $vVal) {{ $vVal }} @endforeach
                                    </span>
                                @endif
                                <span class="text-[10px] text-gray-500 block">{{ $item['quantity'] }}x Rp{{ number_format($item['unit_price'], 0, ',', '.') }}</span>
                            </div>
                            <span class="font-bold">Rp{{ number_format($item['unit_price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Recalculations summary -->
                <div class="border-t border-brand-black pt-3 space-y-1.5 text-xs">
                    <div class="flex justify-between">
                        <span>SUBTOTAL</span>
                        <span class="font-bold">Rp{{ number_format($totals['subtotal'], 0, ',', '.') }}</span>
                    </div>
                    @if($totals['discount'] > 0)
                        <div class="flex justify-between text-brand-success font-bold">
                            <span>POTONGAN VOUCHER</span>
                            <span>-Rp{{ number_format($totals['discount'], 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span>ONGKOS KIRIM</span>
                        <span class="font-bold">Rp{{ number_format($totals['shipping'], 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t-2 border-brand-black pt-2 flex justify-between text-sm font-bold bg-brand-black text-brand-white p-2">
                        <span>TOTAL AKHIR</span>
                        <span>Rp{{ number_format($totals['total'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
