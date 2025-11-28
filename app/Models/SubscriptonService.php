<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptonService extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(Categories::class, 'service_id', 'id');
    }
}
