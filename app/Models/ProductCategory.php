<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class ProductCategory extends Model
{
    //
    protected $table = "product_categories";
    protected $primaryKey = "id";

    protected $guarded = [];  

    
    public function getImageAttribute($value)
    {
        if($value)
        {
         return get_uploaded_image_url($value,'product_category');
           // return asset($value);
        }
        else
        {
            return '';
        }
    }

   


}
