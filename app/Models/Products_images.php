<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products_images extends Model
{
    //
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $table = 'products_images';
    protected $primaryKey = 'id';
    protected $fillable = ['product_id', 'image_path', 'is_primary'];
    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class);
    }
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
}
