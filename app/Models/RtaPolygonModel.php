<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RtaPolygonModel extends Model
{
    //
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'rat_polygons';
    
    protected $appends = ['formatted_created_at'];
    
    public function prices(){
        return $this->hasMany(RatPolygonPrices::class,'rat_polygon_id','id');
    }

    public function getFormattedCreatedAtAttribute()
    {
        return web_date_in_timezone($this->created_at,'d M, Y, h:i A');
    }
}
