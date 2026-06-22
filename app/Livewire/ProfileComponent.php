<?php

namespace App\Livewire;

use Livewire\Component;

class ProfileComponent extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $address = '';

    public string $city = '';

    public string $postalCode = '';

    public function mount()
    {
        // Setup initial default user if empty
        if (! session()->has('user_name')) {
            session([
                'user_name' => 'Rafi Kantoran',
                'user_email' => 'rafi.kantoran@example.com',
                'user_phone' => '081234567890',
                'user_address' => 'Gedung Cyber 2 Lantai 12, Jl. HR Rasuna Said',
                'user_city' => 'Jakarta Selatan',
                'user_postal_code' => '12950',
            ]);
        }

        $this->name = session('user_name', '');
        $this->email = session('user_email', '');
        $this->phone = session('user_phone', '');
        $this->address = session('user_address', '');
        $this->city = session('user_city', '');
        $this->postalCode = session('user_postal_code', '');
    }

    public function saveProfile()
    {
        $this->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'required|regex:/^(\+62|62|0)[0-9]{9,13}$/',
            'address' => 'required|string|min:10|max:255',
            'city' => 'required|string|max:100',
            'postalCode' => 'required|digits:5',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
            'address.required' => 'Alamat wajib diisi.',
            'address.min' => 'Alamat minimal 10 karakter.',
            'postalCode.digits' => 'Kode pos harus 5 angka.',
        ]);

        session([
            'user_name' => $this->name,
            'user_email' => $this->email,
            'user_phone' => $this->phone,
            'user_address' => $this->address,
            'user_city' => $this->city,
            'user_postal_code' => $this->postalCode,
        ]);

        $this->dispatch('show-toast', type: 'success', message: 'Profil berhasil diperbarui!');
    }

    public function render()
    {
        return view('livewire.profile-component')->layout('layouts.app');
    }
}
