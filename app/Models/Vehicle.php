<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = ['name','chassis_number','plate_number','manufacturer_id','model_id','year','image','user_id','country_id','state_id','city_id','type_id','plate_code','color_id'];


    public function color()
{
    return $this->belongsTo(SkinColors::class, 'color_id', 'id');
}
    public function manufacturer(){
        return $this->belongsTo(Manufacturer::class);
    }
    public function model(){
        return $this->belongsTo(VehicleModel::class);
    }
    
    public function country_data(){
        return $this->belongsTo(CountryModel::class,'country_id')->select('id','name');
    }
    public function state_data(){
        return $this->belongsTo(States::class,'state_id')->select('id','name');
    }
    public function city_data(){
        return $this->belongsTo(Cities::class,'city_id')->select('id','name')->withDefault(null);
    }
    public function getImageAttribute($value)
    {
        if($value)
        {
            return get_uploaded_image_url($value,'vehicle_image_upload_dir');
            return asset($value);
        }
        else
        {
            return "";
        }
    }
}
