<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingVehicles extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'booking_vehicle';

    public function vehicle_data(){
        return $this->hasOne(Vehicle::class,'id','vehicle_id');
    }
}
