<?php

namespace App\Http\Controllers\Api\v2;

use App\Http\Controllers\Controller;
use App\Models\RecoveryType;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\RequestReceived;


class RecoveryController extends Controller
{
    public function recovery_type(Request $request)
    {
        $data = RecoveryType::where(['recovery_types.deleted' => 0])
        ->orderBy('sort_order', 'asc')
        ->where('active', 1)
        ->get();
        
        return response()->json([
            'status' => (string) 1,
            'message' => 'Data fetched successfully',
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    
}