<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class InspectionRequest extends Model
{

    protected $table = 'inspection_request';

    protected $guarded=[];

    public function getInspectionReportAttribute($value)
    {
        if($value)
        {
            return get_uploaded_image_url($value,'inspection_file');
        }
        else
        {
            return "";
        }
    }
    public function getQuotationFileAttribute($value)
    {
        if($value)
        {
            return get_uploaded_image_url($value,'quotation_file');
        }
        else
        {
            return "";
        }
    }
    public function customer(){
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}
