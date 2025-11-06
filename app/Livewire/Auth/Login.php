<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth; 

#[Layout('components.layouts.auth')]
class Login extends Component
{
    public $email;
    public $password;

    public function login()
    {
    
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            return $this->redirect('/dashboard', navigate: true);
        } else {
            session()->flash('error', 'Email atau password salah.');
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
