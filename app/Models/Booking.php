<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'booking';
    protected $fillable = [
        'user_id', // Add user_id to the fillable property
        'ninja_id',
        'service_id',
        'price',
        'booking_date',
        'time_slot',
        'location',
        'latitude',
        'longitude',
        'model_id',
        'service_category_id',
        'location1',
        'latitude1',
        'longitude1',
        'vehicle_id',
        'id',
        'booking_id',
        'service_price',
        'tax',
        'grand_total',
        'payment_type',
        'image',
        'hours',
        'description',
        'brand',
        'sidebar',
        'already_tinted',
        'tinting_level',
        'recovery_type',
        'tax_per'
        // Add other fields as needed
    ];
    public function service_category_data(){
        return $this->belongsTo(Categories::class,'service_category_id')->select('id','name','image');
    }
    public function user_data(){
        return $this->belongsTo(User::class,'user_id');
    }

    public function service_data(){
        return $this->belongsTo(Services::class,'service_id');
    }
    public function ninja_data(){
        return $this->belongsTo(User::class,'ninja_id')->select('id','name','email','dial_code','phone','user_image');
    }
    public function vehicle_data(){
        return $this->belongsTo(Vehicle::class,'vehicle_id');
    }
    public function brand_data(){
        return $this->belongsTo(TintingBrand::class,'brand');
    }
    public function recovery_data(){
        return $this->hasOne(RecoveryType::class,'id','recovery_type');
    }
    public function vehicle_list(){
        return $this->hasMany(BookingVehicles::class,'booking_id');
    }
    public function service_list(){
        return $this->hasMany(BookingServices::class,'booking_id');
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
    public function getStartingImageAttribute($value)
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
    public function getCompletedImageAttribute($value)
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
    
    // Relationships are kept if you'll need them for admin listing

   
}
