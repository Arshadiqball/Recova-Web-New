<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceList extends Model
{
    use HasFactory;
    protected $table = "price_list";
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
}
