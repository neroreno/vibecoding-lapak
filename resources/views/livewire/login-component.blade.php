<div class="max-w-md mx-auto px-4 py-16 font-mono text-brand-black">
    <div class="border-heavy bg-brand-white p-6 space-y-6">
        
        <div class="text-center border-b-3 border-brand-black pb-4">
            <h1 class="text-2xl font-headline uppercase">🔑 LOGIN MEMBER</h1>
            <p class="text-xs text-gray-500 font-sans mt-1">Masukkan akun Anda untuk kemudahan memesan makanan.</p>
        </div>

        <form wire:submit.prevent="login" class="space-y-4">
            <!-- Email -->
            <div class="space-y-1">
                <label class="text-xs font-bold uppercase block">ALAMAT EMAIL</label>
                <input wire:model="email" type="email" placeholder="CONTOH: RAFI@EMAIL.COM" class="w-full border-2 border-brand-black p-3 text-sm focus:outline-none focus:border-brand-black focus:ring-0">
                @error('email')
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

            <!-- Submit CTA -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 border-thick bg-brand-black text-brand-white hover:bg-brand-white hover:text-brand-black transition-colors font-bold tracking-widest text-sm uppercase">
                    MASUK SEKARANG ➔
                </button>
            </div>
        </form>

        <div class="border-t border-brand-black pt-4 text-center text-xs space-y-2">
            <span class="text-gray-500 uppercase block font-sans">Belum punya akun member?</span>
            <a href="/register" class="font-bold text-brand-blue hover:underline uppercase block">
                DAFTAR AKUN BARU DI SINI
            </a>
        </div>

    </div>
</div>
