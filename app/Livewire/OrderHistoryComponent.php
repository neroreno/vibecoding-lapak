<?php

namespace App\Livewire;

use App\Services\FoodDataService;
use Livewire\Component;

class OrderHistoryComponent extends Component
{
    public function render()
    {
        $orders = FoodDataService::getOrders();
        // Sort orders newest first
        usort($orders, function ($a, $b) {
            return strcmp($b['created_at'], $a['created_at']);
        });

        $categories = FoodDataService::getCategories();

        return view('livewire.order-history-component', [
            'orders' => $orders,
            'categories' => $categories,
        ])->layout('layouts.app');
    }
}
