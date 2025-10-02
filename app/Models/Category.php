<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;
    protected $fillable = 
    [
        'name', 
        'slug', 
        'path_gambar'
    ];

    public function products()
    {
        return $this->hasMany(Products::class);
    }
    public function imagas(){
        return $this->getAttribute('path_gambar') ? asset('storage/' . $this->getAttribute('path_gambar')) : null;
    }
    
}
