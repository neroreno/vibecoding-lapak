<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

class CartSidebar extends Component
{
    public string $couponCode = '';

    public string $errorMessage = '';

    #[On('cart-updated')]
    public function refresh()
    {
        // Re-render
    }

    public function incrementQuantity(string $key, int $currentQty)
    {
        CartService::updateQuantity($key, $currentQty + 1);
        $this->dispatch('cart-updated');
        $this->dispatch('show-toast', type: 'success', message: 'Jumlah item diperbarui');
    }

    public function decrementQuantity(string $key, int $currentQty)
    {
        if ($currentQty <= 1) {
            $this->removeItem($key);
        } else {
            CartService::updateQuantity($key, $currentQty - 1);
            $this->dispatch('cart-updated');
            $this->dispatch('show-toast', type: 'success', message: 'Jumlah item diperbarui');
        }
    }

    public function removeItem(string $key)
    {
        CartService::removeItem($key);
        $this->dispatch('cart-updated');
        $this->dispatch('show-toast', type: 'warning', message: 'Item dihapus dari keranjang');
    }

    public function applyCoupon()
    {
        if (empty($this->couponCode)) {
            $this->errorMessage = 'Masukkan kode voucher';

            return;
        }

        $success = CartService::applyCoupon($this->couponCode);
        if ($success) {
            $this->errorMessage = '';
            $this->couponCode = '';
            $this->dispatch('cart-updated');
            $this->dispatch('show-toast', type: 'success', message: 'Voucher berhasil digunakan!');
        } else {
            $this->errorMessage = 'Kode voucher tidak valid';
            $this->dispatch('show-toast', type: 'error', message: 'Voucher gagal digunakan');
        }
    }

    public function removeCoupon()
    {
        CartService::removeCoupon();
        $this->dispatch('cart-updated');
        $this->dispatch('show-toast', type: 'info', message: 'Voucher dihapus');
    }

    public function render()
    {
        $cart = CartService::getCart();
        $totals = CartService::getTotals();

        return view('livewire.cart-sidebar', [
            'items' => $cart['items'],
            'coupon' => $cart['coupon'],
            'totals' => $totals,
        ]);
    }
}
