<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = \Illuminate\Support\Str::slug($product->name) . '-' . rand(1000, 9999);
            }
        });
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function products()
{
    return $this->hasMany(Product::class);
}

protected $fillable = [
    'category_id',
    'name',
    'slug',
    'description',
    'image',
    'price',
    'is_active',
];

}
