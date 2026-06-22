<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 font-mono text-brand-black">
    
    <div class="border-heavy bg-brand-white p-6 space-y-6">
        <h1 class="text-2xl font-headline uppercase border-b-3 border-brand-black pb-4">👤 PROFIL SAYA</h1>
        
        <div class="flex flex-col md:flex-row gap-6 items-center border-b border-brand-black pb-6">
            <!-- Brutalist Avatar -->
            <div class="w-20 h-20 bg-brand-black text-brand-white border-thick flex items-center justify-center text-2xl font-headline uppercase select-none">
                {{ substr($name, 0, 2) }}
            </div>
            
            <div class="text-center md:text-left">
                <h3 class="font-headline text-lg uppercase leading-none mb-1">{{ $name }}</h3>
                <span class="text-xs text-gray-500 font-sans block">{{ $email }}</span>
                <span class="text-xs text-gray-500 block uppercase">MEMBER SEJAK: JUNI 2026</span>
            </div>
        </div>

        <!-- Form fields -->
        <form wire:submit.prevent="saveProfile" class="space-y-4">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Name -->
                <div class="space-y-1">
                    <label class="text-xs font-bold uppercase block">NAMA LENGKAP</label>
                    <input wire:model.blur="name" type="text" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                    @error('name')
                        <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Email -->
                <div class="space-y-1">
                    <label class="text-xs font-bold uppercase block">ALAMAT EMAIL</label>
                    <input wire:model.blur="email" type="email" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                    @error('email')
                        <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Phone -->
                <div class="space-y-1">
                    <label class="text-xs font-bold uppercase block">NOMOR TELEPON</label>
                    <input wire:model.blur="phone" type="text" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                    @error('phone')
                        <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                    @enderror
                </div>
                
                <!-- City -->
                <div class="space-y-1">
                    <label class="text-xs font-bold uppercase block">KOTA / KABUPATEN</label>
                    <input wire:model.blur="city" type="text" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                    @error('city')
                        <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Address -->
            <div class="space-y-1">
                <label class="text-xs font-bold uppercase block">ALAMAT LENGKAP PENGIRIMAN</label>
                <textarea wire:model.blur="address" rows="3" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0 uppercase font-mono"></textarea>
                @error('address')
                    <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                @enderror
            </div>

            <!-- Postal Code -->
            <div class="space-y-1">
                <label class="text-xs font-bold uppercase block">KODE POS</label>
                <input wire:model.blur="postalCode" type="text" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                @error('postalCode')
                    <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                @enderror
            </div>

            <!-- Save CTA -->
            <div class="pt-4">
                <button type="submit" class="w-full py-4 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold tracking-widest text-sm uppercase">
                    SIMPAN PERUBAHAN PROFIL ➔
                </button>
            </div>
            
        </form>
    </div>

</div>
