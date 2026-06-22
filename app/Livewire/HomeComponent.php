<?php

namespace App\Livewire;

use App\Services\FoodDataService;
use Livewire\Component;

class HomeComponent extends Component
{
    public function render()
    {
        $categories = FoodDataService::getCategories();
        $products = FoodDataService::getProducts();

        // Featured products: rating >= 4.7
        $featuredProducts = array_filter($products, function ($p) {
            return $p['rating'] >= 4.7;
        });

        // Flash sale products: has discount_price
        $flashSaleProducts = array_filter($products, function ($p) {
            return $p['discount_price'] !== null;
        });

        return view('livewire.home-component', [
            'categories' => $categories,
            'featuredProducts' => array_slice($featuredProducts, 0, 4),
            'flashSaleProducts' => array_slice($flashSaleProducts, 0, 4),
        ])->layout('layouts.app');
    }
}
