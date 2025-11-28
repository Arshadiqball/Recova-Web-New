<?php

namespace App\Http\Controllers\Api\v2;

use App\Http\Controllers\Controller;
use App\Models\Maidpricing;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\RequestReceived;


class MaidController extends Controller
{
    public function hourly_rate(Request $request)
    {
        $data = Maidpricing::
        orderBy('hour', 'asc')
        ->get();
        
        return response()->json([
            'status' => (string) 1,
            'message' => 'Data fetched successfully',
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    
}