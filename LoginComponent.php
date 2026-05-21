<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;


class LoginComponent extends Component
{
    public $email,$password;
    public function render()
    {
        return view('livewire.login-component');
    }

    public function login(){
        $this->validate([
            "email"=>"required",
            "password"=>"required"
        ]);

        $data=[
           "email"=>$this->email,
           "password"=>$this->password
        ];

        if(Auth::attempt($data)){
            return $this->redirect('/dashboard');
        }
        else{
            $this->dispatch("error", message:"invalid, please fill the correct email or password");
        }

    }
}
