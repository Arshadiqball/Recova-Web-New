<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    use HasFactory;
    protected $table = "pricing";
    protected $primaryKey = "id";
    protected $guarded = [];

    public function service_data() {
        return $this->belongsTo(Services::class,'service','id');
    }
    public function make_data() {
        return $this->belongsTo(Manufacturer::class,'make','id');
    }
    public function modal_data() {
        return $this->belongsTo(VehicleModel::class,'model','id');
    }
    public function price_data() {
        return $this->hasMany(PriceList::class,'pricing_id','id')->orderBy('amount','asc');
    }
}
