<?php

namespace App\Livewire\Hotels;

use Livewire\Component;
use App\Models\Hotel;

class HotelEdit extends Component
{
    public $hotel;
    public $name, $address, $phone, $email, $stars, $check_in_time, $check_out_time;

    public function mount($id)
    {
        $this->hotel = Hotel::findOrFail($id);

        $this->name = $this->hotel->name;
        $this->address = $this->hotel->address;
        $this->phone = $this->hotel->phone;
        $this->email = $this->hotel->email;
        $this->stars = $this->hotel->stars;
        $this->check_in_time = $this->hotel->check_in_time;
        $this->check_out_time = $this->hotel->check_out_time;
    }

    protected $rules = [
        'name' => 'required|string',
        'address' => 'required|string',
        'phone' => 'required|string',
        'email' => 'required|email',
        'stars' => 'required|integer|min:1|max:5',
        'check_in_time' => 'required|date',
        'check_out_time' => 'required|date|after:check_in_time',
    ];

    public function update()
    {
        $this->validate();

        $this->hotel->update([
            'name' => $this->name,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'stars' => $this->stars,
            'check_in_time' => $this->check_in_time,
            'check_out_time' => $this->check_out_time,
        ]);

        session()->flash('success', 'Hotel berhasil diperbarui!');
        return redirect()->route('hotels.list');
    }

    public function render()
    {
        return view('livewire.hotels.hotel-edit');
    }
}

