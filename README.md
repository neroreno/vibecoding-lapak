# vibecoding-lapak

FoodEats — A food ordering e-commerce app built with Laravel 13, Livewire 4, Tailwind CSS v4, and Alpine.js.

## Features

- Browse menu with 15 food items across 7 categories
- Product detail with variant/addon selection
- Session-based cart with coupon support
- 3-step checkout (shipping → payment → confirmation)
- Simulated payment methods: QRIS, Virtual Account, Rekening Bank, E-Wallet (Dana/GoPay), Cash (COD)
- Order history and profile management
- Database-backed authentication (register/login)
- RawBlock Design System (brutalism with zero border-radius)

## Tech Stack

- **Framework:** Laravel 13
- **Frontend:** Livewire 4 + Tailwind CSS v4 + Alpine.js
- **Database:** MySQL (local) / SQLite (testing)
- **PHP:** 8.3

## Setup

```bash
composer install
npm install
cp .env.example .env
# Configure DB credentials in .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=Database\Seeders\FoodDataSeeder --force
npm run build
composer run dev
```

## Testing

```bash
composer run test
```
