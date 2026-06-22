<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class CartComponent extends Component
{
    #[On('cart-updated')]
    public function refresh()
    {
        // Re-render
    }

    public function render()
    {
        return view('livewire.cart-component')->layout('layouts.app');
    }
}
