<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Carbon;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Permission;

class VendorModel extends Model
{
    use HasFactory, HasApiTokens,HasRoles;
    protected $table = "users";
    public $timestamps = false;

    // protected $fillable = ['name', 'email', 'dial_code','phone','role','first_name','user_name','last_name','user_image',
    // 'password','country_id','state_id','city_id','area','vendor','store','previllege','created_at','updated_at','designation_id','active','dob'];
    protected $guard_name = 'web';
    protected $guarded = [];

    protected $appends = ['customer_id'];

    public function getCustomerIdAttribute()
    {
        $prefix = Config::get('global.sale_order_prefix');
        $createdAt = $this->created_at ? Carbon::parse($this->created_at)->format('Ymd') : now()->format('Ymd');
        return $prefix . $createdAt . $this->id;
    }
    
    public function country_data(){
        return $this->belongsTo(CountryModel::class,'country_id')->select('id','name');
    }
    
    
     public function getUserImageAttribute($value)
        {
            
           
            return get_uploaded_image_url($value, 'user_image_upload_dir');
           
         }
         
          public function getProofIdAttribute($value)
        {
            
           
            return get_uploaded_image_url($value, 'user_image_upload_dir');
           
         }

   
    public function vendordata() {
       return $this->hasMany(VendorDetailsModel::class,'user_id');
    }
    public function doggyplay_time_dates()
    {
        return $this->hasMany(DoggyPlayTimeDates::class, 'vendor_id','id');
    }
    public function stores() {
        return $this->hasMany('App\Models\Stores', 'vendor_id', 'id'); 
    }
    public function holiday_dates()
    {
        return $this->hasMany(VendorHolidayDates::class, 'vendor_id', 'id');
    }

    function menu(){
        $this->hasOne(Menu::class, 'vendor_id', 'id');
    }
    public function user_location(){
        return $this->hasOne('App\Models\UserLocations', 'user_id', 'id');
    }
    public function getBannerImageAttribute($value){
        return get_uploaded_image_url($value,'user_image_upload_dir');
      }

    function inspections(){
        return $this->hasMany(InspectionRequest::class,'user_id','id');
    }
    public function orders()
{
    return $this->hasMany(OrderModel::class, 'user_id', 'id');
}

public function pendingServices()
{
    return $this->hasMany(OrderModel::class, 'driver_id', 'id')->where('status', 0);
}

public function acceptedServices()
{
    return $this->hasMany(OrderModel::class, 'driver_id', 'id')->where('status', 1);
}

public function completedServices()
{
    return $this->hasMany(OrderModel::class, 'driver_id', 'id')->where('status', 3);
}



}
