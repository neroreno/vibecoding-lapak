<?php

namespace App\Livewire;

use App\Services\FoodDataService;
use Livewire\Attributes\Url;
use Livewire\Component;

class CatalogComponent extends Component
{
    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'categories')]
    public array $selectedCategories = [];

    #[Url(as: 'price_min')]
    public ?int $priceMin = null;

    #[Url(as: 'price_max')]
    public ?int $priceMax = null;

    #[Url(as: 'min_rating')]
    public ?float $minRating = null;

    #[Url(as: 'diet')]
    public array $dietLabels = [];

    #[Url(as: 'sort')]
    public string $sortBy = 'relevansi';

    public int $perPage = 6;

    public function updated($propertyName)
    {
        // Reset pagination when any filter changes
        if (in_array($propertyName, ['search', 'selectedCategories', 'priceMin', 'priceMax', 'minRating', 'dietLabels', 'sortBy'])) {
            $this->perPage = 6;
        }
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->selectedCategories = [];
        $this->priceMin = null;
        $this->priceMax = null;
        $this->minRating = null;
        $this->dietLabels = [];
        $this->sortBy = 'relevansi';
        $this->perPage = 6;
        $this->dispatch('show-toast', type: 'info', message: 'Filter di-reset');
    }

    public function loadMore()
    {
        $this->perPage += 6;
    }

    public function render()
    {
        $categories = FoodDataService::getCategories();

        $allFilteredProducts = FoodDataService::getFilteredProducts(
            $this->search,
            $this->selectedCategories,
            $this->priceMin,
            $this->priceMax,
            $this->minRating,
            $this->dietLabels,
            $this->sortBy
        );

        $totalCount = count($allFilteredProducts);
        $products = array_slice($allFilteredProducts, 0, $this->perPage);

        return view('livewire.catalog-component', [
            'categories' => $categories,
            'products' => $products,
            'totalCount' => $totalCount,
            'hasMore' => $this->perPage < $totalCount,
        ])->layout('layouts.app');
    }
}
