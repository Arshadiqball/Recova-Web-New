<?php

namespace App\Http\Controllers\Api\v1\staff;

use App\Http\Controllers\Controller;
use App\Models\Cities;
use App\Models\CountryModel;
use App\Models\Vehicle;
use App\Models\States;
use App\Models\SkinColors;
use App\Models\Area;
use App\Models\VehicleType;
use App\Models\VehicleModel;
use App\Models\Manufacturer;
use App\Models\Categories;
use App\Models\Booking;
use App\Models\BookingTemp;
use App\Models\MuteOrder;
use App\Models\NinjaCategorySelected;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\OrderModel;
use App\Models\UserAdress;
use App\Models\RequestReceived;
use App\Models\BookingRejected;
use App\PaymentGateways\NetworkApi;
use Kreait\Firebase\Contract\Database;
 use Illuminate\Http\Request as MiniRequest;
 use Stripe\Exception\ApiErrorException;

class StaffBookingController extends Controller
{
    public $database;
    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function get_order_detail(REQUEST $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
             'access_token' => 'required',
             'order_id'     => 'required',
        ]);

        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $user_id = 0;
            if($request->access_token){
                $user_id = $this->validateAccesToken($request->access_token);
            }
            $cart_condition = [
                "user_id" => $user_id,
            ];
            // if($user_id){
            //     $cart_condition = [
            //         "device_cart_id" => $request->device_cart_id,
            //         "user_id" => $user_id,
            //     ];
            // }
            

            $orders=OrderModel::where('driver_id', $user_id)->
            where('order_id',$request->order_id)
            ->with('driver','user','order.product',
                'order.product.images',
                'order.product.category',
                'order.product.brand','order.service','order.car','order.car.manufacturer','order.car.color','order.car.model','order.car.country_data','order.car.state_data','order.car.city_data')
            ->get();
            $orders=convert_all_elements_to_string($orders);
            $orders = $orders->map(function ($order) {
                $order->user_address = UserAdress::get_address_details($order->address_id);
                return $order;
            });
           
            if($orders->first()){

                $o_data['order_detail'] = $orders[0];
                
                $status="1"; 
                $message="User Order Data";
                
            
            }
            else{
           
                $status = "0";
                $message = "No order found";
            }

         
            
        }
        return response()->json(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => (object) $o_data], 200);
    }

    public function get_driver_orders(REQUEST $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
             'access_token' => 'required',
        ]);

        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $user_id = 0;
            if($request->access_token){
                $user_id = $this->validateAccesToken($request->access_token);
            }
            $cart_condition = [
                "user_id" => $user_id,
            ];
            // if($user_id){
            //     $cart_condition = [
            //         "device_cart_id" => $request->device_cart_id,
            //         "user_id" => $user_id,
            //     ];
            // }
            

            $orders = OrderModel::where('driver_id', $user_id)
            ->where('payment_mode', 1);
            if($request->status==0){
                $orders=$orders->where('status',$request->status);
            }
            elseif($request->status){
                $orders=$orders->where('status',$request->status);
            }
            $orders=$orders->with([
                'driver',
                'user',
                'order.product',
                'order.product.images',
                'order.product.category',
                'order.product.brand',
                'order.service',
                'order.car',
                'order.car.manufacturer',
                'order.car.color',
                'order.car.model',
                'order.car.country_data',
                'order.car.state_data',
                'order.car.city_data'
            ])
            ->orderBy('order_id', 'desc')
            ->get();
            $orders=convert_all_elements_to_string($orders);
        // Map through each order to append user_address
        $orders = $orders->map(function ($order) {
            $order->user_address = UserAdress::get_address_details($order->address_id);
            return $order;
        });
        
            if($orders->first()){

                $o_data['orders'] =$orders;
                $status="1"; 
                $message="User Order Data";
            }
            else{
           
                $status = "0";
                $message = "No order found";
            }

         
            
        }
        return response()->json(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => (object) $o_data], 200);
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
    

    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'id' => 'required',
            'status' => 'required',
         ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $input = $request->all();
            
                   
            $datamain = OrderModel::where('order_id',$request->id)->first();
            
           

            // if ($request->hasFile('completed_image')) {

            //     $response = image_upload($request, config('global.vehicle_image_upload_dir'), 'completed_image');
            //     if ($response['status']) {
            //         $datamain->completed_image = $response['link'];
            //     }
                
            // }
            
            // for ($i = 0; $i < count($request->completed_image); $i++) {
            //         if ($file = $request->file("completed_image_" . $i)) {
            //             $file_name = "";
            //             $response = image_upload($request, config('global.vehicle_image_upload_dir'), 'completed_image_' . $i);
            //           // $imageuploaded = $this->verifyAndStoreImage($request,"product_simple_image_" . $i,config("global.product_image_upload_dir"));
            //             if ($response['status']) {
            //                 $datamain->completed_image = $response['link'];
            //             }
            //         }
            //     } 
                
           if ($request->hasFile('completed_image')) {
    $uploaded = [];
    foreach ($request->file('completed_image') as $file) {
        $mini = new MiniRequest();
        $mini->files->set('completed_image', $file);

        $res = image_upload($mini, config('global.vehicle_image_upload_dir'), 'completed_image');
        if ($res['status']) {
            $uploaded[] = $res['link'];
        }
    }
    if (!empty($uploaded)) {
        $datamain->completed_image = json_encode($uploaded);
    }
}

if ($request->hasFile('starting_image')) {
    $uploaded = [];
    foreach ($request->file('starting_image') as $file) {
        $mini = new MiniRequest();
        $mini->files->set('starting_image', $file);

        $res = image_upload($mini, config('global.vehicle_image_upload_dir'), 'starting_image');
        if ($res['status']) {
            $uploaded[] = $res['link'];
        }
    }
    if (!empty($uploaded)) {
        $datamain->starting_image = json_encode($uploaded);
    }
}


            // if ($request->hasFile('starting_image')) {
                
            //     $response = image_upload($request, config('global.vehicle_image_upload_dir'), 'starting_image');
            //     if ($response['status']) {
                    
            //         $datamain->starting_image = $response['link'];
            //     }

                
                
            // }
            if($request->status == 2)
            {
            $datamain->start_time = gmdate('Y-m-d H:i:s');   
            }
            
            if($request->status == 3)
            {
            $datamain->completed_time = gmdate('Y-m-d H:i:s');   
            }
            $datamain->status = $request->status;
            $datamain->completion_notes = $request->completion_notes;
            
            $datamain->save();
            
            if($request->status == 3 && $datamain->stripe_session_id != ''){
                try {
                    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
                    $paymentIntent = \Stripe\PaymentIntent::retrieve($datamain->stripe_session_id);
                    $capturedIntent = $paymentIntent->capture();
                
                    // Success: check status
                    if ($capturedIntent->status === 'succeeded') {
                        $datamain->capture_response = json_encode($capturedIntent);
                        $datamain->is_captured = 1;
                        $datamain->save();
                    } else {
                        $datamain->capture_response = json_encode($capturedIntent);
                        $datamain->is_captured = 0;
                        $datamain->save();
                    }
                } catch (ApiErrorException $e) {
                    // Stripe API error
                    $errorMessage = $e->getMessage();
                    $datamain->capture_response = json_encode($errorMessage);
                    $datamain->is_captured = 0;
                    $datamain->save();
                    // Log or return error message
                }
            }

            $user = User::where('id', $datamain->user_id)->first();

            send_notification_to_user(
                $this->database,
                $user,
                [
                    'orderId' => $request->id,
                ],
                'status_change',
                time(),
                'Status Change',
                'Your order status has been changed to ' . order_status($request->status)
            );


            if (config('global.server_mode') == 'local') {
            //    \Artisan::call('app:booking_status_change ' . $datamain->id);
            } else {
             //   exec("php " . base_path() . "/artisan app:booking_status_change " . $datamain->id . " > /dev/null 2>&1 & ");
            }


               
                    $status = "1";
                    $message = "Status changed successfully";

        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => $o_data,
        ], 200);
    }
    public function mute_order(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            //'id' => 'required',
         ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $input = $request->all();

           
            if($request->mute_all == 1) 
            {
                
                 $orders=OrderModel::where('driver_id', $user_id)->update(['is_muted'=>1]);
                
            }
            else
            {
                
                $orders=OrderModel::where('driver_id', $user_id)->
                where('order_id', $request->id)->update(['is_muted'=>$request->is_mute]); 
                
            }
            

            $status = "1";
            $message = "Updated successfully";
            
        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => $o_data,
        ], 200);
    }
    public function reject_order(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'id' => 'required',
         ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $input = $request->all();
            
                   
            $datamain = Booking::where('id',$request->id)->first();
            if($datamain->ninja_id == $user_id)
            {
                $status = "0";
                $message = "Already accepted";
                return response()->json([
                    'status' => (string) $status,
                    'message' => $message,
                    'errors' => $errors,
                    'oData' => $o_data,
                ], 200);
            }
            
            
            $datains = new BookingRejected;
            $datains->user_id = $user_id;
            $datains->booking_id = $datamain->id;
            $datains->save();


               
                    $status = "1";
                    $message = "Rejected successfully";

        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => $o_data,
        ], 200);
    }
}