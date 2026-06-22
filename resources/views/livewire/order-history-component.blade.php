<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 font-mono text-brand-black">
    
    <div class="border-heavy bg-brand-white p-6 space-y-6">
        <h1 class="text-2xl font-headline uppercase border-b-3 border-brand-black pb-4">📋 RIWAYAT PESANAN SAYA</h1>
        
        @if(empty($orders))
            <!-- Empty state -->
            <div class="border-thick p-12 bg-white text-center flex flex-col items-center justify-center space-y-4">
                <span class="text-5xl">📭</span>
                <h3 class="text-xl font-headline uppercase">BELUM ADA PESANAN</h3>
                <p class="text-sm text-gray-500 font-sans max-w-md">Anda belum melakukan pesanan apa pun di platform FoodEats. Coba menu-menu andalan kami sekarang juga.</p>
                <a href="/menu" class="inline-block px-6 py-3 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold uppercase text-sm">
                    PESAN MAKANAN SEKARANG ➔
                </a>
            </div>
        @else
            <div class="space-y-6">
                @foreach($orders as $order)
                    <div class="border-thick p-6 bg-brand-white space-y-4">
                        
                        <!-- Header Box -->
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2 border-b border-brand-black pb-3">
                            <div>
                                <span class="text-xs text-gray-500 block uppercase">ID PESANAN</span>
                                <span class="font-bold text-sm">#{{ $order['id'] }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 block uppercase">TANGGAL TRANSAKSI</span>
                                <span class="text-xs font-bold">{{ date('d M Y, H:i', strtotime($order['created_at'])) }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 block uppercase">STATUS</span>
                                <span class="border-2 border-brand-success text-brand-success bg-white px-2 py-0.5 text-xs font-bold uppercase inline-block">
                                    {{ $order['status'] }}
                                </span>
                            </div>
                        </div>

                        <!-- Body (Ordered items simple listing) -->
                        <div class="space-y-1.5">
                            <span class="text-xs text-gray-500 block uppercase">MAKANAN</span>
                            <div class="text-sm font-sans text-gray-700">
                                @php
                                    $itemNames = array_map(function($item) {
                                        return $item['quantity'] . 'x ' . $item['name'];
                                    }, $order['items']);
                                @endphp
                                {{ implode(', ', $itemNames) }}
                            </div>
                        </div>

                        <!-- Footer Box (Total & CTA) -->
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pt-3 border-t border-gray-200">
                            <div>
                                <span class="text-xs text-gray-500 block uppercase">TOTAL TRANSAKSI</span>
                                <span class="text-lg font-bold text-brand-black">Rp{{ number_format($order['totals']['total'], 0, ',', '.') }}</span>
                            </div>
                            
                            <a href="/order/success/{{ $order['id'] }}" class="py-2 px-4 border-2 border-brand-black bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold text-xs uppercase">
                                LIHAT STRUK & PELACAKAN DETIL ➔
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
