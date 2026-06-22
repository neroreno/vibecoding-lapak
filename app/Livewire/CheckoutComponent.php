<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;

class CheckoutComponent extends Component
{
    public int $currentStep = 1;

    // Step 1: Shipping Info
    public string $name = '';

    public string $phone = '';

    public string $address = '';

    public string $city = '';

    public string $postalCode = '';

    public ?string $deliveryNotes = '';

    public string $deliveryTime = 'now'; // now, scheduled

    public string $deliverySchedule = '';

    public function mount()
    {
        // Redirect if cart is empty
        $cart = CartService::getCart();
        if (empty($cart['items'])) {
            return redirect()->route('menu')->with('show-toast', [
                'type' => 'warning',
                'message' => 'Keranjang kosong. Tambahkan menu terlebih dahulu.',
            ]);
        }

        // Fill with session user data if present
        $this->name = session('user_name', '');
        $this->phone = session('user_phone', '');
        $this->address = session('user_address', '');
        $this->city = session('user_city', '');
        $this->postalCode = session('user_postal_code', '');
    }

    public function nextStep()
    {
        $this->validate([
            'name' => 'required|string|min:3|max:100',
            'phone' => 'required|regex:/^(\+62|62|0)[0-9]{9,13}$/',
            'address' => 'required|string|min:10|max:255',
            'city' => 'required|string|max:100',
            'postalCode' => 'required|digits:5',
            'deliveryNotes' => 'nullable|string|max:200',
            'deliveryTime' => 'required|in:now,scheduled',
        ], [
            'name.required' => 'Nama penerima wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'address.min' => 'Alamat minimal 10 karakter.',
            'postalCode.digits' => 'Kode pos harus 5 angka.',
        ]);

        // Simpan data pengiriman ke session agar bisa dipakai di halaman payment
        session([
            'checkout_name' => $this->name,
            'checkout_phone' => $this->phone,
            'checkout_address' => $this->address,
            'checkout_city' => $this->city,
            'checkout_postal_code' => $this->postalCode,
            'checkout_delivery_notes' => $this->deliveryNotes,
            'checkout_delivery_time' => $this->deliveryTime,
            'checkout_delivery_schedule' => $this->deliverySchedule,
        ]);

        return redirect()->route('payment');
    }

    public function render()
    {
        $cart = CartService::getCart();
        $totals = CartService::getTotals();

        return view('livewire.checkout-component', [
            'cartItems' => $cart['items'],
            'totals' => $totals,
        ])->layout('layouts.app');
    }
}
