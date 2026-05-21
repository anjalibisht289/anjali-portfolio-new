<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Wishlist;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\Auth;

class HomeComponent extends Component
{
    #[Url] 
    public $search;
    public $categories;

    public function render()
    {
        $records = Product::
        when($this->search, function($query, $search){
            return $query->where("name","like","%".$search."%");
        })
        ->paginate(10);
        return view('livewire.home-component',["records"=>$records]);
    }

    public function add_cart($product_id){
        // first check this product for the current user added or not
        if(!Auth::check()){
            $this->dispatch("error",message:"You have no account");
            return;
        }
        $user_id = Auth::user()->id;

        $cart = Cart::where("user_id", $user_id)
        ->where("product_id", $product_id)->first();

        if(! $cart){
            // if item does not exist
            $cart = new Cart();
            $cart->product_id = $product_id;
            $cart->user_id = $user_id;
            $cart->save();
            $this->dispatch("success",message:"New product carted");
        }
        else{
            $this->dispatch("error",message:"Product already carted");
        }    
    }

    public function mount(){
        $this->categories = Category::all();
    }

    public function wishlist($id){
      $wish = Wishlist::where('user_id', Auth::id())
      ->where('product_id',$id)->exists();
      

      if($wish){
        $this->dispatch("error", message:'Already in wishlist');
        return;
      }
      $wishlist = new Wishlist();
      $wishlist->user_id = Auth::id();
      $wishlist->product_id = $id;
      $wishlist->save();

      $this->dispatch("success",message:"Added to wishlist");
    }
}
