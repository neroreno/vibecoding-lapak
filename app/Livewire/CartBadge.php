<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

class CartBadge extends Component
{
    public int $count = 0;

    public function mount(): void
    {
        $this->count = CartService::getItemCount();
    }

    #[On('cart-updated')]
    public function refresh(): void
    {
        $this->count = CartService::getItemCount();
    }

    public function render()
    {
        return view('livewire.cart-badge');
    }
}
