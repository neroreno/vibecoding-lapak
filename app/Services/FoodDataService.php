<?php

namespace App\Services;

class FoodDataService
{
    private static array $categories = [
        'pizza-pasta' => 'PIZZA & PASTA',
        'mie-nasi' => 'MIE & NASI',
        'ayam-daging' => 'AYAM & DAGING',
        'salad-sehat' => 'SALAD & SEHAT',
        'cemilan-minuman' => 'CEMILAN & MINUMAN',
        'seafood' => 'SEAFOOD',
        'makanan-penutup' => 'MAKANAN PENUTUP',
    ];

    private static array $products = [
        [
            'id' => 1,
            'code' => 'KD-001',
            'slug' => 'pizza-pepperoni-brutal',
            'name' => 'Pizza Pepperoni Brutal',
            'price' => 65000,
            'discount_price' => 50000,
            'category' => 'pizza-pasta',
            'rating' => 4.8,
            'review_count' => 142,
            'estimated_time' => 25,
            'description' => 'Pizza tebal berlapis pepperoni sapi pilihan, saus marinara asam segar, dan keju mozzarella melimpah di atas adonan roti panggang garing brutal.',
            'variants' => [
                'Ukuran' => ['Reguler', 'Jumbo (+15000)'],
            ],
            'addons' => [
                ['id' => 1, 'name' => 'Extra Keju', 'price' => 8000],
                ['id' => 2, 'name' => 'Sosis Tambahan', 'price' => 5000],
            ],
            'diet_labels' => ['Halal'],
            'image' => '/images/pizza.png',
        ],
        [
            'id' => 2,
            'code' => 'KD-002',
            'slug' => 'nasi-goreng-gila-level-5',
            'name' => 'Nasi Goreng Gila Level 5',
            'price' => 35000,
            'discount_price' => null,
            'category' => 'mie-nasi',
            'rating' => 4.6,
            'review_count' => 98,
            'estimated_time' => 15,
            'description' => 'Nasi goreng bumbu jawa tradisional pedas brutal level 5 dengan campuran bakso, sosis, telur orek, dan suwiran ayam gila.',
            'variants' => [
                'Ukuran' => ['Porsi Normal', 'Porsi Gila (+8000)'],
            ],
            'addons' => [
                ['id' => 3, 'name' => 'Telur Ceplok', 'price' => 4000],
                ['id' => 4, 'name' => 'Kerupuk Kaleng Extra', 'price' => 2000],
            ],
            'diet_labels' => ['Halal'],
            'image' => '/images/nasigoreng.png',
        ],
        [
            'id' => 3,
            'code' => 'KD-003',
            'slug' => 'burger-double-smash-black',
            'name' => 'Burger Double Smash Black',
            'price' => 48000,
            'discount_price' => 40000,
            'category' => 'ayam-daging',
            'rating' => 4.9,
            'review_count' => 210,
            'estimated_time' => 20,
            'description' => 'Burger hitam arang bambu dengan dua beef patty premium yang dihancurkan tipis garing, keju cheddar meleleh, acar, bawang bombay karamel, dan saus rahasia.',
            'variants' => [
                'Tingkat Kematangan' => ['Medium Well', 'Well Done'],
            ],
            'addons' => [
                ['id' => 5, 'name' => 'Extra Beef Patty', 'price' => 15000],
                ['id' => 6, 'name' => 'Extra Keju Cheddar', 'price' => 5000],
            ],
            'diet_labels' => ['Halal'],
            'image' => '/images/burger.png',
        ],
        [
            'id' => 4,
            'code' => 'KD-004',
            'slug' => 'mie-ayam-bakso-jumbo',
            'name' => 'Mie Ayam Bakso Jumbo',
            'price' => 28000,
            'discount_price' => null,
            'category' => 'mie-nasi',
            'rating' => 4.5,
            'review_count' => 76,
            'estimated_time' => 12,
            'description' => 'Mie kenyal buatan sendiri disajikan dengan ayam semur manis gurih, kuah kaldu hangat terpisah, sayuran hijau segar, dan 3 butir bakso sapi jumbo padat daging.',
            'variants' => [
                'Tipe Mie' => ['Mie Lebar', 'Mie Halus', 'Mie Karet'],
            ],
            'addons' => [
                ['id' => 7, 'name' => 'Pangsit Goreng (2 pcs)', 'price' => 4000],
                ['id' => 8, 'name' => 'Bakso Tambahan', 'price' => 6000],
            ],
            'diet_labels' => ['Halal'],
            'image' => '/images/mieayam.png',
        ],
        [
            'id' => 5,
            'code' => 'KD-005',
            'slug' => 'caesar-salad-ayam-panggang',
            'name' => 'Caesar Salad Ayam Panggang',
            'price' => 42000,
            'discount_price' => 38000,
            'category' => 'salad-sehat',
            'rating' => 4.4,
            'review_count' => 54,
            'estimated_time' => 15,
            'description' => 'Campuran daun selada romaine segar, potongan dada ayam panggang empuk, crouton garing roti tawar, parutan keju parmesan premium, dan dressing Caesar creamy buatan sendiri.',
            'variants' => [
                'Tipe Salad' => ['Sayuran Saja', 'Dengan Ayam (+10000)'],
            ],
            'addons' => [
                ['id' => 9, 'name' => 'Extra Dada Ayam', 'price' => 10000],
                ['id' => 10, 'name' => 'Telur Rebus', 'price' => 4000],
            ],
            'diet_labels' => ['Halal', 'Bebas Gluten'],
            'image' => '/images/salad.png',
        ],
        [
            'id' => 6,
            'code' => 'KD-006',
            'slug' => 'es-kopi-susu-aren-brutal',
            'name' => 'Es Kopi Susu Aren Brutal',
            'price' => 22000,
            'discount_price' => null,
            'category' => 'cemilan-minuman',
            'rating' => 4.7,
            'review_count' => 180,
            'estimated_time' => 8,
            'description' => 'Perpaduan espresso ganda biji kopi arabika robusta pilihan, susu segar creamy, dan gula aren organik cair kental yang manis legit brutal.',
            'variants' => [
                'Es & Gula' => ['Normal Ice / Normal Sugar', 'Less Ice / Less Sugar', 'No Ice / No Sugar'],
            ],
            'addons' => [
                ['id' => 11, 'name' => 'Coffee Jelly Shot', 'price' => 3000],
                ['id' => 12, 'name' => 'Espresso Shot Tambahan', 'price' => 5000],
            ],
            'diet_labels' => ['Halal', 'Vegetarian'],
            'image' => '/images/eskopi.png',
        ],
        [
            'id' => 7,
            'code' => 'KD-007',
            'slug' => 'kentang-goreng-truffle-parmesan',
            'name' => 'Kentang Goreng Truffle Parmesan',
            'price' => 30000,
            'discount_price' => 25000,
            'category' => 'cemilan-minuman',
            'rating' => 4.5,
            'review_count' => 64,
            'estimated_time' => 10,
            'description' => 'Kentang goreng potongan tebal yang digoreng garing keemasan, disemprot minyak truffle wangi mewah, ditaburi parutan keju parmesan, dan daun parsley cincang.',
            'variants' => [
                'Saus cocolan' => ['Saus Sambal', 'Saus Mayones', 'Tanpa Saus'],
            ],
            'addons' => [
                ['id' => 13, 'name' => 'Extra Saus Truffle Mayo', 'price' => 5000],
            ],
            'diet_labels' => ['Halal', 'Vegetarian'],
            'image' => '/images/kentang.png',
        ],
        [
            'id' => 8,
            'code' => 'KD-008',
            'slug' => 'ayam-goreng-krispi-saus-keju',
            'name' => 'Ayam Goreng Krispi Saus Keju',
            'price' => 38000,
            'discount_price' => null,
            'category' => 'ayam-daging',
            'rating' => 4.7,
            'review_count' => 112,
            'estimated_time' => 15,
            'description' => 'Dua potong ayam goreng berlapis tepung krispi keriting super renyah dibalut saus keju cheddar cair hangat gurih asin sedikit pedas.',
            'variants' => [
                'Bagian Ayam' => ['Dada & Paha Atas', 'Paha Bawah & Sayap'],
            ],
            'addons' => [
                ['id' => 14, 'name' => 'Nasi Putih Hangat', 'price' => 5000],
                ['id' => 15, 'name' => 'Saus Keju Extra', 'price' => 4000],
            ],
            'diet_labels' => ['Halal'],
            'image' => '/images/ayamkeju.png',
        ],
        [
            'id' => 9,
            'code' => 'KD-009',
            'slug' => 'spageti-aglio-olio-udang',
            'name' => 'Spageti Aglio Olio Udang',
            'price' => 45000,
            'discount_price' => 38000,
            'category' => 'pizza-pasta',
            'rating' => 4.6,
            'review_count' => 88,
            'estimated_time' => 20,
            'description' => 'Spageti aglio olio dengan minced garlic, cabai rawit, dan udang besar segar yang ditumis dengan minyak zaitun extra virgin. Sederhana tapi brutal rasanya.',
            'variants' => [
                'Ukuran' => ['Reguler', 'Jumbo (+12000)'],
            ],
            'addons' => [
                ['id' => 16, 'name' => 'Extra Udang', 'price' => 12000],
                ['id' => 17, 'name' => 'Keju Parmesan Tabur', 'price' => 5000],
            ],
            'diet_labels' => ['Halal', 'Bebas Gluten'],
            'image' => '/images/spageti.png',
        ],
        [
            'id' => 10,
            'code' => 'KD-010',
            'slug' => 'nasi-kebuli-kambing',
            'name' => 'Nasi Kebuli Kambing',
            'price' => 55000,
            'discount_price' => null,
            'category' => 'mie-nasi',
            'rating' => 4.8,
            'review_count' => 65,
            'estimated_time' => 30,
            'description' => 'Nasi kebuli kambing khas Timur Tengah dengan daging kambing empuk berbumbu kari rempah kaya, nasi gurih harum, disajikan dengan acar dan bawang goreng.',
            'variants' => [
                'Porsi' => ['Reguler', 'Jumbo (+15000)'],
            ],
            'addons' => [
                ['id' => 18, 'name' => 'Tambah Daging Kambing', 'price' => 20000],
                ['id' => 19, 'name' => 'Telur Rebus', 'price' => 4000],
            ],
            'diet_labels' => ['Halal'],
            'image' => '/images/kebuli.png',
        ],
        [
            'id' => 11,
            'code' => 'KD-011',
            'slug' => 'steak-sapi-lada-hitam',
            'name' => 'Steak Sapi Lada Hitam',
            'price' => 72000,
            'discount_price' => 62000,
            'category' => 'ayam-daging',
            'rating' => 4.9,
            'review_count' => 156,
            'estimated_time' => 30,
            'description' => 'Beef steak pilihan bagian tenderloin, dimasak medium rare hingga medium well sesuai selera, disiram saus lada hitam kental gurih pedas. Disajikan dengan kentang goreng dan sayuran segar.',
            'variants' => [
                'Tingkat Kematangan' => ['Medium Rare', 'Medium', 'Medium Well', 'Well Done'],
            ],
            'addons' => [
                ['id' => 20, 'name' => 'Saus Lada Hitam Extra', 'price' => 5000],
                ['id' => 21, 'name' => 'Kentang Wedges Tambahan', 'price' => 8000],
                ['id' => 22, 'name' => 'Mushroom Gravy Sauce', 'price' => 7000],
            ],
            'diet_labels' => ['Halal'],
            'image' => '/images/steak.png',
        ],
        [
            'id' => 12,
            'code' => 'KD-012',
            'slug' => 'ikan-bakar-sambal-matah',
            'name' => 'Ikan Bakar Sambal Matah',
            'price' => 47000,
            'discount_price' => 42000,
            'category' => 'seafood',
            'rating' => 4.7,
            'review_count' => 93,
            'estimated_time' => 25,
            'description' => 'Ikan kakap merah segar utuh yang dibakar sempurna dengan bumbu rempah dasar. Disajikan dengan sambal matah khas Bali yang pedas segar, lalapan, dan sambal terasi.',
            'variants' => [
                'Sambal' => ['Sambal Matah', 'Sambal Terasi', 'Sambal Mangga'],
            ],
            'addons' => [
                ['id' => 23, 'name' => 'Nasi Putih', 'price' => 5000],
                ['id' => 24, 'name' => 'Nasi Uduk', 'price' => 6000],
                ['id' => 25, 'name' => 'Extra Sambal Matah', 'price' => 4000],
            ],
            'diet_labels' => ['Halal'],
            'image' => '/images/ikanbakar.png',
        ],
        [
            'id' => 13,
            'code' => 'KD-013',
            'slug' => 'matcha-dessert-creamy',
            'name' => 'Matcha Dessert Creamy',
            'price' => 25000,
            'discount_price' => null,
            'category' => 'makanan-penutup',
            'rating' => 4.5,
            'review_count' => 47,
            'estimated_time' => 10,
            'description' => 'Dessert matcha ala Jepang dengan layer biskuit, creamy cheese, dan jelly matcha autentik. Manis pas, tekstur creamy lumer di mulut. Topping stroberi segar.',
            'variants' => [
                'Ukuran' => ['Reguler Cup', 'Jumbo Cup (+8000)'],
            ],
            'addons' => [
                ['id' => 26, 'name' => 'Extra Matcha Powder', 'price' => 3000],
                ['id' => 27, 'name' => 'Ice Cream Vanilla', 'price' => 7000],
            ],
            'diet_labels' => ['Halal', 'Vegetarian'],
            'image' => '/images/matcha.png',
        ],
        [
            'id' => 14,
            'code' => 'KD-014',
            'slug' => 'tumis-kangkung-cah-udang',
            'name' => 'Tumis Kangkung Cah Udang',
            'price' => 32000,
            'discount_price' => 28000,
            'category' => 'salad-sehat',
            'rating' => 4.4,
            'review_count' => 38,
            'estimated_time' => 12,
            'description' => 'Tumis kangkung segar dengan bumbu bawang putih, cabai merah besar, dan udang kupas. Dimasak dengan teknik cah (tumis cepat) agar kangkung tetap hijau renyah.',
            'variants' => [
                'Level Pedas' => ['Tidak Pedas', 'Pedas Sedang', 'Pedas Berani (+5000)'],
            ],
            'addons' => [
                ['id' => 28, 'name' => 'Extra Udang', 'price' => 10000],
                ['id' => 29, 'name' => 'Tahu Goreng', 'price' => 3000],
            ],
            'diet_labels' => ['Halal', 'Vegetarian'],
            'image' => '/images/kangkung.png',
        ],
        [
            'id' => 15,
            'code' => 'KD-015',
            'slug' => 'milkshake-coklat-brutal',
            'name' => 'Milkshake Coklat Brutal',
            'price' => 28000,
            'discount_price' => 22000,
            'category' => 'cemilan-minuman',
            'rating' => 4.8,
            'review_count' => 201,
            'estimated_time' => 8,
            'description' => 'Milkshake coklat kental creamy dengan perpaduan es krim vanilla, susu full cream, dan coklat bubuk Belgia pilihan. Topping whipped cream dan meses coklat brutal.',
            'variants' => [
                'Ukuran' => ['Small (16oz)', 'Medium (22oz)', 'Large (32oz) (+5000)'],
            ],
            'addons' => [
                ['id' => 30, 'name' => 'Extra Whipped Cream', 'price' => 3000],
                ['id' => 31, 'name' => 'Boba Pearl', 'price' => 5000],
                ['id' => 32, 'name' => 'Oreo Crumb', 'price' => 4000],
            ],
            'diet_labels' => ['Halal', 'Vegetarian'],
            'image' => '/images/milkshake.png',
        ],
    ];

    private static array $coupons = [
        'DISKON10' => ['type' => 'percentage', 'value' => 10, 'description' => 'Potongan 10%'],
        'PUASKENYANG' => ['type' => 'fixed', 'value' => 15000, 'description' => 'Potongan Rp15.000'],
    ];

    public static function getCategories(): array
    {
        return self::$categories;
    }

    public static function getProducts(): array
    {
        return self::$products;
    }

    public static function findProductBySlug(string $slug): ?array
    {
        foreach (self::$products as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }

        return null;
    }

    public static function findProductById(int $id): ?array
    {
        foreach (self::$products as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }

    public static function getSimilarProducts(string $category, int $excludeId, int $limit = 3): array
    {
        $filtered = array_filter(self::$products, function ($p) use ($category, $excludeId) {
            return $p['category'] === $category && $p['id'] !== $excludeId;
        });

        return array_slice($filtered, 0, $limit);
    }

    public static function getFilteredProducts(
        ?string $search = '',
        ?array $selectedCategories = [],
        ?int $priceMin = null,
        ?int $priceMax = null,
        ?float $minRating = null,
        ?array $dietLabels = [],
        ?string $sortBy = 'relevansi'
    ): array {
        $filtered = self::$products;

        if (! empty($search)) {
            $filtered = array_filter($filtered, function ($p) use ($search) {
                return stripos($p['name'], $search) !== false || stripos($p['description'], $search) !== false;
            });
        }

        if (! empty($selectedCategories)) {
            $filtered = array_filter($filtered, function ($p) use ($selectedCategories) {
                return in_array($p['category'], $selectedCategories);
            });
        }

        if ($priceMin !== null) {
            $filtered = array_filter($filtered, function ($p) use ($priceMin) {
                $price = $p['discount_price'] ?? $p['price'];

                return $price >= $priceMin;
            });
        }

        if ($priceMax !== null) {
            $filtered = array_filter($filtered, function ($p) use ($priceMax) {
                $price = $p['discount_price'] ?? $p['price'];

                return $price <= $priceMax;
            });
        }

        if ($minRating !== null) {
            $filtered = array_filter($filtered, function ($p) use ($minRating) {
                return $p['rating'] >= $minRating;
            });
        }

        if (! empty($dietLabels)) {
            $filtered = array_filter($filtered, function ($p) use ($dietLabels) {
                foreach ($dietLabels as $label) {
                    if (in_array($label, $p['diet_labels'])) {
                        return true;
                    }
                }

                return false;
            });
        }

        // Sorting
        usort($filtered, function ($a, $b) use ($sortBy) {
            $priceA = $a['discount_price'] ?? $a['price'];
            $priceB = $b['discount_price'] ?? $b['price'];

            switch ($sortBy) {
                case 'harga-terendah':
                    return $priceA <=> $priceB;
                case 'harga-tertinggi':
                    return $priceB <=> $priceA;
                case 'rating':
                    return $b['rating'] <=> $a['rating'];
                case 'terbaru':
                    return $b['id'] <=> $a['id'];
                case 'relevansi':
                default:
                    return 0;
            }
        });

        return $filtered;
    }

    public static function validateCoupon(string $code): ?array
    {
        $code = strtoupper(trim($code));

        return self::$coupons[$code] ?? null;
    }

    // Order helper simulation saved in session
    public static function getOrders(): array
    {
        return session('orders', []);
    }

    public static function addOrder(array $order): void
    {
        $orders = session('orders', []);
        $orders[$order['id']] = $order;
        session(['orders' => $orders]);
    }

    public static function getOrderById(string $id): ?array
    {
        $orders = session('orders', []);

        return $orders[$id] ?? null;
    }
}
