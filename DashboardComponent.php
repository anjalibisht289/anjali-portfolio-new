<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;


class DashboardComponent extends Component
{
    use WithFileUploads;

    public $profile;

    public function render()
    {
        return view('livewire.dashboard-component');
    }

    public function change_profile(){
        // dd('hello');
        $this->validate([
            "profile"=>"image|max:1024"
        ]);

        $url = $this->profile->storePublicly('profiles', 'public');
        // dd($url);

        $user = Auth::user();
        $user->profile = $url;
        $user->save();

        $this->dispatch("success", message:"profile uploaded successfully");
        $this->reset("profile");
    }
   
}
