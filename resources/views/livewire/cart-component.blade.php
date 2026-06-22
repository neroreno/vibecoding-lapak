<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 font-mono text-brand-black">
    <div class="border-heavy bg-brand-white p-6 space-y-6">
        
        <!-- Header Page -->
        <h1 class="text-2xl font-headline uppercase border-b-3 border-brand-black pb-4 flex justify-between items-center">
            <span>🛒 DETAIL KERANJANG</span>
            <a href="/menu" class="text-xs border-2 border-brand-black px-2 py-1 bg-gray-100 hover:bg-brand-black hover:text-brand-white font-bold uppercase transition-colors">
                ◀ KEMBALI BELANJA
            </a>
        </h1>
        
        <!-- Re-use CartSidebar component directly -->
        <div>
            @livewire('cart-sidebar')
        </div>

    </div>
</div>
