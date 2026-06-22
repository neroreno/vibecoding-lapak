<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductAddon;
use App\Models\ProductDietLabel;
use App\Models\ProductVariant;
use App\Services\FoodDataService;
use Illuminate\Database\Seeder;

class FoodDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCategories();
        $this->seedProducts();
        $this->seedCoupons();
    }

    private function seedCategories(): void
    {
        foreach (FoodDataService::getCategories() as $slug => $name) {
            Category::firstOrCreate(compact('slug', 'name'));
        }
    }

    private function seedProducts(): void
    {
        foreach (FoodDataService::getProducts() as $data) {
            $category = Category::where('slug', $data['category'])->first();

            if (Product::where('slug', $data['slug'])->exists()) {
                continue;
            }

            $product = Product::create([
                'slug' => $data['slug'],
                'code' => $data['code'] ?? null,
                'name' => $data['name'],
                'price' => $data['price'],
                'discount_price' => $data['discount_price'],
                'category_id' => $category?->id,
                'rating' => $data['rating'],
                'review_count' => $data['review_count'],
                'estimated_time' => $data['estimated_time'],
                'description' => $data['description'],
                'image' => $data['image'],
            ]);

            foreach ($data['variants'] as $groupName => $options) {
                foreach ($options as $option) {
                    $adjustment = 0;
                    if (preg_match('/\+(\d+)/', $option, $matches)) {
                        $adjustment = (int) $matches[1];
                    }
                    $cleanName = preg_replace('/\s*\(\+\d+\)/', '', $option);

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'group_name' => $groupName,
                        'option_name' => trim($cleanName),
                        'price_adjustment' => $adjustment,
                    ]);
                }
            }

            foreach ($data['addons'] as $addon) {
                ProductAddon::create([
                    'product_id' => $product->id,
                    'name' => $addon['name'],
                    'price' => $addon['price'],
                ]);
            }

            foreach ($data['diet_labels'] as $label) {
                ProductDietLabel::create([
                    'product_id' => $product->id,
                    'label' => $label,
                ]);
            }
        }
    }

    private function seedCoupons(): void
    {
        $couponsData = [
            ['code' => 'DISKON10', 'type' => 'percentage', 'value' => 10, 'description' => 'Potongan 10%'],
            ['code' => 'PUASKENYANG', 'type' => 'fixed', 'value' => 15000, 'description' => 'Potongan Rp15.000'],
        ];

        foreach ($couponsData as $data) {
            Coupon::firstOrCreate(['code' => $data['code']], $data);
        }
    }
}
