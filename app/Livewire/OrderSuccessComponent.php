<?php

namespace App\Livewire;

use App\Services\FoodDataService;
use Livewire\Component;

class OrderSuccessComponent extends Component
{
    public array $order;

    public function mount(string $id)
    {
        $order = FoodDataService::getOrderById($id);
        if (! $order) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        $this->order = $order;
    }

    public function render()
    {
        $categories = FoodDataService::getCategories();
        $allProducts = FoodDataService::getProducts();

        // Upsell products (exclude items already ordered, limit 3)
        $orderedIds = array_column($this->order['items'], 'product_id');
        $upsellProducts = array_filter($allProducts, function ($p) use ($orderedIds) {
            return ! in_array($p['id'], $orderedIds);
        });

        return view('livewire.order-success-component', [
            'upsellProducts' => array_slice($upsellProducts, 0, 3),
            'categories' => $categories,
        ])->layout('layouts.app');
    }
}
