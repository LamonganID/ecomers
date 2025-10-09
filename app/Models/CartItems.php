<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartItems extends Model
{
    use HasFactory;
    protected $fillable = ['cart_id', 'product_id', 'quantity', 'varians_id'];

    //
    public function cart(){
        return $this->belongsTo(Carts::class, 'cart_id');
    }

    public function product(){
        return $this->belongsTo(Products::class);
    }

    public function variant(){
        return $this->belongsTo(Varian::class, 'varians_id');
    }

}
