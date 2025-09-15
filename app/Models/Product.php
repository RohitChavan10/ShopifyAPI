<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
       'name',
        'price',
        'image_url',
        'description',
        'user_id',
        'sku',
        'shopify_product_id',
        'inventory_quantity',
        'vendor',
         'category',
        'subcategory',
    ];
}
