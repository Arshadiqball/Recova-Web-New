<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class UserMembershipService extends Model
{
    
    protected $fillable = [
        'user_id',
        'user_membership_id',
        'service_id',
        'name',
        'description',
        'price',
        'quantity',
        'service_unique_id',
        'image',
    ];

    public function category()
    {
        return $this->belongsTo(Categories::class, 'service_id', 'id');
    }
}