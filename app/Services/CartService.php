<?php

namespace App\Services;

class CartService
{
    public static function getCart(): array
    {
        $default = [
            'items' => [],
            'coupon' => null,
            'discount' => 0,
        ];

        return session('cart', $default);
    }

    public static function saveCart(array $cart): void
    {
        session(['cart' => $cart]);
    }

    public static function getItemCount(): int
    {
        $cart = self::getCart();
        $count = 0;
        foreach ($cart['items'] as $item) {
            $count += $item['quantity'];
        }

        return $count;
    }

    public static function addToCart(int $productId, int $qty, array $variant, array $addons, ?string $notes): void
    {
        $product = FoodDataService::findProductById($productId);
        if (! $product) {
            return;
        }

        $cart = self::getCart();

        // Create a unique key for the item based on variant, addons, and notes
        $addonIds = array_column($addons, 'id');
        sort($addonIds);
        $variantString = json_encode($variant);
        $addonsString = implode(',', $addonIds);
        $itemKey = md5($productId.'_'.$variantString.'_'.$addonsString.'_'.trim($notes));

        $price = $product['discount_price'] ?? $product['price'];

        // Add additional price for variants and addons
        $extraPrice = 0;
        foreach ($variant as $vKey => $vVal) {
            if (str_contains($vVal, '(+')) {
                // Parse "+15000" out of "Jumbo (+15000)"
                preg_match('/\+(\d+)/', $vVal, $matches);
                if (isset($matches[1])) {
                    $extraPrice += (int) $matches[1];
                }
            }
        }
        foreach ($addons as $addon) {
            $extraPrice += $addon['price'];
        }

        $finalUnitPrice = $price + $extraPrice;

        if (isset($cart['items'][$itemKey])) {
            $cart['items'][$itemKey]['quantity'] += $qty;
        } else {
            $cart['items'][$itemKey] = [
                'product_id' => $productId,
                'name' => $product['name'],
                'image' => $product['image'],
                'unit_price' => $finalUnitPrice,
                'quantity' => $qty,
                'variant' => $variant,
                'addons' => $addons,
                'notes' => $notes ?? '',
            ];
        }

        self::saveCart($cart);
        self::recalculateCart();
    }

    public static function updateQuantity(string $itemKey, int $qty): void
    {
        $cart = self::getCart();
        if (isset($cart['items'][$itemKey])) {
            if ($qty <= 0) {
                unset($cart['items'][$itemKey]);
            } else {
                $cart['items'][$itemKey]['quantity'] = $qty;
            }
            self::saveCart($cart);
            self::recalculateCart();
        }
    }

    public static function removeItem(string $itemKey): void
    {
        $cart = self::getCart();
        if (isset($cart['items'][$itemKey])) {
            unset($cart['items'][$itemKey]);
            self::saveCart($cart);
            self::recalculateCart();
        }
    }

    public static function applyCoupon(string $code): bool
    {
        $coupon = FoodDataService::validateCoupon($code);
        if (! $coupon) {
            return false;
        }

        $cart = self::getCart();
        $cart['coupon'] = [
            'code' => strtoupper($code),
            'type' => $coupon['type'],
            'value' => $coupon['value'],
            'description' => $coupon['description'],
        ];

        self::saveCart($cart);
        self::recalculateCart();

        return true;
    }

    public static function removeCoupon(): void
    {
        $cart = self::getCart();
        $cart['coupon'] = null;
        $cart['discount'] = 0;
        self::saveCart($cart);
        self::recalculateCart();
    }

    public static function clearCart(): void
    {
        session()->forget('cart');
    }

    public static function recalculateCart(): void
    {
        $cart = self::getCart();

        $subtotal = 0;
        foreach ($cart['items'] as $item) {
            $subtotal += $item['unit_price'] * $item['quantity'];
        }

        $discount = 0;
        if ($cart['coupon']) {
            $coupon = $cart['coupon'];
            if ($coupon['type'] === 'percentage') {
                $discount = (int) round(($subtotal * $coupon['value']) / 100);
            } else {
                $discount = (int) $coupon['value'];
            }
        }

        // Limit discount to subtotal
        if ($discount > $subtotal) {
            $discount = $subtotal;
        }

        $cart['discount'] = $discount;
        self::saveCart($cart);
    }

    public static function getTotals(): array
    {
        $cart = self::getCart();
        $subtotal = 0;
        foreach ($cart['items'] as $item) {
            $subtotal += $item['unit_price'] * $item['quantity'];
        }

        $discount = $cart['discount'] ?? 0;
        $shipping = empty($cart['items']) ? 0 : 15000; // Flat shipping if items present
        $total = $subtotal - $discount + $shipping;
        if ($total < 0) {
            $total = 0;
        }

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping' => $shipping,
            'total' => $total,
        ];
    }
}
