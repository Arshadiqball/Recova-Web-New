<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Brands extends Model
{
    //
    protected $table = "brand";
    protected $primaryKey = "id";

    protected $guarded = [];


    public static function sort_item($item=[]){
        if( !empty($item) ){
            DB::beginTransaction();
            try {
                    $i=0;
                    foreach( $item as $key ){
                        Categories::where('id', $key)
                            ->update(['sort_order' => $i]);
                        $i++;
                    }
                    DB::commit();
                return 1;
            } catch (\Exception $e) {
                DB::rollback();
                return 0;
            }
        }else{
            return 0;
        }
    }

    public function getImageAttribute($value)
    {
        if($value)
        {
         return get_uploaded_image_url($value,'brand');
           // return asset($value);
        }
        else
        {
            return '';
        }
    }
}
