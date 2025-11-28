<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;
class MembershipPaymentReport extends Model
{
    protected $fillable = [
        'transaction_id',
        'payment_status',
        'user_id',
        'ref_id',
        'amount',
        'method_type',
        'vat',
        'wallet_amount_used',
        'currency',
    ];
}