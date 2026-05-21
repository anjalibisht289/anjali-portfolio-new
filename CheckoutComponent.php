<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\UserDetail;
use App\Models\Payment;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Cart;



class CheckoutComponent extends Component
{
    public $local_address, $pincode, $district, $state, $mobile;

    public function mount(){
        // this function will run only 1 time
        //  if user detail is saved, get old user detail of current login user
        $user_detail = UserDetail::where("user_id", Auth::user()->id)->first();

        if($user_detail){
            // if user detail is available
            $this->local_address = $user_detail->local_address;
            $this->pincode = $user_detail->pincode;
            $this->district = $user_detail->district;
            $this->state = $user_detail->state;
            $this->mobile = $user_detail->mobile;
        }

    }


    public function render()
    {
        return view('livewire.checkout-component');
    }

    public function save_address(){
        $this->validate([
            "local_address"=>"required",
            "pincode"=>"required",
            "district"=>"required",
            "state"=>"required",
            "mobile"=>"required"
        ]);

        // check old data is available or not

        $user_detail = UserDetail::where("user_id", Auth::user()->id)->first();
        if($user_detail){
            // user detail is available
            // update
            $user_detail->local_address= $this->local_address;
            $user_detail->district = $this->district;
            $user_detail->pincode= $this->pincode;
            $user_detail->state = $this->state;
            $user_detail->mobile = $this->mobile;
            $user_detail->save();
        }
        else{
            // user detail is not available
            // insert
            $obj = new UserDetail;
            $obj->user_id = Auth::user()->id;
            $obj->local_address= $this->local_address;
            $obj->district = $this->district;
            $obj->pincode= $this->pincode;
            $obj->state = $this->state;
            $obj->mobile = $this->mobile;
            $obj->save();
        }

        // calculate total amount

        $carts = Cart::with(['product'])
        ->where("user_id", Auth::user()->id)->get();

        $amount= 0;
        foreach($carts as $cart){
            $qty = $cart->qty;
            $sale_price = $cart->product->sale_price;
            $total = $qty * $sale_price;
            $amount +=$total;
        }        

        // create new payment for total amount
        $payment = new Payment;
        $payment->user_id = Auth::user()->id;
        $payment->amount = $amount;
        $payment->save();
        


        // create new order for current payment
        $order = new Order;
        $order->user_id = Auth::user()->id;
        $order->payment_id = $payment->id;
        $order->save();
        // return dd($order->payment);


        // create new order details for current order
        $carts = Cart::with(['product'])
        ->where("user_id", Auth::user()->id)->get();

        foreach($carts as $cart){
            $order_detail = new OrderDetail;
            $order_detail->order_id = $order->id;
            $order_detail->product_id = $cart->product_id;
            $order_detail->qty = $cart->qty;
            $order_detail->mrp = $cart->product->mrp;
            $order_detail->sale_price = $cart->product->sale_price;
            $order_detail->save();
        }

        // empty the cart
        Cart::where("user_id", Auth::user()->id)->delete();

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://www.instamojo.com/api/1.1/payment-requests/');
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER,
                    array("X-Api-Key:c3539571eb40e8b7415cf1cce9ff9bb9",
                        "X-Auth-Token:9563991672802b618e33d64b7af42742"));
        $payload = Array(
            'purpose' => 'new order',
            'amount' => $amount,
            'phone' => $this->mobile,
            'buyer_name' => Auth::user()->name,
            'redirect_url' => 'http://127.0.0.1:8000/payment',
            'send_email' => true,
            'webhook' => 'http://www.example.com/webhook/',
            'send_sms' => true,
            'email' => 'foo@example.com',
            'allow_repeated_payments' => false
        );
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
        $response = curl_exec($ch);
        curl_close($ch); 

        // echo $response;

        $data = json_decode($response, true);

        $payment_request_id = $data["payment_request"]["id"];

        // now save this id to payment record to update in future
        $payment->payment_request_id = $payment_request_id;
        $payment->save();

        $longurl = $data["payment_request"]["longurl"];

        return redirect()->away($longurl);
    }
}