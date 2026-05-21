<?php

namespace App\Livewire;
use Livewire\Component;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistComponent extends Component
{
    public function render()
    {
        $wishlists = Wishlist::where('user_id',Auth::id())->get();
        return view('livewire.wishlist-component',['wishlists'=>$wishlists]);
    }

    public function remove($id){
        $wishlist = Wishlist::find($id);
        if($wishlist){
            $wishlist->delete();
        }
       
    }
}
