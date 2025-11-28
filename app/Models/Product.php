<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = "product";
    use HasFactory;
    
    public function images()
{
    return $this->hasMany(ProductImages::class, 'product_id', 'id');
}

public function category()
{
    return $this->belongsTo(ProductCategory::class, 'default_category_id', 'id');
}

public function brand()
{
    return $this->belongsTo(Brands::class, 'product_brand_id', 'id');
}

public function brand_data()
{
    return $this->belongsTo(Brands::class, 'product_brand_id', 'id');
}

// Product.php
public function likes()
{
    return $this->hasMany(ProductLikes::class, 'product_id');
}

public function ratings()
{
    return $this->hasMany(Rating::class, 'product_id')->where('title', 'Overall review');
}
// Product.php
public function orderItems()
{
    return $this->hasMany(OrderProductsModel::class, 'product_id');
}


}
