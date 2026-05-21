<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function payment(){
        return $this->belongsTo(Payment::class, "payment_id", "id");
    }

    public function user(){
        return $this->belongsTo(User::class, "user_id", "id");
    }

    public function order_details(){
        return $this->hasMany(OrderDetail::class, "order_id", "id");
    }
}
