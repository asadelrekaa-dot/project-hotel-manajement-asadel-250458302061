<?php

namespace App\Livewire\Hotels;

use App\Models\Hotel;
use Livewire\Attributes\Title;
use Livewire\Component;

class HotelCreate extends Component
{
    #[Title('create hotel')]
    public $name, $address, $phone, $email, $stars, $check_in_time, $check_out_time;

    public function create()
    {
        // Validasi sederhana
        $this->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
            'stars' => 'required|integer|min:1|max:5',
            'check_in_time' => 'required|date',
            'check_out_time' => 'required|date|after:check_in_time',
        ]);

        // Simpan ke database
        Hotel::create([
            'name' => $this->name,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'stars' => $this->stars,
            'check_in_time' => $this->check_in_time,
            'check_out_time' => $this->check_out_time,
        ]);

        // Redirect ke halaman list
        return $this->redirect('/hotels', navigate: true);
    }

    public function render()
    {
        return view('livewire.hotels.hotel-create');
    }
}
