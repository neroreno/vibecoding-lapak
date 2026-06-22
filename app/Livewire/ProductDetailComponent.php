<?php

namespace App\Livewire;

use App\Services\CartService;
use App\Services\FoodDataService;
use Livewire\Component;

class ProductDetailComponent extends Component
{
    public array $product;

    public array $selectedVariant = [];

    public array $selectedAddonIds = [];

    public int $quantity = 1;

    public string $notes = '';

    public function mount(string $slug)
    {
        $product = FoodDataService::findProductBySlug($slug);
        if (! $product) {
            abort(404);
        }
        $this->product = $product;

        // Set default variants
        foreach ($product['variants'] as $vKey => $options) {
            if (! empty($options)) {
                $this->selectedVariant[$vKey] = $options[0];
            }
        }
    }

    public function selectVariant(string $key, string $value)
    {
        $this->selectedVariant[$key] = $value;
    }

    public function incrementQty()
    {
        $this->quantity++;
    }

    public function decrementQty()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart()
    {
        // Resolve chosen addons structures
        $chosenAddons = [];
        foreach ($this->product['addons'] as $addon) {
            if (in_array($addon['id'], $this->selectedAddonIds)) {
                $chosenAddons[] = $addon;
            }
        }

        CartService::addToCart(
            $this->product['id'],
            $this->quantity,
            $this->selectedVariant,
            $chosenAddons,
            $this->notes
        );

        $this->dispatch('cart-updated');
        $this->dispatch('show-toast', type: 'success', message: 'Item ditambahkan ke keranjang!');
        $this->dispatch('show-cart'); // Emits global browser event to slide-out cart sidebar

        // Reset details
        $this->quantity = 1;
        $this->notes = '';
        $this->selectedAddonIds = [];
    }

    public function render()
    {
        $similarProducts = FoodDataService::getSimilarProducts($this->product['category'], $this->product['id'], 3);
        $categories = FoodDataService::getCategories();

        // Calculate real-time price preview
        $basePrice = $this->product['discount_price'] ?? $this->product['price'];
        $extraPrice = 0;
        foreach ($this->selectedVariant as $vKey => $vVal) {
            if (str_contains($vVal, '(+')) {
                preg_match('/\+(\d+)/', $vVal, $matches);
                if (isset($matches[1])) {
                    $extraPrice += (int) $matches[1];
                }
            }
        }
        foreach ($this->product['addons'] as $addon) {
            if (in_array($addon['id'], $this->selectedAddonIds)) {
                $extraPrice += $addon['price'];
            }
        }
        $totalUnitPrice = $basePrice + $extraPrice;
        $totalPricePreview = $totalUnitPrice * $this->quantity;

        return view('livewire.product-detail-component', [
            'similarProducts' => $similarProducts,
            'categories' => $categories,
            'totalPricePreview' => $totalPricePreview,
        ])->layout('layouts.app');
    }
}
