# Product Requirement Document (PRD)
## FoodEats – Web E-Commerce Penjualan Makanan (Frontend Phase)

---

| Atribut | Detail |
|---|---|
| **Versi** | 1.0 |
| **Tanggal Dibuat** | 20 Juni 2026 |
| **Tanggal Revisi** | — |
| **Status** | Draft / Ready for Review |
| **Penulis** | Tim Product & Frontend |
| **Stakeholder** | Product Manager, Lead Frontend Dev, UI/UX Designer, QA Engineer |
| **Tech Stack** | Laravel 11 (Blade Layout), Laravel Livewire v3, Tailwind CSS v3, Alpine.js |

---

## Daftar Isi

1. [Ringkasan Eksekutif](#1-ringkasan-eksekutif)
2. [Tujuan & OKR Frontend](#2-tujuan--okr-frontend)
3. [Target Pengguna & Persona](#3-target-pengguna--persona)
4. [Cakupan Fitur & Halaman](#4-cakupan-fitur--halaman)
5. [Arsitektur Komponen Livewire](#5-arsitektur-komponen-livewire)
6. [Desain Sistem & Token UI](#6-desain-sistem--token-ui)
7. [Wireframe & Tata Letak Per Halaman](#7-wireframe--tata-letak-per-halaman)
8. [Spesifikasi Komponen UI](#8-spesifikasi-komponen-ui)
9. [User Flow & Diagram Navigasi](#9-user-flow--diagram-navigasi)
10. [State Management & Livewire Events](#10-state-management--livewire-events)
11. [Validasi & Penanganan Error](#11-validasi--penanganan-error)
12. [Performa & Optimasi](#12-performa--optimasi)
13. [Aksesibilitas (A11y)](#13-aksesibilitas-a11y)
14. [Responsivitas & Breakpoint](#14-responsivitas--breakpoint)
15. [Animasi & Transisi](#15-animasi--transisi)
16. [Integrasi API & Endpoint Frontend](#16-integrasi-api--endpoint-frontend)
17. [Kriteria Penerimaan (Acceptance Criteria)](#17-kriteria-penerimaan-acceptance-criteria)
18. [Out of Scope](#18-out-of-scope)
19. [Risiko & Mitigasi](#19-risiko--mitigasi)
20. [Timeline & Milestone](#20-timeline--milestone)
21. [Glosarium](#21-glosarium)

---

## 1. Ringkasan Eksekutif

**FoodEats** adalah platform e-commerce berbasis web yang memungkinkan pengguna memesan makanan secara daring dari berbagai restoran dan merchant mitra. Fase ini berfokus **sepenuhnya pada implementasi frontend**, mencakup antarmuka pengguna yang reaktif, responsif, dan berperforma tinggi.

Platform dibangun di atas **Laravel 11** sebagai backend + templating, **Livewire v3** sebagai engine reaktivitas SPA-like tanpa menulis JavaScript penuh, **Tailwind CSS v3** sebagai utility-first CSS framework, dan **Alpine.js** untuk micro-interaksi ringan yang tidak memerlukan Livewire round-trip.

### Prinsip Utama Frontend

| Prinsip | Penjelasan |
|---|---|
| **Mobile-First Design** | Semua tampilan dioptimalkan untuk lebar 375px lalu diskalakan ke `sm:` (640px) → `md:` (768px) → `lg:` (1024px) → `xl:` (1280px) |
| **Reaktivitas Tinggi** | Livewire wire:model, wire:click, dan wire:loading digunakan konsisten; tidak ada *page reload* untuk interaksi utama |
| **Zero-Jank UX** | Target LCP < 2,5 detik; CLS < 0,1; FID < 100ms |
| **Aksesibel** | Memenuhi standar WCAG 2.1 Level AA |
| **Konsistensi Visual** | Satu sistem token warna, tipografi, dan spasi yang diterapkan secara seragam |

---

## 2. Tujuan & OKR Frontend

### Objective 1 – Pengalaman Pengguna Mulus
- **KR 1.1:** Waktu dari buka halaman hingga produk dapat diklik (Time to Interactive) ≤ 3 detik pada jaringan 4G.
- **KR 1.2:** 0 error JavaScript kritis di console pada alur pembelian utama (Catalog → Cart → Checkout → Success).
- **KR 1.3:** Skor Lighthouse performa ≥ 85 pada halaman Katalog dan Checkout.

### Objective 2 – Konversi Pesanan Tinggi
- **KR 2.1:** Tombol "Tambah ke Keranjang" dapat diakses dalam 2 tap/klik dari halaman manapun.
- **KR 2.2:** Formulir Checkout memiliki validasi real-time; tidak ada error yang muncul *setelah* submit.
- **KR 2.3:** Halaman Success Page menampilkan informasi pesanan lengkap dalam ≤ 1 detik setelah redirect.

### Objective 3 – Kualitas Kode & Maintainability
- **KR 3.1:** Setiap komponen Livewire memiliki satu tanggung jawab tunggal (Single Responsibility Principle).
- **KR 3.2:** Tidak ada inline style; semua styling menggunakan kelas Tailwind atau konfigurasi `tailwind.config.js`.
- **KR 3.3:** Semua komponen terdokumentasi dengan komentar `{{-- @component --}}` di Blade.

---

## 3. Target Pengguna & Persona

### Persona 1 – "Rafi", Karyawan Kantoran (Primary)
- **Usia:** 24–35 tahun
- **Device:** Smartphone (Android/iOS), sesekali laptop saat makan siang
- **Kebutuhan:** Pesan cepat saat break, ingin tahu estimasi waktu, sering repeat order
- **Pain Point:** Aplikasi lambat saat jam makan siang (peak traffic), terlalu banyak langkah checkout

### Persona 2 – "Sari", Ibu Rumah Tangga (Secondary)
- **Usia:** 30–45 tahun
- **Device:** Tablet dan smartphone
- **Kebutuhan:** Cari makanan berdasarkan kategori/diet (halal, vegetarian), ingin lihat foto jelas
- **Pain Point:** Navigasi yang membingungkan, tidak yakin apakah pesanan masuk

### Persona 3 – "Budi", Mahasiswa (Secondary)
- **Usia:** 18–24 tahun
- **Device:** Smartphone dengan koneksi kadang tidak stabil
- **Kebutuhan:** Harga terjangkau, filter berdasarkan harga, promo
- **Pain Point:** Halaman berat di koneksi lambat, promo tidak jelas

---

## 4. Cakupan Fitur & Halaman

### 4.1 Daftar Halaman

| No | Halaman | Route Laravel | Komponen Livewire Utama |
|---|---|---|---|
| 1 | Home Page | `/` | `HomeComponent` |
| 2 | Food Catalog | `/menu` | `CatalogComponent` |
| 3 | Product Detail | `/menu/{slug}` | `ProductDetailComponent` |
| 4 | Cart Page | `/cart` | `CartComponent` |
| 5 | Checkout | `/checkout` | `CheckoutComponent` |
| 6 | Order Success | `/order/success/{id}` | `OrderSuccessComponent` |
| 7 | Order History | `/orders` | `OrderHistoryComponent` |
| 8 | User Profile | `/profile` | `ProfileComponent` |
| 9 | Auth – Login | `/login` | Blade + Alpine.js |
| 10 | Auth – Register | `/register` | Blade + Alpine.js |

### 4.2 Fitur Per Halaman

#### Home Page
- Hero section dengan carousel promo (auto-slide setiap 5 detik, dapat di-pause)
- Section kategori makanan (horizontal scroll pada mobile)
- Section "Produk Terpopuler" (grid 2 kolom mobile, 4 kolom desktop)
- Section "Penawaran Hari Ini" (countdown timer real-time)
- Section testimoni pelanggan
- Banner unduh aplikasi mobile (opsional, dapat dikonfigurasi)

#### Food Catalog
- Search bar dengan debounce 300ms menggunakan `wire:model.debounce`
- Filter sidebar (desktop) / filter bottom sheet (mobile):
  - Kategori (Checkbox multi-select)
  - Rentang Harga (Range slider)
  - Rating minimum (Bintang selector)
  - Label diet (Halal, Vegetarian, Vegan, Bebas Gluten)
  - Waktu pengiriman estimasi
- Sorting dropdown: Relevansi, Harga Terendah, Harga Tertinggi, Rating, Terbaru
- Grid produk: 1 kolom (mobile) → 2 kolom (sm) → 3 kolom (lg) → 4 kolom (xl)
- Pagination atau Infinite Scroll (dapat dikonfigurasi via feature flag)
- Empty state saat filter tidak menghasilkan produk
- Skeleton loading saat data sedang dimuat

#### Product Detail
- Galeri foto (carousel + thumbnail strip)
- Nama, harga, rating, jumlah ulasan
- Deskripsi panjang (read more / collapse)
- Pilihan varian (ukuran, level pedas, dll.) dengan radio button
- Add-ons / Toppings (multi-select checkbox + harga tambahan)
- Kolom catatan untuk dapur
- Quantity selector (increment/decrement)
- Tombol "Tambah ke Keranjang" sticky di mobile
- Section ulasan dengan pagination
- Section "Produk Serupa"

#### Cart Page / Sidebar
- Daftar item dengan gambar, nama, varian, harga
- Quantity adjuster per item (+ / –)
- Tombol hapus item
- Ringkasan biaya: Subtotal, Ongkos Kirim (placeholder), Diskon Promo, Total
- Input kode voucher dengan validasi real-time
- Tombol "Lanjut ke Checkout"
- Empty cart state dengan CTA ke halaman katalog
- Cart dapat ditampilkan sebagai sidebar (desktop) atau halaman penuh (mobile)

#### Checkout
- Stepper navigasi: (1) Pengiriman → (2) Pembayaran → (3) Konfirmasi
- Form Pengiriman: nama penerima, nomor HP, alamat lengkap, kota, kode pos, catatan kurir
- Peta / input alamat dengan autocomplete (integrasi Google Maps API)
- Pilihan waktu pengiriman: Sekarang / Jadwalkan
- Pilihan metode pembayaran:
  - Transfer Bank (BCA, Mandiri, BNI, BRI)
  - E-Wallet (GoPay, OVO, DANA, ShopeePay)
  - QRIS
  - Kartu Kredit/Debit
  - COD (Cash on Delivery) — jika tersedia di area
- Ringkasan pesanan (collapsible di mobile)
- Checkbox konfirmasi syarat & ketentuan
- Tombol "Bayar Sekarang" dengan loading state

#### Order Success
- Animasi sukses (checkmark animasi)
- Nomor pesanan + tombol salin
- Ringkasan pesanan singkat
- Estimasi waktu tiba
- Tombol "Lacak Pesanan"
- Tombol "Kembali ke Beranda"
- Rekomendasi produk (upsell)

---

## 5. Arsitektur Komponen Livewire

### 5.1 Hierarki Komponen

```
layouts/
└── app.blade.php                  # Layout utama
    ├── partials/
    │   ├── navbar.blade.php        # Navbar global (Alpine.js untuk mobile menu)
    │   └── footer.blade.php        # Footer global
    └── [page-slot]
        │
        ├── livewire/home.blade.php               ← HomeComponent
        ├── livewire/catalog.blade.php             ← CatalogComponent
        │   └── livewire/product-card.blade.php   ← ProductCardComponent (child)
        ├── livewire/product-detail.blade.php      ← ProductDetailComponent
        │   └── livewire/review-list.blade.php    ← ReviewListComponent (child)
        ├── livewire/cart.blade.php                ← CartComponent
        │   └── livewire/cart-item.blade.php      ← CartItemComponent (child)
        ├── livewire/checkout.blade.php            ← CheckoutComponent
        └── livewire/order-success.blade.php       ← OrderSuccessComponent
```

### 5.2 Deskripsi Komponen

#### `HomeComponent`
```
Namespace  : App\Livewire\HomeComponent
View       : resources/views/livewire/home.blade.php
State      : $featuredProducts (collection), $categories (collection),
             $flashSaleEndTime (Carbon), $promoSlides (array)
Methods    : mount(), loadFeaturedProducts(), loadCategories()
Events     : Emits: —  |  Listens: cart-updated
```

#### `CatalogComponent`
```
Namespace  : App\Livewire\CatalogComponent
View       : resources/views/livewire/catalog.blade.php
State      : $search (string), $selectedCategories (array),
             $priceMin (int), $priceMax (int), $minRating (float),
             $dietLabels (array), $sortBy (string), $perPage (int),
             $products (paginator), $isLoading (bool)
Methods    : mount(), updatedSearch(), updatedFilters(),
             applyFilters(), resetFilters(), loadMore()
Computed   : getFilteredProductsProperty()
Events     : Emits: filter-applied  |  Listens: —
Watchers   : $search → debounce 300ms
```

#### `CartComponent`
```
Namespace  : App\Livewire\CartComponent
View       : resources/views/livewire/cart.blade.php
State      : $items (array), $couponCode (string),
             $discount (int), $isValidCoupon (bool),
             $isSidebarOpen (bool)
Methods    : mount(), addItem($productId, $qty, $addons),
             removeItem($itemKey), updateQuantity($itemKey, $qty),
             applyCoupon(), clearCart(), openSidebar(), closeSidebar()
Computed   : getSubtotalProperty(), getTotalProperty(), getItemCountProperty()
Events     : Emits: cart-updated  |  Listens: add-to-cart
```

#### `CheckoutComponent`
```
Namespace  : App\Livewire\CheckoutComponent
View       : resources/views/livewire/checkout.blade.php
State      : $currentStep (int: 1|2|3),
             $name, $phone, $address, $city, $postalCode,
             $deliveryNotes, $deliveryTime (string),
             $paymentMethod (string), $agreedToTerms (bool),
             $isProcessing (bool)
Methods    : mount(), nextStep(), prevStep(), validateStep(),
             placeOrder(), calculateTotal()
Validation : Laravel Livewire real-time rules
Events     : Emits: order-placed  |  Listens: cart-updated
```

#### `ProductDetailComponent`
```
Namespace  : App\Livewire\ProductDetailComponent
View       : resources/views/livewire/product-detail.blade.php
State      : $product (model), $selectedVariant (array),
             $selectedAddons (array), $quantity (int),
             $notes (string), $activeImageIndex (int)
Methods    : mount($slug), selectVariant($key, $value),
             toggleAddon($addonId), incrementQty(), decrementQty(),
             addToCart()
Computed   : getTotalPriceProperty()
Events     : Emits: add-to-cart  |  Listens: —
```

### 5.3 Pola Event Bus

```
ProductDetailComponent
    --[emit: add-to-cart]--> CartComponent
        --[emit: cart-updated]--> Navbar (badge count)
        --[emit: cart-updated]--> HomeComponent (opsional)

CheckoutComponent
    --[emit: order-placed]--> OrderSuccessComponent (via redirect)
```

---

## 6. Desain Sistem & Token UI

### 6.1 Palet Warna

```js
// tailwind.config.js – extend colors
colors: {
  brand: {
    50:  '#FFF7ED',
    100: '#FFEDD5',
    200: '#FED7AA',
    300: '#FDBA74',
    400: '#FB923C',
    500: '#F97316',  // Primary – Orange utama
    600: '#EA580C',  // Primary Dark
    700: '#C2410C',
    800: '#9A3412',
    900: '#7C2D12',
  },
  surface: {
    bg:       '#FAFAF9',  // Background halaman
    card:     '#FFFFFF',  // Card background
    overlay:  '#00000066', // Modal overlay
    border:   '#E5E7EB',  // Border default
  },
  text: {
    primary:   '#111827',  // Judul utama
    secondary: '#6B7280',  // Teks deskripsi
    muted:     '#9CA3AF',  // Placeholder, caption
    inverse:   '#FFFFFF',  // Teks di atas warna gelap
  },
  status: {
    success: '#16A34A',
    warning: '#D97706',
    error:   '#DC2626',
    info:    '#2563EB',
  },
}
```

### 6.2 Tipografi

| Role | Font Family | Weight | Size (Mobile → Desktop) |
|---|---|---|---|
| Display / Hero | `'Poppins', sans-serif` | 700–800 | `text-3xl` → `text-5xl` |
| Heading H1 | `'Poppins', sans-serif` | 700 | `text-2xl` → `text-4xl` |
| Heading H2 | `'Poppins', sans-serif` | 600 | `text-xl` → `text-3xl` |
| Heading H3 | `'Poppins', sans-serif` | 600 | `text-lg` → `text-2xl` |
| Body Default | `'Inter', sans-serif` | 400 | `text-base` (16px) |
| Body Small | `'Inter', sans-serif` | 400 | `text-sm` (14px) |
| Label / Caption | `'Inter', sans-serif` | 500 | `text-xs` (12px) |
| Harga / Numerik | `'Inter', sans-serif` | 600–700 | Kontekstual |

### 6.3 Spasi & Border Radius

```
Spacing scale: Tailwind default (4px base unit)
Border radius:
  - Button: rounded-xl (12px)
  - Card: rounded-2xl (16px)
  - Input: rounded-lg (8px)
  - Badge: rounded-full
  - Modal: rounded-3xl (24px)

Shadow:
  - Card hover: shadow-md
  - Dropdown: shadow-lg
  - Modal: shadow-2xl
```

### 6.4 Ikon

Library: **Heroicons v2** (outline default, solid untuk state aktif)

```html
<!-- Contoh penggunaan -->
<x-heroicon-o-shopping-cart class="w-6 h-6" />   <!-- Cart ikon -->
<x-heroicon-s-star class="w-4 h-4 text-yellow-400" /> <!-- Rating aktif -->
```

---

## 7. Wireframe & Tata Letak Per Halaman

### 7.1 Navbar (Global)

**Desktop (lg+):**
```
┌──────────────────────────────────────────────────────────────────┐
│ [LOGO FoodEats]   [Menu] [Promo] [Tentang]   [🔍] [🛒 3] [Login]│
└──────────────────────────────────────────────────────────────────┘
```

**Mobile (<lg):**
```
┌──────────────────────────────┐
│ [☰]  [LOGO FoodEats]   [🛒 3]│
└──────────────────────────────┘
        ↓ saat hamburger diklik
┌──────────────────────────────┐
│ [✕ Tutup]                    │
│ ─────────────────────────────│
│ 🏠 Beranda                   │
│ 🍔 Menu                      │
│ 🎁 Promo                     │
│ 📋 Pesanan Saya              │
│ 👤 Profil                    │
│ ─────────────────────────────│
│ [🔍 Cari makanan...]         │
└──────────────────────────────┘
```

**Spesifikasi Navbar:**
- `position: sticky; top: 0; z-index: 50`
- Tinggi: `h-16` (64px)
- Background: `bg-white/95 backdrop-blur-sm`
- Border bawah: `border-b border-surface-border`
- Badge keranjang: circle merah, angka item, maks tampil "9+"
- Saat scroll > 20px: tambah `shadow-sm`

### 7.2 Home Page

**Mobile:**
```
┌──────────────────────────────┐
│         [NAVBAR]             │
├──────────────────────────────┤
│  ┌────────────────────────┐  │
│  │   HERO CAROUSEL        │  │
│  │   "Pesan Sekarang,     │  │
│  │    Nikmati Sekarang"   │  │
│  │   [Pesan Sekarang]     │  │
│  │   ○ ● ○ ○             │  │
│  └────────────────────────┘  │
├──────────────────────────────┤
│  Kategori Populer            │
│  ← [🍕][🍜][🍗][🥗][🍱] →  │
│     (horizontal scroll)      │
├──────────────────────────────┤
│  ⏰ Penawaran Hari Ini       │
│  Berakhir: 02:45:13          │
│  ┌─────┐ ┌─────┐            │
│  │ IMG │ │ IMG │            │
│  │Nama │ │Nama │            │
│  │Rp.. │ │Rp.. │            │
│  └─────┘ └─────┘            │
├──────────────────────────────┤
│  🔥 Produk Terpopuler        │
│  ┌─────┐ ┌─────┐            │
│  │ IMG │ │ IMG │            │
│  │Nama │ │Nama │            │
│  │Rp.. │ │Rp.. │            │
│  └─────┘ └─────┘            │
│  [Lihat Semua Menu]          │
├──────────────────────────────┤
│  ⭐ Apa Kata Pelanggan       │
│  ← [Testimoni Card] →        │
├──────────────────────────────┤
│         [FOOTER]             │
└──────────────────────────────┘
```

**Desktop (lg+):**
```
┌────────────────────────────────────────────────────────┐
│                       [NAVBAR]                          │
├────────────────────────────────────────────────────────┤
│  ┌──────────────────────────────────────────────────┐  │
│  │              HERO CAROUSEL (full-width)           │  │
│  │   Headline besar di kiri | Gambar visual di kanan │  │
│  │   [Pesan Sekarang]  [Lihat Menu]                  │  │
│  └──────────────────────────────────────────────────┘  │
├────────────────────────────────────────────────────────┤
│  Kategori: [🍕 Pizza][🍜 Mie][🍗 Ayam][🥗 Salad][+]  │
├────────────────────────────────────────────────────────┤
│  ⏰ Flash Sale              🔥 Terpopuler              │
│  ┌──────────────────┐      ┌─────┐┌─────┐┌─────┐┌────┐│
│  │ Grid 4 kolom     │      │     ││     ││     ││    ││
│  │ produk flash sale│      │     ││     ││     ││    ││
│  └──────────────────┘      └─────┘└─────┘└─────┘└────┘│
├────────────────────────────────────────────────────────┤
│  ⭐ Testimoni (3 card horizontal)                       │
├────────────────────────────────────────────────────────┤
│                       [FOOTER]                          │
└────────────────────────────────────────────────────────┘
```

### 7.3 Food Catalog

**Mobile:**
```
┌──────────────────────────────┐
│         [NAVBAR]             │
├──────────────────────────────┤
│ [🔍 Cari makanan...]        │
│ [Filter ▼] [Urutkan ▼]      │
├──────────────────────────────┤
│ Hasil: 48 produk ditemukan   │
├──────────────────────────────┤
│  ┌─────┐ ┌─────┐            │
│  │ IMG │ │ IMG │            │
│  │Nama │ │Nama │            │
│  │⭐4.5│ │⭐4.2│            │
│  │Rp25k│ │Rp18k│            │
│  │[+]  │ │[+]  │            │
│  └─────┘ └─────┘            │
│  (repeat... 2 cols)          │
│  [Muat Lebih Banyak]         │
└──────────────────────────────┘
```
> Filter ditampilkan sebagai **bottom sheet** saat tombol "Filter" diklik.

**Desktop (lg+):**
```
┌────────────────────────────────────────────────────────┐
│                       [NAVBAR]                          │
├────────────────────────────────────────────────────────┤
│ [🔍 Cari makanan... lebar penuh]    [Urutkan ▼]        │
├──────────┬─────────────────────────────────────────────┤
│ FILTER   │  Hasil: 48 produk                           │
│ ─────────│  ┌───┐ ┌───┐ ┌───┐ ┌───┐                  │
│ Kategori │  │   │ │   │ │   │ │   │                  │
│ □ Pizza  │  │   │ │   │ │   │ │   │                  │
│ □ Ayam   │  └───┘ └───┘ └───┘ └───┘                  │
│ □ Mie    │  (4 kolom grid)                            │
│ □ Salad  │                                             │
│ ─────────│  [« 1 2 3 ... 12 »]                        │
│ Harga    │                                             │
│ Rp0–100k │                                             │
│ ─────────│                                             │
│ Rating   │                                             │
│ ★★★★☆+  │                                             │
│ ─────────│                                             │
│ Diet     │                                             │
│ □ Halal  │                                             │
│ □ Vegan  │                                             │
│ [Reset]  │                                             │
└──────────┴─────────────────────────────────────────────┘
```

### 7.4 Product Detail

**Mobile:**
```
┌──────────────────────────────┐
│ [← Kembali]                  │
├──────────────────────────────┤
│  ┌────────────────────────┐  │
│  │    Foto Produk         │  │
│  │    (carousel)          │  │
│  │  [●○○○]               │  │
│  └────────────────────────┘  │
│  [IMG1][IMG2][IMG3][IMG4]    │ ← thumbnail strip
├──────────────────────────────┤
│ Nama Produk                  │
│ ⭐ 4.7  (128 ulasan)         │
│ Rp 35.000                    │
├──────────────────────────────┤
│ Deskripsi...                 │
│ [Lihat selengkapnya ▼]       │
├──────────────────────────────┤
│ Pilih Ukuran                 │
│ ○ Reguler  ○ Jumbo           │
├──────────────────────────────┤
│ Tambahan (Opsional)          │
│ □ Extra Keju   +Rp5.000      │
│ □ Saus Spesial +Rp3.000      │
├──────────────────────────────┤
│ Catatan untuk dapur          │
│ [                          ] │
├──────────────────────────────┤
│ Ulasan (128)                 │
│ ┌──────────────────────────┐ │
│ │ 👤 Rafi  ⭐⭐⭐⭐⭐     │ │
│ │ "Enak sekali!"           │ │
│ └──────────────────────────┘ │
│ [Lihat semua ulasan]         │
├──────────────────────────────┤
│ Produk Serupa                │
│ ← [Card][Card][Card] →      │
└──────────────────────────────┘
│ ─── STICKY BOTTOM BAR ────  │ ← fixed bottom
│ [– 1 +]    [🛒 Tambah Rp35k]│
└──────────────────────────────┘
```

### 7.5 Cart

**Desktop – Sidebar:**
```
┌──────────────────────┬──────────────────────────────────┐
│   [Halaman Utama]    │  Keranjang (3 item)          [✕] │
│                      │  ─────────────────────────────── │
│                      │  [IMG] Nasi Goreng Spesial        │
│                      │        Reguler, Extra Telur       │
│                      │        [– 2 +]          Rp70.000  │
│                      │  [🗑 Hapus]                        │
│                      │  ─────────────────────────────── │
│                      │  [IMG] Mie Ayam Bakso              │
│                      │        [– 1 +]          Rp25.000  │
│                      │  ─────────────────────────────── │
│                      │  Kode Voucher                     │
│                      │  [VOUCHER-CODE    ] [Pakai]       │
│                      │  ─────────────────────────────── │
│                      │  Subtotal         Rp95.000        │
│                      │  Diskon           -Rp10.000       │
│                      │  Ongkir           Rp15.000        │
│                      │  Total            Rp100.000       │
│                      │  ─────────────────────────────── │
│                      │  [  Lanjut ke Checkout  ]         │
└──────────────────────┴──────────────────────────────────┘
```

### 7.6 Checkout – Stepper

```
┌─────────────────────────────────────────────────────────┐
│  ①Pengiriman ──── ②Pembayaran ──── ③Konfirmasi          │
├─────────────────────────────────────────────────────────┤
│  STEP 1: Alamat Pengiriman                              │
│  ┌──────────────────┐  ┌──────────────────┐            │
│  │ Nama Penerima    │  │ No. Telepon      │            │
│  └──────────────────┘  └──────────────────┘            │
│  ┌────────────────────────────────────────┐            │
│  │ Alamat Lengkap                         │            │
│  └────────────────────────────────────────┘            │
│  ┌──────────────────┐  ┌──────────────────┐            │
│  │ Kota             │  │ Kode Pos         │            │
│  └──────────────────┘  └──────────────────┘            │
│  ┌────────────────────────────────────────┐            │
│  │ Catatan untuk Kurir (opsional)         │            │
│  └────────────────────────────────────────┘            │
│  Waktu Pengiriman: ● Sekarang  ○ Jadwalkan            │
│                    [Pilih tanggal & jam]                │
│                                 [Lanjut →]             │
├─────────────────────────────────────────────────────────┤
│  Ringkasan Pesanan  [▼ lihat detail]                    │
│  Total: Rp100.000                                       │
└─────────────────────────────────────────────────────────┘
```

### 7.7 Order Success

```
┌─────────────────────────────────────────────────────────┐
│                                                         │
│              ✅ (animasi checkmark)                     │
│                                                         │
│         Pesanan Berhasil Dibuat!                        │
│                                                         │
│    No. Pesanan: #FE-20260620-0042  [📋 Salin]          │
│                                                         │
│  ─────────────────────────────────────────────────────  │
│  2x Nasi Goreng Spesial               Rp70.000          │
│  1x Mie Ayam Bakso                    Rp25.000          │
│  ─────────────────────────────────────────────────────  │
│  Estimasi tiba: 25–35 menit                             │
│  Ke: Jl. Sudirman No. 10, Jakarta                       │
│                                                         │
│  [  Lacak Pesanan  ]   [Kembali ke Beranda]             │
│                                                         │
│  ─────────────────────────────────────────────────────  │
│  Mungkin Kamu Suka Juga:                                │
│  [Card][Card][Card]                                     │
└─────────────────────────────────────────────────────────┘
```

---

## 8. Spesifikasi Komponen UI

### 8.1 Product Card

```
Ukuran: w-full (mobile) | w-[calc(50%-8px)] (sm) | w-[calc(25%-12px)] (lg+)
Tinggi: auto (konten driven)
Struktur:
  - [Gambar produk]        h-40 | h-48, object-cover, rounded-t-2xl
  - [Badge Kategori]       absolute top-2 left-2, bg-brand-500 text-white text-xs px-2 py-0.5 rounded-full
  - [Badge Diskon]         absolute top-2 right-2, bg-red-500 text-white text-xs
  - [Nama]                 font-semibold text-text-primary line-clamp-2 mt-2
  - [Rating + Ulasan]      ⭐ angka (n ulasan) – text-sm text-text-secondary
  - [Estimasi Waktu]       🕐 xx menit – text-xs text-text-muted
  - [Harga]                font-bold text-brand-600 | harga coret jika ada diskon
  - [Tombol Tambah]        w-8 h-8 bg-brand-500 rounded-full text-white, bottom-right

State:
  - Default
  - Hover: shadow-md, tombol tambah muncul (opacity transition)
  - Out of stock: overlay abu-abu + teks "Habis"
  - Loading: Skeleton (animate-pulse)
```

### 8.2 Tombol (Button)

| Variant | Kelas Tailwind | Penggunaan |
|---|---|---|
| Primary | `bg-brand-500 hover:bg-brand-600 text-white font-semibold py-3 px-6 rounded-xl transition-colors` | CTA utama |
| Secondary | `border-2 border-brand-500 text-brand-500 hover:bg-brand-50 font-semibold py-3 px-6 rounded-xl` | Aksi sekunder |
| Ghost | `text-brand-500 hover:bg-brand-50 font-medium py-2 px-4 rounded-lg` | Aksi tersier |
| Danger | `bg-red-500 hover:bg-red-600 text-white font-semibold py-3 px-6 rounded-xl` | Hapus/batalkan |
| Disabled | `opacity-50 cursor-not-allowed` | Ditambahkan ke semua variant saat disabled |
| Loading | Tambah `wire:loading` spinner, teks diganti "Memproses..." | Saat Livewire action |

### 8.3 Form Input

```html
<!-- Input standar -->
<div class="flex flex-col gap-1">
  <label class="text-sm font-medium text-text-primary">Label</label>
  <input
    wire:model="fieldName"
    class="w-full px-4 py-3 rounded-lg border border-surface-border
           focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent
           placeholder:text-text-muted text-text-primary bg-white
           transition-all duration-200"
    placeholder="Placeholder..."
  />
  @error('fieldName')
    <span class="text-xs text-status-error flex items-center gap-1">
      <x-heroicon-o-exclamation-circle class="w-3 h-3" />
      {{ $message }}
    </span>
  @enderror
</div>
```

### 8.4 Toast / Notification

```
Posisi: fixed bottom-4 right-4 (desktop) | bottom-4 left-4 right-4 (mobile)
Jenis:
  - Success: bg-status-success text-white  + ikon ✅
  - Error:   bg-status-error text-white    + ikon ❌
  - Info:    bg-status-info text-white     + ikon ℹ️
  - Warning: bg-status-warning text-white  + ikon ⚠️
Durasi: 3 detik auto-dismiss
Animasi: slide-in dari bawah, slide-out ke bawah
```

### 8.5 Skeleton Loading

```html
<!-- Product Card Skeleton -->
<div class="animate-pulse">
  <div class="bg-gray-200 rounded-2xl h-40 w-full mb-3"></div>
  <div class="bg-gray-200 rounded h-4 w-3/4 mb-2"></div>
  <div class="bg-gray-200 rounded h-3 w-1/2 mb-3"></div>
  <div class="bg-gray-200 rounded h-5 w-1/3"></div>
</div>
```

### 8.6 Modal

```
Overlay: fixed inset-0 bg-black/50 backdrop-blur-sm z-40
Container: fixed inset-x-4 top-1/2 -translate-y-1/2 md:inset-auto md:left-1/2
           md:-translate-x-1/2 bg-white rounded-3xl shadow-2xl z-50 p-6 max-w-md w-full
Animasi: scale-in dari center (Alpine.js x-transition)
Aksesibilitas: role="dialog", aria-modal="true", focus trap aktif
```

---

## 9. User Flow & Diagram Navigasi

### 9.1 Alur Pembelian Utama

```
[User Buka Aplikasi]
        │
        ▼
[Home Page]
        │
        ├──[Klik Kategori]──▶[Catalog Page – filter by category]
        │
        ├──[Klik Produk Populer]──▶[Product Detail Page]
        │                                    │
        │                              [Pilih Varian + Add-on]
        │                                    │
        │                              [Klik "Tambah ke Keranjang"]
        │                                    │
        │                         [Toast sukses + Cart badge update]
        │
        ▼
[Lanjut Belanja atau Buka Cart]
        │
        ▼
[Cart Page / Sidebar]
        │
        ├──[Ubah Quantity / Hapus Item]──▶[Total Update Real-time]
        ├──[Input Voucher]──▶[Validasi + Diskon Terapkan]
        │
        ▼
[Klik "Lanjut ke Checkout"]
        │
        ▼
[Checkout Step 1: Pengiriman]
        │
        ▼
[Checkout Step 2: Pembayaran]
        │
        ▼
[Checkout Step 3: Konfirmasi]
        │
        ▼
[Klik "Bayar Sekarang"] → [Loading State] → [API Call]
        │
        ├──[Sukses]──▶[Redirect ke Order Success Page]
        │
        └──[Gagal]──▶[Tampilkan Error Toast, Tetap di Checkout]
```

### 9.2 Alur Autentikasi

```
[User klik "Login" / akses halaman yang membutuhkan auth]
        │
        ▼
[Login Page]
        │
        ├──[Isi Email + Password] → [Submit]
        │       │
        │       ├──[Valid]──▶[Redirect ke halaman sebelumnya / Home]
        │       └──[Invalid]──▶[Tampilkan error inline]
        │
        └──[Belum punya akun? → Register Page]
                │
                ▼
        [Isi Form Register]
                │
                ▼
        [Verifikasi Email] → [Login otomatis] → [Home]
```

---

## 10. State Management & Livewire Events

### 10.1 Cart State Persistence

Keranjang disimpan di **Laravel Session** (bukan database) pada fase frontend ini untuk menghindari dependensi ke sistem auth.

```php
// Struktur session cart
session(['cart' => [
  'items' => [
    'key_unik' => [
      'product_id' => 1,
      'name'       => 'Nasi Goreng Spesial',
      'image'      => '/images/nasi-goreng.jpg',
      'price'      => 35000,
      'quantity'   => 2,
      'variant'    => ['ukuran' => 'Jumbo'],
      'addons'     => [['id' => 1, 'name' => 'Extra Telur', 'price' => 5000]],
      'notes'      => 'Tidak pedas',
    ],
  ],
  'coupon'   => null,
  'discount' => 0,
]]);
```

### 10.2 Livewire Event Reference

| Event Name | Emitter | Listener | Payload |
|---|---|---|---|
| `add-to-cart` | `ProductDetailComponent` | `CartComponent` | `{product_id, qty, variant, addons, notes}` |
| `cart-updated` | `CartComponent` | `Navbar`, `HomeComponent` | `{count, total}` |
| `filter-applied` | `CatalogComponent` | — | `{filters}` |
| `order-placed` | `CheckoutComponent` | — | `{order_id}` |
| `show-toast` | Semua komponen | Global Toast | `{type, message}` |
| `open-modal` | Semua komponen | Modal Container | `{component, props}` |

### 10.3 Manajemen Loading State

```php
// Setiap action Livewire yang membutuhkan loading state:
public function applyFilters()
{
    $this->isLoading = true;
    // ... logic
    $this->isLoading = false;
}
```

```html
<!-- Di blade view -->
<div wire:loading.class="opacity-50 pointer-events-none">
  <!-- Konten yang di-disable saat loading -->
</div>

<div wire:loading.flex class="hidden items-center gap-2 text-brand-500">
  <svg class="animate-spin w-4 h-4">...</svg>
  <span>Memuat...</span>
</div>
```

---

## 11. Validasi & Penanganan Error

### 11.1 Aturan Validasi Per Komponen

#### CheckoutComponent – Form Pengiriman

```php
protected $rules = [
    'name'          => 'required|string|min:3|max:100',
    'phone'         => 'required|regex:/^(\+62|62|0)[0-9]{9,13}$/',
    'address'       => 'required|string|min:10|max:255',
    'city'          => 'required|string|max:100',
    'postalCode'    => 'required|digits:5',
    'deliveryNotes' => 'nullable|string|max:200',
    'deliveryTime'  => 'required|in:now,scheduled',
    'paymentMethod' => 'required|string',
    'agreedToTerms' => 'accepted',
];

protected $messages = [
    'name.required'          => 'Nama penerima wajib diisi.',
    'name.min'               => 'Nama minimal 3 karakter.',
    'phone.required'         => 'Nomor telepon wajib diisi.',
    'phone.regex'            => 'Format nomor telepon tidak valid.',
    'address.required'       => 'Alamat lengkap wajib diisi.',
    'postalCode.digits'      => 'Kode pos harus 5 angka.',
    'agreedToTerms.accepted' => 'Anda harus menyetujui syarat & ketentuan.',
];
```

#### CatalogComponent – Search & Filter

```php
protected $rules = [
    'search'             => 'nullable|string|max:100',
    'priceMin'           => 'nullable|integer|min:0',
    'priceMax'           => 'nullable|integer|min:0|gte:priceMin',
    'minRating'          => 'nullable|numeric|between:0,5',
    'selectedCategories' => 'nullable|array',
];
```

### 11.2 Error State UI

```
Input Error:
  - Border: border-status-error
  - Message: text-xs text-status-error dengan ikon ⚠️
  - Muncul: saat blur (updatedFields) atau saat submit

Global Error:
  - Toast merah di pojok kanan bawah
  - Durasi: 5 detik (lebih lama dari toast sukses)

Network Error:
  - Banner di atas form: "Koneksi terputus. Coba lagi."
  - Tombol retry
```

---

## 12. Performa & Optimasi

### 12.1 Target Core Web Vitals

| Metrik | Target | Pengukuran |
|---|---|---|
| **LCP** (Largest Contentful Paint) | < 2,5 detik | Google PageSpeed |
| **FID** (First Input Delay) | < 100ms | Google PageSpeed |
| **CLS** (Cumulative Layout Shift) | < 0,1 | Google PageSpeed |
| **TTFB** (Time to First Byte) | < 600ms | Server timing |
| **TTI** (Time to Interactive) | < 3,5 detik | Lighthouse |

### 12.2 Strategi Optimasi

**Gambar:**
```html
<!-- Lazy loading wajib untuk semua gambar produk -->
<img
  src="{{ $product->image }}"
  alt="{{ $product->name }}"
  loading="lazy"
  width="400"
  height="300"
  class="w-full h-40 object-cover rounded-t-2xl"
/>
```

**Livewire:**
- Gunakan `wire:model.lazy` untuk input yang tidak perlu reaktivitas instan
- Gunakan `wire:model.debounce.300ms` untuk search
- Hindari `wire:poll` kecuali sangat diperlukan
- Gunakan `$this->skipRender()` di action yang tidak mengubah UI

**CSS & JS:**
- Tailwind CSS dikompilasi dengan PurgeCSS di production (hanya class yang digunakan)
- Alpine.js dimuat secara modular
- Font dipreload: `<link rel="preload" href="..." as="font">`

**Livewire Lazy Loading Komponen:**
```php
// Komponen yang tidak langsung visible di-load secara lazy
@livewire('review-list', ['productId' => $product->id], lazy: true)
```

---

## 13. Aksesibilitas (A11y)

### 13.1 Standar Target: WCAG 2.1 Level AA

### 13.2 Implementasi Wajib

| Area | Implementasi |
|---|---|
| **Kontras Warna** | Minimum rasio 4.5:1 untuk teks normal, 3:1 untuk teks besar |
| **Navigasi Keyboard** | Semua elemen interaktif dapat diakses via Tab key; focus ring visible |
| **ARIA Labels** | Semua tombol ikon memiliki `aria-label`; gambar memiliki `alt` yang deskriptif |
| **Form Labels** | Setiap input memiliki `<label>` yang terasosiasi via `for`/`id` |
| **Pesan Error** | Error dihubungkan ke input via `aria-describedby` |
| **Modal** | `role="dialog"`, `aria-modal="true"`, focus trap, close via Esc |
| **Loading State** | `aria-live="polite"` untuk area yang berubah secara async |
| **Skip Link** | `<a href="#main-content" class="sr-only focus:not-sr-only">` |
| **Reduced Motion** | Hormati `prefers-reduced-motion`; animasi dinonaktifkan jika user memilih |

```html
<!-- Contoh tombol ikon yang aksesibel -->
<button
  wire:click="openCart"
  aria-label="Buka keranjang belanja, {{ $itemCount }} item"
  class="relative p-2 rounded-lg hover:bg-gray-100 focus:outline-none
         focus:ring-2 focus:ring-brand-500 focus:ring-offset-2"
>
  <x-heroicon-o-shopping-cart class="w-6 h-6" />
  @if($itemCount > 0)
    <span aria-hidden="true"
      class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white
             text-xs font-bold rounded-full flex items-center justify-center">
      {{ $itemCount > 9 ? '9+' : $itemCount }}
    </span>
  @endif
</button>
```

---

## 14. Responsivitas & Breakpoint

### 14.1 Breakpoint Tailwind

| Prefix | Min-width | Target Device |
|---|---|---|
| (none) | 0px | Mobile portrait (375px+) |
| `sm:` | 640px | Mobile landscape / small tablet |
| `md:` | 768px | Tablet portrait |
| `lg:` | 1024px | Tablet landscape / laptop |
| `xl:` | 1280px | Desktop |
| `2xl:` | 1536px | Wide desktop |

### 14.2 Grid System

```
Mobile (default) : grid-cols-1 atau grid-cols-2
sm               : grid-cols-2
md               : grid-cols-3
lg               : grid-cols-4
```

### 14.3 Pola Adaptasi Komponen

| Komponen | Mobile | Tablet | Desktop |
|---|---|---|---|
| Filter | Bottom sheet (overlay) | Side panel collapsible | Sidebar tetap |
| Cart | Halaman penuh | Halaman penuh | Sidebar geser dari kanan |
| Navbar | Hamburger menu | Hamburger menu | Full horizontal nav |
| Hero | Stack vertikal, gambar di bawah | Dua kolom | Dua kolom, teks lebih besar |
| Checkout summary | Collapsible accordion di bawah form | Panel kanan | Panel kanan tetap |
| Product gallery | Carousel satu gambar | Carousel + thumbnail | Grid + lightbox |

---

## 15. Animasi & Transisi

### 15.1 Filosofi Animasi

Animasi digunakan untuk **memberikan konteks dan feedback**, bukan dekorasi. Setiap animasi memiliki tujuan yang jelas.

### 15.2 Inventaris Animasi

| Elemen | Jenis Animasi | Durasi | Library |
|---|---|---|---|
| Halaman masuk | Fade in dari bawah (y: 20px → 0) | 300ms | Alpine.js `x-transition` |
| Card hover | Naik sedikit (y: -2px), shadow bertambah | 200ms | Tailwind `transition` |
| Tambah ke cart | Ikon "terbang" ke arah cart badge | 500ms | Alpine.js + CSS |
| Cart badge | Bounce saat count bertambah | 400ms | CSS `@keyframes` |
| Hero carousel | Slide horizontal | 600ms | Alpine.js |
| Filter open (mobile) | Bottom sheet slide up | 300ms | Alpine.js `x-transition` |
| Modal open | Scale dari 0.95 → 1 + fade | 200ms | Alpine.js `x-transition` |
| Skeleton loading | Shimmer effect | Looping | Tailwind `animate-pulse` |
| Order success checkmark | Draw path SVG | 800ms | CSS `@keyframes` |
| Toast | Slide in dari bawah | 250ms | Alpine.js `x-transition` |
| Countdown timer | Flip number | 1 detik | Alpine.js |

### 15.3 Prefers Reduced Motion

```css
@media (prefers-reduced-motion: reduce) {
  *, ::before, ::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}
```

---

## 16. Integrasi API & Endpoint Frontend

> Fase ini adalah **frontend-only**. Endpoint berikut adalah kontrak yang disepakati dengan tim backend. Data dummy/static digunakan saat development.

### 16.1 Endpoint yang Dibutuhkan

| Method | Endpoint | Digunakan oleh | Response |
|---|---|---|---|
| GET | `/api/products` | CatalogComponent | Paginated list produk |
| GET | `/api/products/{slug}` | ProductDetailComponent | Detail produk |
| GET | `/api/categories` | CatalogComponent, HomeComponent | List kategori |
| GET | `/api/products/featured` | HomeComponent | List produk unggulan |
| POST | `/api/cart/add` | CartComponent | Cart state terbaru |
| PUT | `/api/cart/update/{key}` | CartComponent | Cart state terbaru |
| DELETE | `/api/cart/remove/{key}` | CartComponent | Cart state terbaru |
| POST | `/api/cart/coupon` | CartComponent | `{valid, discount, message}` |
| POST | `/api/orders` | CheckoutComponent | `{order_id, status}` |
| GET | `/api/orders/{id}` | OrderSuccessComponent | Detail pesanan |

### 16.2 Format Response Standar

```json
{
  "success": true,
  "data": { ... },
  "message": "Berhasil",
  "errors": null,
  "meta": {
    "current_page": 1,
    "last_page": 12,
    "per_page": 12,
    "total": 142
  }
}
```

### 16.3 Error Response

```json
{
  "success": false,
  "data": null,
  "message": "Validasi gagal",
  "errors": {
    "phone": ["Format nomor telepon tidak valid."]
  }
}
```

---

## 17. Kriteria Penerimaan (Acceptance Criteria)

### 17.1 Home Page
- [ ] Hero carousel menampilkan minimal 3 slide, auto-slide setiap 5 detik
- [ ] Carousel berhenti saat di-hover (pause on hover)
- [ ] Kategori dapat di-scroll horizontal di mobile tanpa overflow
- [ ] Countdown timer flash sale berjalan akurat dan tidak flicker
- [ ] Halaman ter-render sempurna di Chrome, Firefox, Safari (desktop & mobile)

### 17.2 Food Catalog
- [ ] Search langsung memfilter hasil dengan delay 300ms (debounce)
- [ ] Filter dapat dikombinasikan (multi-filter aktif bersamaan)
- [ ] Tombol "Reset Filter" mengembalikan semua filter ke default
- [ ] Skeleton loading muncul saat data sedang dimuat
- [ ] Empty state muncul dengan pesan dan tombol "Reset" saat tidak ada hasil
- [ ] Pagination berfungsi tanpa reload halaman

### 17.3 Product Detail
- [ ] Galeri foto berfungsi, thumbnail dapat diklik untuk mengganti foto utama
- [ ] Pilihan varian mempengaruhi harga total secara real-time
- [ ] Add-ons dapat dipilih lebih dari satu; harga bertambah real-time
- [ ] Quantity tidak bisa kurang dari 1
- [ ] Tombol "Tambah ke Keranjang" mengirim data yang benar ke CartComponent
- [ ] Toast sukses muncul setelah menambah item

### 17.4 Cart
- [ ] Quantity item dapat diubah tanpa reload; total terupdate instan
- [ ] Hapus item: konfirmasi dialog (modal) muncul sebelum dihapus
- [ ] Kode voucher valid: diskon ditampilkan dan total berkurang
- [ ] Kode voucher tidak valid: pesan error ditampilkan
- [ ] Cart kosong: empty state dengan tombol "Mulai Belanja"

### 17.5 Checkout
- [ ] Stepper menampilkan step saat ini dengan jelas
- [ ] Tidak bisa lanjut ke step berikutnya jika validasi gagal
- [ ] Error validasi muncul di bawah field terkait, bukan di atas form
- [ ] Tombol "Bayar Sekarang" menampilkan loading dan disabled saat diproses
- [ ] Jika pembayaran berhasil: redirect ke halaman success dalam 2 detik

### 17.6 Order Success
- [ ] Animasi checkmark berjalan setelah halaman dimuat
- [ ] Nomor pesanan dapat disalin dengan tombol "Salin"
- [ ] Ringkasan pesanan menampilkan semua item yang dipesan
- [ ] Tombol "Lacak Pesanan" mengarah ke halaman status pesanan

### 17.7 Responsivitas (Wajib Lulus Semua)
- [ ] Tidak ada konten terpotong atau overflow horizontal di layar 375px
- [ ] Semua tombol dapat diklik dengan mudah (minimal touch target 44x44px)
- [ ] Navbar mobile berfungsi; hamburger menu membuka dan menutup
- [ ] Filter bottom sheet (mobile) tidak menghalangi konten sepenuhnya

### 17.8 Aksesibilitas
- [ ] Semua gambar memiliki atribut `alt` yang deskriptif
- [ ] Skor aksesibilitas Lighthouse ≥ 90
- [ ] Navigasi keyboard berfungsi di seluruh alur pembelian
- [ ] Modal dapat ditutup dengan tombol `Esc`

---

## 18. Out of Scope

Fitur-fitur berikut **tidak termasuk** dalam fase frontend ini:

- Integrasi payment gateway sesungguhnya (hanya UI/flow)
- Sistem notifikasi push / email transaksional
- Halaman admin / dashboard merchant
- Fitur live tracking pesanan pada peta
- Multi-bahasa (i18n) — hanya Bahasa Indonesia
- Mode gelap (Dark Mode)
- Progressive Web App (PWA) / installable
- Sistem ulasan dan rating (UI ditampilkan, tetapi submit ulasan baru tidak diimplementasi)
- Fitur berbagi produk ke media sosial
- Integrasi Google Maps (hanya input teks, bukan picker peta)

---

## 19. Risiko & Mitigasi

| Risiko | Probabilitas | Dampak | Mitigasi |
|---|---|---|---|
| Livewire state konflik antara CartComponent dan CheckoutComponent | Sedang | Tinggi | Gunakan event bus yang terdefinisi jelas; hindari mengubah state dari komponen lain secara langsung |
| Performa lambat di mobile low-end | Tinggi | Tinggi | Lazy load gambar, minimalisasi Livewire round-trip, gunakan `wire:model.lazy` |
| Desain tidak konsisten antar halaman | Sedang | Sedang | Terapkan design token di tailwind.config.js; code review UI wajib |
| Overflow horizontal di mobile | Tinggi | Sedang | Test rutin di viewport 375px; gunakan `overflow-x-hidden` di container utama |
| Tailwind class purge menghapus class dinamis | Rendah | Tinggi | Daftarkan class dinamis di `safelist` atau gunakan complete class string (jangan string concatenation) |
| API backend belum siap saat frontend development | Tinggi | Sedang | Gunakan Laravel Factories + Seeders sebagai data dummy; buat kontrak API lebih awal |

---

## 20. Timeline & Milestone

| Sprint | Durasi | Deliverable |
|---|---|---|
| Sprint 0 | 1 minggu | Setup project (Laravel + Livewire + Tailwind), design token, layout utama, komponen dasar |
| Sprint 1 | 2 minggu | Home Page + Catalog Page (tampilan + filter) |
| Sprint 2 | 2 minggu | Product Detail Page + Cart (sidebar + page) |
| Sprint 3 | 2 minggu | Checkout Page (3 step) + Order Success Page |
| Sprint 4 | 1 minggu | Auth Pages (Login + Register) + Order History |
| Sprint 5 | 1 minggu | Bug fix, QA, optimasi performa, aksesibilitas audit |
| **Total** | **9 minggu** | Frontend Phase selesai dan siap integrasi backend |

### Definition of Done (DoD) Per Fitur
- [ ] Tampilan sesuai wireframe dan design token
- [ ] Responsif di 375px, 768px, dan 1280px
- [ ] Tidak ada error di console browser
- [ ] Livewire events terhubung dan berfungsi
- [ ] Validasi berjalan real-time
- [ ] Telah di-review oleh minimal 1 frontend developer lain
- [ ] Lulus smoke test di Chrome dan Safari

---

## 21. Glosarium

| Istilah | Definisi |
|---|---|
| **Livewire** | Framework Laravel yang memungkinkan komponen UI reaktif tanpa menulis JavaScript secara eksplisit |
| **SPA-like** | Perilaku Single Page Application (tanpa reload halaman penuh) yang dicapai menggunakan Livewire |
| **Blade** | Template engine bawaan Laravel untuk membuat tampilan HTML |
| **Alpine.js** | Framework JavaScript ringan untuk micro-interaksi UI yang tidak memerlukan Livewire round-trip |
| **Wire Model** | Direktif Livewire (`wire:model`) untuk menghubungkan input HTML ke properti PHP |
| **Cart Sidebar** | Panel geser dari sisi kanan layar yang menampilkan isi keranjang belanja (desktop) |
| **Bottom Sheet** | Panel yang muncul dari bawah layar, umum digunakan di mobile untuk filter atau opsi |
| **Skeleton Loading** | Placeholder animasi berbentuk area abu-abu yang muncul saat konten sedang dimuat |
| **Core Web Vitals** | Tiga metrik performa web utama Google: LCP, FID, dan CLS |
| **Design Token** | Nilai-nilai desain (warna, spasi, tipografi) yang disimpan sebagai variabel terpusat |
| **Debounce** | Teknik menunda eksekusi fungsi hingga setelah jeda waktu tertentu (menghindari request terlalu sering) |
| **PurgeCSS** | Alat yang menghapus class CSS yang tidak digunakan dari file build production |
| **LCP** | Largest Contentful Paint – waktu elemen terbesar di layar selesai dirender |
| **CLS** | Cumulative Layout Shift – ukuran seberapa banyak elemen bergeser secara tidak terduga |
| **WCAG** | Web Content Accessibility Guidelines – standar aksesibilitas konten web |
| **Add-ons** | Item tambahan opsional yang dapat ditambahkan ke produk (topping, saus, dll.) |
| **Feature Flag** | Konfigurasi yang memungkinkan fitur diaktifkan/dinonaktifkan tanpa deploy ulang |

---

*Dokumen ini akan diperbarui seiring perkembangan proyek. Perubahan signifikan harus dikomunikasikan ke semua stakeholder sebelum implementasi.*

*— Tim FoodEats, 20 Juni 2026*
