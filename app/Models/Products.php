<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    /** @use HasFactory<\Database\Factories\ProductsFactory> */
    use HasFactory;
    protected $fillable = ['name','slug', 'description', 'price', 'category_id', 'kodeproducts'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(products_images::class, 'product_id');
    }

    public function getPathGambarAttribute()
    {
        $image = $this->images()->first();
        if ($image) {
            return str_starts_with($image->image_path, 'http') ? $image->image_path : asset('storage/' . $image->image_path);
        }
        return null;
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItems::class);
    }


    public function varians()
    {
        return $this->hasMany(Varian::class, 'product_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItems::class);
    }

    // Add status functionality
    // public function getStatusAttribute()
    // {
    //     if ($this->stock <= 0) {
    //         return 'Out of Stock';
    //     } elseif ($this->stock <= 10) {
    //         return 'Low Stock';
    //     } else {
    //         return 'In Stock';
    //     }
    // }

    // public function getStatusColorAttribute()
    // {
    //     if ($this->stock <= 0) {
    //         return 'danger';
    //     } elseif ($this->stock <= 10) {
    //         return 'warning';
    //     } else {
    //         return 'success';
    //     }
    // }

    // Add date accessor (using created_at)
    public function getDateAttribute()
    {
        return $this->created_at->format('M d, Y');
    }

    // Get total stock including variants
    public function getTotalStockAttribute()
    {
        $variantStock = $this->varians->sum('stock');
        return $this->stock + $variantStock;
    }

    // Get total stock with status
    public function getTotalStockStatusAttribute()
    {
        $totalStock = $this->total_stock;
        if ($totalStock <= 0) {
            return 'Out of Stock';
        } elseif ($totalStock <= 10) {
            return 'Low Stock';
        } else {
            return 'In Stock';
        }
    }

    public function getTotalStockStatusColorAttribute()
    {
        $totalStock = $this->total_stock;
        if ($totalStock <= 0) {
            return 'danger';
        } elseif ($totalStock <= 10) {
            return 'warning';
        } else {
            return 'success';
        }
    }
}
