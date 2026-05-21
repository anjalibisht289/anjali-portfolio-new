<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartComponent extends Component
{
    public function render()
    {
        $records = Cart::with(['product'])
        ->where("user_id", Auth::user()->id)
        ->get();
        return view('livewire.cart-component',[ "records"=>$records]);
    }

    public function remove_cart($id){
        Cart::destroy($id);
    }

    public function increment_qty($id){
        $cart = Cart::with(['product'])->find($id);
       $old_qty = $cart->qty;
       $max_qty = $cart->product->qty;

       if($old_qty<$max_qty){
         $new_qty = $old_qty+1;
         $cart->qty = $new_qty;
         $cart->save();
       }
       else{
         $this->dispatch("error", message:"Out of stock");
       }
    }

    public function decrement_qty($id){
        $cart = Cart::with(['product'])->find($id);

       $old_qty = $cart->qty;

       if($old_qty>1){
         $cart->qty = $old_qty - 1;
         $cart->save();
       }

       

       

    }
}
