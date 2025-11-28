<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function getImageAttribute($value)
    {
        if($value)
        {
            return get_uploaded_image_url($value,'user_image_upload_dir');
            return asset($value);
        }
        else
        {
            return asset('storage/place_holder.jpg');
        }
    }
    public function getBackgroundImageAttribute($value)
    {
        if($value)
        {
            return get_uploaded_image_url($value,'user_image_upload_dir');
            return asset($value);
        }
        else
        {
            return asset('storage/place_holder.jpg');
        }
    }
    public function doggyplay_time_dates()
    {
        return $this->hasMany(DoggyPlayTimeDates::class, 'service_id','id');
    }

    public function services()
    {
        return $this->hasMany(SubscriptonService::class, 'subscripton_id', 'id');
    }
}
