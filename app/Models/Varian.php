<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Varian extends Model
{
    use HasFactory;
    protected $fillable = [
        'size',
        'color',
        'stock',
        'price',
        'product_id'
    ];

    public function cartitems(){
        return $this->hasMany(CartItems::class, 'varians_id');
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    // public function GetImageAttribute()
    // {
    //     return $this->iamge ? asset('storage/' . $this->iamge) : asset('images/default-variant.png');
    // }

    public function getStatusAttribute()
    {
        if ($this->stock <= 0) {
            return 'Out of Stock';
        } elseif ($this->stock <= 10) {
            return 'Low Stock';
        } else {
            return 'In Stock';
        }
    }
}
