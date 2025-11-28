<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\TintingBrand;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\SettingsModel;
use App\Models\RequestReceived;


class TintingController extends Controller
{
    public function brand(Request $request)
    {
        $data = TintingBrand::where(['tinting_brands.deleted' => 0])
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

    public function tinting_price(Request $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];
        $errors = [];
        //$user_id = $this->validateAccesToken($request->access_token);
        $validator = Validator::make($request->all(), [
            'brand'  => 'required',
            // 'back'  => 'required',
            // 'front_glass'  => 'required',
            // 'already_tinted'  => 'required',
            
        ]);

        $data = TintingBrand::where(['tinting_brands.deleted' => 0])
        ->where('id', $request->brand)
        ->where('active', 1)
        ->first();
        $total =  0;
        $tax_amount = 0;
        if(empty($data))
        {
            $status = (string) 0;
            $message = "Invalid brand id";
        }
        else
        {
              
             if($request->back == 1)
             {
                $total = $total + $data->price;
             }
             if($request->front_glass == 1)
             {
                $total = $total + $data->front_glass;
             }
             if($request->already_tinted == 1)
             {
                $total = $total + $data->removal_charge;
             }
             if($total == 0)
             {
                $total = $total + $data->price;
             }
        }

        $vehicle_ids = explode(",",$request->vehicle_id);
        $count = count($vehicle_ids);
        $total = $total * $count;

       

        $odata['sub_total'] = number_format($total, 2, '.', '');; 
        $tax_per = SettingsModel::find(1)->tax_percentage??0; 
        $odata['tax_per'] = $tax_per;
        if($total > 0)
        {
            if($tax_per)
            {
                $tax_amount = ($total * $tax_per)/100;
            }
            
        }
        $odata['tax_amount'] = number_format($tax_amount, 2, '.', '');
        $grand_total = $total + $tax_amount; 

        $odata['grand_total'] = number_format($grand_total, 2, '.', '');
        
        return response()->json([
            'status' => (string) 1,
            'message' => $message,
            'errors' => $errors,
            'oData' => convert_all_elements_to_string($odata),
        ], 200);
    }
    private function validateAccesToken($access_token)
    {

        $user = User::where(['user_access_token' => $access_token])->get();

        if ($user->count() == 0) {
            http_response_code(401);
            echo json_encode([
                'status' => (string) 0,
                'message' => login_message(),
                'oData' => (object) array(),
                'errors' => (object) [],
            ]);
            exit;
        } else {
            $user = $user->first();
            if ($user->active == 1) {
                return $user->id;
            } else {
                http_response_code(401);
                echo json_encode([
                    'status' => (string) 0,
                    'message' => login_message(),
                    'oData' => (object) array(),
                    'errors' => (object) [],
                ]);
                exit;
                return response()->json([
                    'status' => (string) 0,
                    'message' => login_message(),
                    'oData' => (object) array(),
                    'errors' => (object) [],
                ], 401);
                exit;
            }
        }
    }

}