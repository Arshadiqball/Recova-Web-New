<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingTemp extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'booking_temp';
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
        'vehicle_list',
        'service_list',
        'tax_per'
        // Add other fields as needed
    ];

    // Relationships are kept if you'll need them for admin listing

   
}
