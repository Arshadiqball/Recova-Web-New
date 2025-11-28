<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImages extends Model
{
    use HasFactory;
    
     public function getImageNameAttribute($value)
{
    if ($value) {
        return get_uploaded_image_url($value, 'product_image_upload_dir');
    } else {
        return '';
    }
}

}
