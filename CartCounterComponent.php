<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Product;


class CartCounterComponent extends Component
{
    public $total=0;
    public function render()
    {
        if(Auth::check()){
            $this->total = Cart::where("user_id", Auth::user()->id)->count();
        }
        return view('livewire.cart-counter-component');
    }

    public function add_cart($product_id){
    //   first check this product for the current user added or not
       $user_id = Auth::user()->id;

       $cart = Cart::where("user_id", $user_id)
       ->where("product_id", $product_id)->first();

       if(! $cart){
          $cart = new Cart;
          $cart->product_id = $product_id;
          $cart->user_id = $user_id;
          $cart->save();
          $this->dispatch("success", message:"new product carted");
       }
       else{
        $this->dispatch("error", message:"already carted");
       }
    }
}
