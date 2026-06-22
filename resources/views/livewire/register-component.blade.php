<div class="max-w-md mx-auto px-4 py-16 font-mono text-brand-black">
    <div class="border-heavy bg-brand-white p-6 space-y-6">
        
        <div class="text-center border-b-3 border-brand-black pb-4">
            <h1 class="text-2xl font-headline uppercase">📝 DAFTAR AKUN BARU</h1>
            <p class="text-xs text-gray-500 font-sans mt-1">Bergabung bersama FoodEats untuk menikmati pemesanan makanan cepat.</p>
        </div>

        <form wire:submit.prevent="register" class="space-y-4">
            <!-- Name -->
            <div class="space-y-1">
                <label class="text-xs font-bold uppercase block">NAMA LENGKAP</label>
                <input wire:model="name" type="text" placeholder="CONTOH: RAFI M." class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                @error('name')
                    <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="space-y-1">
                <label class="text-xs font-bold uppercase block">ALAMAT EMAIL</label>
                <input wire:model="email" type="email" placeholder="CONTOH: RAFI@EMAIL.COM" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                @error('email')
                    <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                @enderror
            </div>

            <!-- Phone -->
            <div class="space-y-1">
                <label class="text-xs font-bold uppercase block">NOMOR TELEPON</label>
                <input wire:model="phone" type="text" placeholder="CONTOH: 08123456789" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                @error('phone')
                    <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="space-y-1">
                <label class="text-xs font-bold uppercase block">PASSWORD</label>
                <input wire:model="password" type="password" placeholder="MINIMAL 6 KARAKTER" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                @error('password')
                    <span class="text-xs text-brand-error font-bold uppercase block mt-1">⚠️ {{ $message }}</span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="space-y-1">
                <label class="text-xs font-bold uppercase block">KONFIRMASI PASSWORD</label>
                <input wire:model="password_confirmation" type="password" placeholder="ULANGI PASSWORD" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
            </div>

            <!-- Submit CTA -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold tracking-widest text-sm uppercase">
                    DAFTAR SEKARANG ➔
                </button>
            </div>
        </form>

        <div class="border-t border-brand-black pt-4 text-center text-xs space-y-2">
            <span class="text-gray-500 uppercase block font-sans">Sudah punya akun member?</span>
            <a href="/login" class="font-bold text-brand-blue hover:underline uppercase block">
                MASUK DENGAN AKUN ANDA DI SINI
            </a>
        </div>

    </div>
</div>
