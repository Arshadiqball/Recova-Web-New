<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class UserMembership extends Model
{
    protected $fillable = [
        'name',
        'duration',
        'description',
        'plan_id',
        'user_id',
        'payment_method',
        'total_price',
        'currency',
        'discount',
        'promo_code',
        'price',
        'payment_id',
        'expiry_date',
        'status',
    ];

    public function services()
    {
        return $this->hasMany(UserMembershipService::class, 'user_membership_id');
    }

    public function membership()
    {
        return $this->belongsTo(Membership::class, 'plan_id');
    }

}