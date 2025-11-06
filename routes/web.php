<?php

use App\Livewire\Auth\Login;  // ✅ Tambahkan ini
use App\Livewire\Dashboard;
use App\Livewire\Hotels\HotelCreate;
use App\Livewire\Hotels\HotelEdit;
use App\Livewire\Hotels\HotelList;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', Dashboard::class);
Route::get('/hotels', HotelList::class)->name('hotels.list');
Route::get('/hotels/create', HotelCreate::class)->name('hotels.create');
Route::get('/hotels/{id}/edit', HotelEdit::class)->name('hotels.edit');

// ✅ Route login (pastikan pakai Livewire)
Route::get('/login', Login::class)->name('login');

Route::get('/login', Login::class)->name('login');
