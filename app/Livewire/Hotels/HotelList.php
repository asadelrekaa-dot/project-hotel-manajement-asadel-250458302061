<?php

namespace App\Livewire\Hotels;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Hotel;

class HotelList extends Component
{
    use WithPagination;

    public $search = ''; 
    protected $paginationTheme = 'bootstrap'; 

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Hotel::query();

        if (!empty($this->search)) {
            $query->where('address', 'like', '%' . $this->search . '%')
                  ->orWhere('name', 'like', '%' . $this->search . '%');
        }

        
        $hotels = $query->orderBy('id', 'desc')->paginate(5);

        return view('livewire.hotels.hotel-list', compact('hotels'));
    }

    public function delete($id)
    {
        $hotel = Hotel::find($id);
        if ($hotel) {
            $hotel->delete();
            session()->flash('message', 'Hotel deleted successfully!');
        }
    }
}
