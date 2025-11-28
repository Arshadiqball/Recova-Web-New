<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;
class TempMembership extends Model
{
    protected $fillable = ['user_id', 'payment_method', 'total_price', 'currency', 'discount', 'promo_code', 'grand_total','package_id','duration','duration_id','status','transaction_id'];

    public function package()
    {
        return $this->belongsTo(Membership::class, 'package_id');
    }

    public function services()
    {
        return $this->hasMany(TempMembershipService::class, 'temp_membership_id');
    }

}