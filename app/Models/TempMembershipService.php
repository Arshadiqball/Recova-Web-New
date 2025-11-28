<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;

class TempMembershipService extends Model
{
    protected $fillable = [
        'temp_membership_id',
        'service_id',
        'name',
        'description',
        'service_unique_id',
        'image',
        'price',
        'slug',
    ];

    public function subscription()
    {
        return $this->belongsTo(SubscriptonService::class, 'service_id');
    }
}