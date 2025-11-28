<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingServices extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'booking_service';
    public function service_data(){
        return $this->hasOne(Services::class,'id','service_id');
    }
   
}
