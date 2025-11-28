<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PolgonModel extends Model
{
    //
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'polygons';
    
    protected $appends = ['formatted_created_at','formatted_polygon_coordinates'];
    

    public function getFormattedCreatedAtAttribute()
    {
        return web_date_in_timezone($this->created_at,'d M, Y, h:i A');
    }
    public function getFormattedPolygonCoordinatesAttribute(){
        return json_decode($this->polygon_coordinates);
    }
}
