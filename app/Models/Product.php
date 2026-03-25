<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'quantity',
        'image',
        'author',
        'book_img', 
        'publisher',
        'publication_date',
        'pages',
        'language',
        'is_bestseller',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'price' => 'float',
        'discount_price' => 'float',
        'is_bestseller' => 'boolean',
        'is_featured' => 'boolean',
        'publication_date' => 'datetime',
    ];

    // Relationship with Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relationship with Order Items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relationship with Cart Items
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }


    // Relationship with Favorite Products
    public function favoriteProducts()
    {
        return $this->hasMany(\App\Models\FavoriteProduct::class);
    }

    // Relationship with Reviews
    public function reviews()
    {
        return $this->hasMany(\App\Models\Review::class);
    }

    // Get discount percentage
    public function getDiscountPercentage()
    {
        if ($this->discount_price && $this->price) {
            return round((($this->price - $this->discount_price) / $this->price) * 100);
        }
        return 0;
    }

    // Get final price
    public function getFinalPrice()
    {
        return $this->discount_price ?? $this->price;
    }
}
