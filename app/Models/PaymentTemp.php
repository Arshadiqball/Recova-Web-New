<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class PaymentTemp extends Model
{
    //
    protected $table = "payment_temp";
    protected $primaryKey = "id";

    protected $guarded = [];

}
