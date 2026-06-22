<div x-data="{
    toasts: [],
    add(e) {
        let detail = e.detail;
        // Livewire v4 passes named params as the first element if array, or directly as object
        if (Array.isArray(detail)) { detail = detail[0]; }
        let type = detail.type || 'info';
        let message = detail.message || '';
        let id = Date.now();
        this.toasts.push({ id, type, message });
        setTimeout(() => { this.remove(id); }, type === 'error' ? 5000 : 3000);
    },
    remove(id) {
        this.toasts = this.toasts.filter(t => t.id !== id);
    }
}" @show-toast.window="add($event)"
class="fixed bottom-4 right-4 z-50 flex flex-col gap-2 w-full max-w-sm px-4 sm:px-0" style="pointer-events: none;">
    <template x-for="toast in toasts" :key="toast.id">
        <div class="border-thick p-4 font-mono text-sm uppercase flex items-center justify-between"
             style="pointer-events: auto;"
             :class="{
                'bg-brand-success text-brand-white border-brand-black': toast.type === 'success',
                'bg-brand-error text-brand-white border-brand-black': toast.type === 'error',
                'bg-brand-warning text-brand-black border-brand-black': toast.type === 'warning',
                'bg-brand-black text-brand-white border-brand-black': toast.type === 'info'
             }">
            <div class="flex items-center gap-2 pr-4">
                <span x-text="toast.type === 'success' ? '✅' : (toast.type === 'error' ? '❌' : (toast.type === 'warning' ? '⚠️' : 'ℹ️'))"></span>
                <span class="font-bold tracking-tight text-xs" x-text="toast.message"></span>
            </div>
            <button @click="remove(toast.id)"
                    class="font-bold border-2 border-current px-1 py-0.5 text-[10px] hover:opacity-75 flex-shrink-0">
                ✕
            </button>
        </div>
    </template>
</div>
