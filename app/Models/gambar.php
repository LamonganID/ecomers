<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class gambar extends Model
{
    //
    protected $table = 'gambars';
    protected $fillable = [
        'nama_gambar',
        'path_gambar',
        'product_id',
        'user_id',
        'category_id',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function getGambarUrlAttribute()
    {
        return asset('storage/' . $this->path_gambar);
    }
}
