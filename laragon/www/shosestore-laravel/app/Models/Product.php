<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'slug', 
        'category_id', 
        'price', 
        'for', 
        'description', 
        'stock',
        'parent_category',
        'product_image',

    ];

    public function category()
    {
        return $this->belongsTo(Category::class)->withDefault([
            'title' => 'Uncategorized',
        ]);
    }

    public function cart(){
        return $this->hasMany(Cart::class, 'product_id', 'id');
    }
}