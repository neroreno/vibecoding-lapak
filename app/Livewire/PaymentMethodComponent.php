<?php

namespace App\Livewire;

use App\Services\CartService;
use App\Services\FoodDataService;
use Livewire\Component;

class PaymentMethodComponent extends Component
{
    public string $step = 'methods';

    public string $selectedMethod = '';

    public string $selectedMethodName = '';

    public string $selectedSubMethod = '';

    public string $paymentDetail = '';

    public bool $showReceipt = false;

    public bool $isProcessing = false;

    public array $order = [];

    public array $paymentMethods = [
        'qris' => [
            'name' => 'QRIS',
            'icon' => '🔳',
            'badge' => 'SCAN & BAYAR',
            'description' => 'Scan kode QR menggunakan aplikasi pembayaran mana pun yang mendukung QRIS (GoPay, DANA, OVO, Mobile Banking, dll).',
            'detail_label' => 'Scan QR Code di bawah',
        ],
        'virtual_account' => [
            'name' => 'Virtual Account',
            'icon' => '🏦',
            'badge' => 'TRANSFER BANK',
            'description' => 'Bayar melalui transfer ATM, Mobile Banking, atau Internet Banking ke nomor Virtual Account.',
            'detail_label' => 'Nomor Virtual Account',
            'sub_methods' => [
                'bca' => ['name' => 'BCA Virtual Account', 'number' => '8800 1234 5678 9012'],
                'mandiri' => ['name' => 'Mandiri Virtual Account', 'number' => '8800 1234 5678 9013'],
                'bri' => ['name' => 'BRI Virtual Account', 'number' => '8800 1234 5678 9014'],
                'bni' => ['name' => 'BNI Virtual Account', 'number' => '8800 1234 5678 9015'],
            ],
        ],
        'rekening' => [
            'name' => 'Rekening Bank',
            'icon' => '💳',
            'badge' => 'TRANSFER MANUAL',
            'description' => 'Transfer langsung ke rekening bank kami. Konfirmasi akan diproses setelah pembayaran masuk.',
            'detail_label' => 'Nomor Rekening',
            'sub_methods' => [
                'bca' => ['name' => 'BCA', 'number' => '123-456-7890', 'atas_nama' => 'PT FoodEats Indonesia'],
                'mandiri' => ['name' => 'Mandiri', 'number' => '123-00-9999-0001', 'atas_nama' => 'PT FoodEats Indonesia'],
                'bni' => ['name' => 'BNI', 'number' => '012-345-6789', 'atas_nama' => 'PT FoodEats Indonesia'],
            ],
        ],
        'e_wallet' => [
            'name' => 'E-Wallet',
            'icon' => '📱',
            'badge' => 'DOMPET DIGITAL',
            'description' => 'Bayar menggunakan dompet digital favorit Anda. Pembayaran instan dan mudah.',
            'detail_label' => 'Nomor Tujuan',
            'sub_methods' => [
                'dana' => ['name' => 'DANA', 'number' => '0812-3456-7891'],
                'gopay' => ['name' => 'GoPay', 'number' => '0812-3456-7890'],
            ],
        ],
        'cash' => [
            'name' => 'Bayar Tunai',
            'icon' => '💵',
            'badge' => 'CASH / COD',
            'description' => 'Bayar tunai langsung saat kurir sampai di lokasi Anda. Siapkan uang pas untuk memudahkan transaksi.',
            'detail_label' => 'Bayar saat kurir tiba',
        ],
    ];

    public function mount()
    {
        $cart = CartService::getCart();
        if (empty($cart['items'])) {
            return redirect()->route('menu')->with('show-toast', [
                'type' => 'warning',
                'message' => 'Keranjang kosong. Tambahkan menu terlebih dahulu.',
            ]);
        }
    }

    public function selectMethod(string $method): void
    {
        $this->selectedMethod = $method;
        $this->selectedSubMethod = '';
        $this->paymentDetail = '';
        $this->showReceipt = false;
    }

    public function selectSubMethod(string $group, string $sub): void
    {
        $this->selectedSubMethod = $sub;
        $method = $this->paymentMethods[$group];
        $subData = $method['sub_methods'][$sub];
        $this->paymentDetail = $subData['number'];
        $this->selectedMethodName = $subData['name'];
    }

    public function confirmPayment(): void
    {
        $this->isProcessing = true;

        $cart = CartService::getCart();
        $totals = CartService::getTotals();

        // Generate order data
        $orderId = 'FE-'.date('Ymd').'-'.rand(1000, 9999);

        // Build payment method display name
        $methodName = $this->paymentMethods[$this->selectedMethod]['name'];
        if ($this->selectedSubMethod) {
            $methodName .= ' - '.$this->selectedMethodName;
        }

        $this->order = [
            'id' => $orderId,
            'name' => session('checkout_name', session('user_name', '')),
            'phone' => session('checkout_phone', session('user_phone', '')),
            'address' => session('checkout_address', session('user_address', '')),
            'city' => session('checkout_city', session('user_city', '')),
            'postalCode' => session('checkout_postal_code', session('user_postal_code', '')),
            'deliveryNotes' => session('checkout_delivery_notes', ''),
            'paymentMethod' => $methodName,
            'paymentMethodKey' => $this->selectedMethod,
            'paymentDetail' => $this->paymentDetail,
            'items' => $cart['items'],
            'totals' => $totals,
            'status' => 'Pembayaran Berhasil',
            'estimated_arrival' => '30–50 Menit',
            'created_at' => now()->toIso8601String(),
        ];

        // Save order & clear cart
        FoodDataService::addOrder($this->order);
        CartService::clearCart();
        $this->dispatch('cart-updated');

        // Move to success step
        $this->step = 'success';
        $this->isProcessing = false;
    }

    public function toggleReceipt(): void
    {
        $this->showReceipt = ! $this->showReceipt;
    }

    public function render()
    {
        $cart = CartService::getCart();

        return view('livewire.payment-method-component', [
            'cartItems' => $cart['items'] ?? [],
            'totals' => $this->order['totals'] ?? CartService::getTotals(),
        ])->layout('layouts.app');
    }
}
