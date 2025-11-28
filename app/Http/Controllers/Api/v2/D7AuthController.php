<?php

namespace App\Http\Controllers\Api\v2;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TempUser;
use Carbon\Carbon;
use App\Models\ServiceCart;
use App\Models\Cart;
use App\Models\VendorDetailsModel;
// use Kreait\Firebase\Database;
use App\Models\ServiceCategorySelected;
use Hash;
use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Database;
use Validator;

class D7AuthController extends Controller
{
    //
    public $lang = '';
    public $database;
    public function __construct(Database $database, Request $request)
    {
        $this->database = $database;
        if (isset($request->lang)) {
            \App::setLocale($request->lang);
        }
        $this->lang = \App::getLocale();
    }
    protected function loginSuccess($tokenResult, $user, $msg = '')
    {
        
        $token = $tokenResult->token;
        

        $user->user_access_token = $token;
        
        $user->save();
        
         

        if ($user->firebase_user_key == null) {
            $fb_user_refrence = $this->database->getReference('Users/')
                ->push([
                    'fcm_token' => $user->user_device_token,
                    'name' => $user->name,
                    'email' => $user->email,
                    'user_id' => $user->id,
                    'active' => 1,
                    'user_image' => $user->user_image,
                ]);
            $user->firebase_user_key = $fb_user_refrence->getKey();
            $user->save();
        } else {
           // $this->database->getReference('Users/' . $user->firebase_user_key . '/')->update(['fcm_token' => $user->fcm_token,'active' => 1,'user_image' => $user->user_image]);

            // $this->database->getReference('Users/' . $user->firebase_user_key . '/')->update(['fcm_token' => $user->user_device_token]);
        }

        if (config('global.server_mode') == 'local') {
           
            \Artisan::call('update:firebase_node ' . $user->id);
        } else {
            //\Artisan::call('update:firebase_node ' . $user->id);
            exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");
        }

        $user->save();
        $users['firebase_user_key'] = $user->firebase_user_key;
        
        $users = convert_all_elements_to_string($users);
        $users['id'] = (string)$users['id']; 
        $users['image'] = asset($users['image']); 
       
        if(request()->test){
            $history = \App\Models\RefHistory::where('sender_id',$user->id)->get();
            $users['history'] = $history->count() ? convert_all_elements_to_string($history) : [];
        }
        
        if (config('global.server_mode') == 'local') {
           
            \Artisan::call('update:firebase_node ' . $user->id);
        } else {
            \Artisan::call('update:firebase_node ' . $user->id);
            exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");
        }
        
        return response()->json([
            'status' => ($phone_verified && $email_exist)?"1":"2",
            'message' => $msg ? $msg : trans('validation.successfully_logged_in'),
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => Carbon::parse($tokenResult->expires_at)->toDateTimeString(),
            'firebase_user_key' => $user->firebase_user_key,
            'user' => $users,
        ]);
    }
    
    public function get_user(REQUEST $request){
        $status = "0";
        $message = "";
        $errors = [];
        $o_data = [];
        $rules = [
            'dial_code' => 'required',
            'mobile' => 'required',
        ];
        $messages = [
            'dial_code.required' => "Dail code is required",
            'mobile.required' => "Mobile number is required",
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $status = 0;
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
            
        }else{
            $dial_code = $request->dial_code;
            $mobile = $request->mobile;
            $user = User::where(["dial_code"=>$request->dial_code,"phone"=>$request->mobile,'role'=>2])->where('deleted', 0)->get()
           ->first();
            if ($user != null) {
                if($user->user_access_token != ''){
                    $o_data['token'] = $user->user_access_token;
                }else{
                    $datains = USer::find($user->id);
                    $tokenResult = $datains->createToken('Personal Access Token')->accessToken;
                    $datains->user_access_token = $tokenResult->token;
                    $datains->save();
                    $o_data['token'] = $datains->user_access_token ;
                }
                $status = "1";
                $message = "user data fetched";
            }else{
                $datains = new User;
                $datains->dial_code = $request->dial_code;
                $datains->phone = $request->mobile;
                $datains->role = 2;
                $datains->phone_verified = 1;
                $datains->active = 1;
                $datains->is_social =0;
                
                $datains->user_device_token = '';
                $datains->user_phone_otp = '';
                $datains->password = "1234";
                $datains->unique_user_id = generateAutoId();
                $datains->save();
                
                $tokenResult = $datains->createToken('Personal Access Token')->accessToken;
                $datains->user_access_token = $tokenResult->token;
                $datains->save();
                $status = "1";
                $message = "user created";
                $o_data['token'] = $datains->user_access_token ;
        
            }
        }
        return response()->json([
                'status' => $status,
                'message' => $message,
                'errors' => (object) $errors,
                'oData' => (object)$o_data
            ], 200);
    }
}
