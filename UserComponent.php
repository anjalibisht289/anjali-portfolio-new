<?php

namespace App\Livewire;
use  App\Models\User;
use Livewire\WithPagination;


use Livewire\Component;

class UserComponent extends Component
{
    use WithPagination;

    public $user_id;
    public $name,$email;

    public function render()
    {
        $users = User::paginate(10);
        return view('livewire.user-component',["users"=>$users]);
    }

    public function delete($id){
        User::destroy($id);
        // dd($id);
    }

    public function edit($id){
      $this->user_id=$id;
      $user = User::find($id);
      $this->name = $user->name;
      $this->email = $user->email;

      $this->dispatch("edit_modal",task:"open");
    }
   
    public function update(){
        $this->validate([
            "name"=>"required",
            "email"=>"required"
        ]);
    //   get old 
         $user = User::find($this->user_id);
         $user->name = $this->name ;
         $user->email = $this->email;

        $user->save();
      $this->dispatch("edit_modal",task:"close");

    }
   
}
