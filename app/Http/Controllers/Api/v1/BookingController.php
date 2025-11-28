<?php

namespace App\Http\Controllers\Api\v1;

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
use App\Models\UserAdress;
use App\Models\RecoveryType;
use Google\Service\AnalyticsData\OrderBy;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\Cart;
use App\Models\Coupons;
use App\Models\CouponCategory;
use App\Models\RequestReceived;
use App\Models\TimeSlote;
use App\Models\OrderModel;
use App\Models\TempOrderModel;
use App\Models\OrderProductsModel;
use App\Models\TimeSloteMaster;
use App\Models\BookingServices;
use App\Models\BookingVehicles;
use App\Models\Pricing;
use App\Models\PriceList;
use App\Models\SettingsModel;
use App\Models\Product;
use App\Models\Rating;
use App\Models\UserMembership;
use App\Models\UserMembershipService;
use App\PaymentGateways\NetworkApi;
use DateTime;
use Kreait\Firebase\Auth\UserMetaData;
use Kreait\Firebase\Contract\Database;
use Carbon\Carbon;
use DateTimeZone;
use Stripe\Exception\ApiErrorException;

class BookingController extends Controller
{
    public $database;
    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function add_to_cart(REQUEST $request)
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
            if ($request->clear_cart && Cart::where($cart_condition)->delete()) {
                $message = "Cart cleared";
            }
            if($request->service_id){
            $cart=Cart::where('user_id',$user_id)->where('service_id',$request->service_id)->first();
            $user_cart=Cart::where('user_id',$user_id)->with('user_adress','service','car','car.manufacturer','car.color','car.model','car.country_data','car.state_data','car.city_data')->OrderBy('id','asc')->first();
            
            
            $datamain = Categories::find($request->service_id);
                $tax_per = SettingsModel::find(1)->tax_percentage??0;
                $inspection_charge = SettingsModel::find(1)->service_price??0;
                if($request->service_booking_type==1){
                    $total_price = ($datamain->service_charge * 5)/100;
                    $total_price =$datamain->service_charge-$total_price;
                }
                else{
                    $total_price=$datamain->service_charge;
                }
                $tax_amount = 0;
                        if(!empty($tax_per))
                        {
                            $tax_amount = ($total_price * $tax_per)/100;
                        }
                        $grandtotal = $tax_amount + $total_price;

                        $cart=new Cart;
                        $cart->product_id=0;
                        $cart->product_attribute_id=0;
                        $cart->quantity=1;
                        $cart->user_id=$user_id;
                        $cart->store_id=0;
                        $cart->service_id=$request->service_id;
                        $cart->item_type='1'; // 1 for service 2 for product
                        $cart->price=$total_price;
                        $cart->booking_date=$request->booking_date;
                        $cart->time_slot=$request->time_slot;
                        $cart->car_id=$request->car_id;
                        $cart->service_booking_type=$request->service_booking_type;
                        $cart->address_id=($user_cart)?$user_cart->address_id:$request->address_id;
                        
                        $membership = UserMembership::where('user_id', $user_id)->where('status', 1)->first();
                        if($membership && $this->checkMembershipCredit($membership, $request->service_id, $user_id)){
                            $cart->is_membership_credit=1;
                            $cart->membership_id=$membership->id;
                            $cart->price=0;
                        }
                        
                        $cart->save();
                    }
                    else{
                        $cart=Cart::where('user_id',$user_id)->where('product_id',$request->product_id)->first();
                        if($cart){
                            $cart->delete();
                        }
                        $user_cart=Cart::where('user_id',$user_id)->with('user_adress','service','car','car.manufacturer','car.color','car.model','car.country_data','car.state_data','car.city_data')->OrderBy('id','asc')->first();
                        
                        $datamain = Product::find($request->product_id);
                        $total_price=$datamain->regular_price* $request->quantity;
                        $tax_per = SettingsModel::find(1)->tax_percentage??0;
                            
                            $tax_amount = 0;
                                    // if(!empty($tax_per))
                                    // {
                                    //     $tax_amount = ($total_price * $tax_per)/100;
                                    // }
                                    // $total_price = $tax_amount + $total_price;
            
                                    $cart=new Cart;
                                    $cart->product_id=$request->product_id;
                                    $cart->product_attribute_id=0;
                                    $cart->quantity=$request->quantity;
                                    $cart->user_id=$user_id;
                                    $cart->store_id=0;
                                    $cart->item_type='2'; // 1 for service 2 for product
                                    $cart->price=$total_price;
                                    $cart->address_id=($user_cart)?$user_cart->address_id:$request->address_id; 
                                    $cart->save();

                    }
                        
                        $odata = convert_all_elements_to_string($datamain);
                $status = (string) 1;
                $message = "Item Added to cart";
            

         
            
        }
        return response()->json(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => (object) $o_data], 200);
    }

    public function updated_cart_address(REQUEST $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
             'access_token' => 'required',
             'address_id' => 'required'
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
            if ($request->clear_cart && Cart::where($cart_condition)->delete()) {
                $message = "Cart cleared";
            }

            $cart=Cart::where('user_id',$user_id)->first();
            
            
            if($cart){
                $cart = Cart::where('user_id', $user_id)->update([
                    'address_id' => $request->address_id
                ]);
                
                $status="1"; 
                $message="Cart Address Updated";
            }
            else{
                $status = (string) 0;
                $status = "No Cart Item Found";
            }

         
            
        }
        return response()->json(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => (object) $o_data], 200);
    }

    public function remove_cart(REQUEST $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
             'access_token' => 'required',
             'cart_id'  =>'required'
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
            if ($request->clear_cart && Cart::where($cart_condition)->delete()) {
                $message = "Cart cleared";
            }

            $cart=Cart::where('user_id',$user_id)->where('id',$request->cart_id)->first();
            if($cart){
                $cart->delete();
                $status="1"; 
                $message="item removed from cart";
            }
            else{
            
                $status = (string) 1;
                $status = "Item Not Found in cart";
            }

            $cartItems = Cart::where('user_id',$user_id)->get();
            $membership = UserMembership::where('user_id',$user_id)->where('status',1)->first();
            $this->checkMembershipAfterRemoveItem($cartItems,$membership);
            
        }
        return response()->json(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => (object) $o_data], 200);
    }

    public function get_user_cart(REQUEST $request)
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
            if ($request->clear_cart && Cart::where($cart_condition)->delete()) {
                $message = "Cart cleared";
            }

            $cart=Cart::where('user_id',$user_id)->with('product','product.images','product.category','product.brand','user_adress','service','car','car.manufacturer','car.color','car.model','car.country_data','car.state_data','car.city_data')->OrderBy('id','asc')->get();
           
            if($cart->first()){
                $o_data['cart_items'] = convert_all_elements_to_string($cart);
                $status="1"; 
                $message="User Cart Data";
                $tax_per = SettingsModel::find(1)->tax_percentage??0;
                $inspection_charge = SettingsModel::find(1)->service_price??0;
                $total_price= $cart->sum('price');;
                $tax_amount = 0;
                if(!empty($tax_per))
                {
                    $tax_amount = ($total_price * $tax_per)/100;
                }
                $grandtotal = $tax_amount + $total_price;
                $coupon_applied='0';
                $discoun_amount='0';
                if($request->coupon_code){
                    $coupon=Coupons::where('coupon_code',$request->coupon_code)->first();
                   
                    if(!$coupon){
                        $coupon_applied='2';
                    }
                    else{
                        $coupon_categories=CouponCategory::where('coupon_id',$coupon->coupon_id)->pluck('category_id');
                       
                        $scart=Cart::where('user_id',$user_id)->whereIn('service_id',$coupon_categories)->OrderBy('id','asc')->get();
                        if(!$scart->first()){
                            $coupon_applied='2';
                        }else{
                            $cat_total_price=$scart->sum('price');
                            if($coupon->amount_type==1){

                            if(!empty($coupon->coupon_amount))
                            {
                                $discoun_amount = ($cat_total_price * $coupon->coupon_amount)/100;
                                $grandtotal=$grandtotal-$discoun_amount;
                            }

                            }
                            else{
                                $discoun_amount = $coupon->coupon_amount;
                                $grandtotal=$grandtotal-$discoun_amount;
                            }
                            $coupon_applied='1';
                        }
                        
                    }

                }
                
                $o_data['subtotal']=(string)$total_price;
                $o_data['coupon_applied']=$coupon_applied;
                $o_data['discoun_amount']=$discoun_amount;
                $o_data['tax_per']=(string)$tax_per;
                $o_data['tax_amount']=(string)$tax_amount;
                $o_data['grandtotal']=(string)$grandtotal;
                $o_data['user_address']=UserAdress::get_address_details($cart->first()->address_id);
            
            }
            else{
           
                $status = "0";
                $message = "No cart item found";
            }

         
            
        }
        return response()->json(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => (object) $o_data], 200);
    }

    public function get_checkout(REQUEST $request)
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
            if ($request->clear_cart && Cart::where($cart_condition)->delete()) {
                $message = "Cart cleared";
            }

            $cart=Cart::where('user_id',$user_id)->with('product','product.images','product.category','product.brand','user_adress','service','car','car.manufacturer','car.color','car.model','car.country_data','car.state_data','car.city_data')->OrderBy('id','asc')->get();
            if($cart->first()){
                $o_data['cart_items'] = convert_all_elements_to_string($cart);
                $status="1"; 
                $message="User Cart Data";
                $tax_per = SettingsModel::find(1)->tax_percentage??0;
                $inspection_charge = SettingsModel::find(1)->service_price??0;
                $total_price= $cart->sum('price');;
                $tax_amount = 0;
                if(!empty($tax_per))
                {
                    $tax_amount = ($total_price * $tax_per)/100;
                }
                $grandtotal = $tax_amount + $total_price;
                $coupon_applied='0';
                $discoun_amount='0';
                if($request->coupon_code){
                    $coupon=Coupons::where('coupon_code',$request->coupon_code)->first();
                   
                    if(!$coupon){
                        $coupon_applied='2';
                    }
                    else{
                        if($coupon->applied_to==1){
                        $coupon_categories=CouponCategory::where('coupon_id',$coupon->coupon_id)->pluck('category_id');
                       
                        $scart=Cart::where('user_id',$user_id)->whereIn('service_id',$coupon_categories)->OrderBy('id','asc')->get();
                        if(!$scart->first()){
                            $coupon_applied='2';
                        }else{
                            $cat_total_price=$scart->sum('price');
                            if($coupon->amount_type==1){

                            if(!empty($coupon->coupon_amount))
                            {
                                $discoun_amount = ($cat_total_price * $coupon->coupon_amount)/100;
                                $grandtotal=$grandtotal-$discoun_amount;
                            }

                            }
                            else{
                                $discoun_amount = $coupon->coupon_amount;
                                $grandtotal=$grandtotal-$discoun_amount;
                            }
                            $coupon_applied='1';
                        }
                    }elseif($coupon->applied_to==2){
                       
                        $scart=Cart::where('user_id',$user_id)->where('item_type',2)->OrderBy('id','asc')->get();
                        if(!$scart->first()){
                            $coupon_applied='2';
                        }else{
                            $cat_total_price=$scart->sum('price');
                            if($coupon->amount_type==1){

                            if(!empty($coupon->coupon_amount))
                            {
                                $discoun_amount = ($cat_total_price * $coupon->coupon_amount)/100;
                                $grandtotal=$grandtotal-$discoun_amount;
                            }

                            }
                            else{
                                $discoun_amount = $coupon->coupon_amount;
                                $grandtotal=$grandtotal-$discoun_amount;
                            }
                            $coupon_applied='1';
                        }
                    }
                        
                    }

                }
                
                $o_data['subtotal']=(string)$total_price;
                $o_data['coupon_applied']=$coupon_applied;
                $o_data['discoun_amount']=$discoun_amount;
                $o_data['tax_per']=(string)$tax_per;
                $o_data['tax_amount']=(string)$tax_amount;
                $o_data['grandtotal']=(string)$grandtotal;
                $o_data['user_address']=UserAdress::get_address_details($cart->first()->address_id);
            
            }
            else{
           
                $status = "0";
                $message = "No cart item found";
            }

         
            
        }
        return response()->json(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => (object) $o_data], 200);
    }
    
    public function d7_place_order(REQUEST $request)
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
            if ($request->clear_cart && Cart::where($cart_condition)->delete()) {
                $message = "Cart cleared";
            }

            $cart=Cart::where('user_id',$user_id)->with('user_adress','service','car','car.manufacturer','car.color','car.model','car.country_data','car.state_data','car.city_data')->get();
            if($cart->first()){
                $user=User::find($user_id);
                $order=new TempOrderModel;
                

                $tax_per = SettingsModel::find(1)->tax_percentage??0;
                $total_price= $cart->sum('price');;
                $tax_amount = 0;
                if(!empty($tax_per))
                {
                    $tax_amount = ($total_price * $tax_per)/100;
                }
                $grandtotal = $tax_amount + $total_price;
                $amount_to_pay=$grandtotal;

                $coupon_applied='0';
                $discoun_amount='0';
                if($request->coupon_code){
                    $coupon=Coupons::where('coupon_code',$request->coupon_code)->first();
                   
                    if(!$coupon){
                        $coupon_applied='2';
                    }
                    else{

                        if($coupon->applied_to==1){
                        $coupon_categories=CouponCategory::where('coupon_id',$coupon->coupon_id)->pluck('category_id');
                       
                        $scart=Cart::where('user_id',$user_id)->whereIn('service_id',$coupon_categories)->OrderBy('id','asc')->get();
                        if(!$scart->first()){
                            $coupon_applied='2';
                        }else{
                            $cat_total_price=$scart->sum('price');
                            if($coupon->amount_type==1){

                            if(!empty($coupon->coupon_amount))
                            {
                                $order->coupon_code=$request->coupon_code;
                                $discoun_amount = ($cat_total_price * $coupon->coupon_amount)/100;
                                $amount_to_pay=$amount_to_pay-$discoun_amount;
                            }

                            }
                            else{
                                $order->coupon_code=$request->coupon_code;
                                $discoun_amount = $coupon->coupon_amount;
                                $amount_to_pay=$amount_to_pay-$discoun_amount;
                            }
                            $coupon_applied='1';
                        }
                    }
                    elseif($coupon->applied_to==2){
                        
                        $scart=Cart::where('user_id',$user_id)->where('item_type',2)->OrderBy('id','asc')->get();
                        if(!$scart->first()){
                            $coupon_applied='2';
                        }else{
                            $cat_total_price=$scart->sum('price');
                            if($coupon->amount_type==1){

                            if(!empty($coupon->coupon_amount))
                            {
                                $order->coupon_code=$request->coupon_code;
                                $discoun_amount = ($cat_total_price * $coupon->coupon_amount)/100;
                                $amount_to_pay=$amount_to_pay-$discoun_amount;
                            }

                            }
                            else{
                                $order->coupon_code=$request->coupon_code;
                                $discoun_amount = $coupon->coupon_amount;
                                $amount_to_pay=$amount_to_pay-$discoun_amount;
                            }
                            $coupon_applied='1';
                        }
                    }
                        
                    }

                }



                if($amount_to_pay > 0){
                    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
                    // Create product
                    $product = \Stripe\Product::create([
                        'name' => "Whatsup purchase",
                    ]);
            
                    // Create price
                    $price = \Stripe\Price::create([
                        'unit_amount' => $amount_to_pay * 100, // convert to cents
                        'currency' => 'aed',
                        'product' => $product->id,
                    ]);
            
                    // Create payment link with metadata
                    $paymentLink = \Stripe\PaymentLink::create([
                        'line_items' => [[
                            'price' => $price->id,
                            'quantity' => 1,
                        ]],
                        'metadata' => [
                            'temp_order_id' => $order->order_id,
                            'user_id' => $order->user_id,
                        ],
                    ]);
                    $o_data['payment_link'] = $paymentLink->url;
                    $payment_ref = time();
                } else {
                    // Generate random but unique strings using timestamp for both
                    $sessionId = 'FREE-' . time() . '-' . bin2hex(random_bytes(5));
                    $payment_ref = 'FREE-' . time() . '-' . bin2hex(random_bytes(5));
                }

                
                $order->invoice_id=$payment_ref;
                $order->user_id=$user_id;
                $order->total=$total_price;
                $order->vat=$tax_amount;
                $order->payment_mode=0;
                $order->address_id=$cart->first()->address_id;
                $order->grand_total=$amount_to_pay;
                $order->payment_type=$request->payment_type;
                $order->discount=$discoun_amount;
                $order->temp_id=0;
                
                $order->save();
                
                if($amount_to_pay > 0){
                    $status = "1";
                } else {
                    $status = "2";
                }
                $message = "Please complete payment";
               
            
            }
            else{
           
                $status = "0";
                $message = "No cart item found";
            }

         
            
        }
        return response()->json(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => (object) $o_data], 200);
    }

    public function place_order(REQUEST $request)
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
            if ($request->clear_cart && Cart::where($cart_condition)->delete()) {
                $message = "Cart cleared";
            }

            $cart=Cart::where('user_id',$user_id)->with('user_adress','service','car','car.manufacturer','car.color','car.model','car.country_data','car.state_data','car.city_data')->get();
            if($cart->first()){
                $user=User::find($user_id);
                $order=new TempOrderModel;
                

                $tax_per = SettingsModel::find(1)->tax_percentage??0;
                $total_price= $cart->sum('price');;
                $tax_amount = 0;
                if(!empty($tax_per))
                {
                    $tax_amount = ($total_price * $tax_per)/100;
                }
                $grandtotal = $tax_amount + $total_price;
                $amount_to_pay=$grandtotal;

                $coupon_applied='0';
                $discoun_amount='0';
                if($request->coupon_code){
                    $coupon=Coupons::where('coupon_code',$request->coupon_code)->first();
                   
                    if(!$coupon){
                        $coupon_applied='2';
                    }
                    else{

                        if($coupon->applied_to==1){
                        $coupon_categories=CouponCategory::where('coupon_id',$coupon->coupon_id)->pluck('category_id');
                       
                        $scart=Cart::where('user_id',$user_id)->whereIn('service_id',$coupon_categories)->OrderBy('id','asc')->get();
                        if(!$scart->first()){
                            $coupon_applied='2';
                        }else{
                            $cat_total_price=$scart->sum('price');
                            if($coupon->amount_type==1){

                            if(!empty($coupon->coupon_amount))
                            {
                                $order->coupon_code=$request->coupon_code;
                                $discoun_amount = ($cat_total_price * $coupon->coupon_amount)/100;
                                $amount_to_pay=$amount_to_pay-$discoun_amount;
                            }

                            }
                            else{
                                $order->coupon_code=$request->coupon_code;
                                $discoun_amount = $coupon->coupon_amount;
                                $amount_to_pay=$amount_to_pay-$discoun_amount;
                            }
                            $coupon_applied='1';
                        }
                    }
                    elseif($coupon->applied_to==2){
                        
                        $scart=Cart::where('user_id',$user_id)->where('item_type',2)->OrderBy('id','asc')->get();
                        if(!$scart->first()){
                            $coupon_applied='2';
                        }else{
                            $cat_total_price=$scart->sum('price');
                            if($coupon->amount_type==1){

                            if(!empty($coupon->coupon_amount))
                            {
                                $order->coupon_code=$request->coupon_code;
                                $discoun_amount = ($cat_total_price * $coupon->coupon_amount)/100;
                                $amount_to_pay=$amount_to_pay-$discoun_amount;
                            }

                            }
                            else{
                                $order->coupon_code=$request->coupon_code;
                                $discoun_amount = $coupon->coupon_amount;
                                $amount_to_pay=$amount_to_pay-$discoun_amount;
                            }
                            $coupon_applied='1';
                        }
                    }
                        
                    }

                }



                if($amount_to_pay > 0){
                    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
                    $checkout_session = \Stripe\PaymentIntent::create([
                        'amount' => round($amount_to_pay) * 100,
                        'currency' => 'AED',
                        'description' => "product purchase",
                        'capture_method' => 'manual',
                        
                    ]);
                    $sessionId = $checkout_session->id;
                    $payment_ref = $checkout_session->client_secret;
                    
                    $order->stripe_session_id = $sessionId;
                } else {
                    // Generate random but unique strings using timestamp for both
                    $sessionId = 'FREE-' . time() . '-' . bin2hex(random_bytes(5));
                    $payment_ref = 'FREE-' . time() . '-' . bin2hex(random_bytes(5));
                }

                $o_data['session_id'] = $sessionId;
                $o_data['payment_ref']=$payment_ref;
                $order->invoice_id=$payment_ref;
                $order->user_id=$user_id;
                $order->total=$total_price;
                $order->vat=$tax_amount;
                $order->payment_mode=0;
                $order->address_id=$cart->first()->address_id;
                $order->grand_total=$amount_to_pay;
                $order->payment_type=$request->payment_type;
                $order->discount=$discoun_amount;
                $order->temp_id=0;
                
                
                $order->save();
                
                if($amount_to_pay > 0){
                    $status = "1";
                } else {
                    $status = "2";
                }
                $message = "Please complete payment";
               
            
            }
            else{
           
                $status = "0";
                $message = "No cart item found";
            }

         
            
        }
        return response()->json(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => (object) $o_data], 200);
    }

    public function complete_order(REQUEST $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
             'access_token' => 'required',
             'payment_ref'  => 'required'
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
            if ($request->clear_cart && Cart::where($cart_condition)->delete()) {
                $message = "Cart cleared";
            }

            $cart=Cart::where('user_id',$user_id)->with('user_adress','service','car','car.manufacturer','car.color','car.model','car.country_data','car.state_data','car.city_data')->get();
            if($cart->first()){
                $user=User::find($user_id);
                $order=TempOrderModel::where('invoice_id',$request->payment_ref)->first();
                $order->payment_mode=1;
                $order->save();
                
                $new_order=new OrderModel;
                $new_order->coupon_code=$order->coupon_code;
                $new_order->invoice_id=$order->invoice_id;
                $new_order->user_id= $order->user_id;
                $new_order->total=$order->total;
                $new_order->vat=$order->vat;
                $new_order->payment_mode=$order->payment_mode;
                $new_order->address_id=$order->address_id;
                $new_order->grand_total=$order->grand_total;
                $new_order->payment_type=$order->payment_type;
                $new_order->discount=$order->discount;
                $new_order->stripe_session_id = $order->stripe_session_id;
               
                    
                $new_order->save();
                $order->delete();
                $order=$new_order;
            
                $tax_per = SettingsModel::find(1)->tax_percentage??0;
                
                foreach($cart as $scart){
                    $cart=new OrderProductsModel;
                    $tax_amount = 0;
                    if(!empty($tax_per))
                    {
                        $tax_amount = ($scart->price * $tax_per)/100;
                    }
                        $grandtotal = $tax_amount + $scart->price;
                        $cart->quantity=$scart->quantity;
                        $cart->product_id=$scart->product_id;
                        $cart->order_id=$order->order_id;
                        $cart->user_id=$user_id;
                        $cart->service_id=$scart->service_id;
                        $cart->item_type=$scart->item_type; // 1 for service 2 for product
                        $cart->price=$scart->price;
                        $cart->booking_date=$scart->booking_date;
                        $cart->grand_total=$grandtotal;
                        $cart->time_slot=$scart->time_slot;
                        $cart->car_id=$scart->car_id;
                        $cart->service_booking_type=$scart->service_booking_type;
                        $cart->address_id=$scart->address_id;
                        $cart->is_membership_credit=$scart->is_membership_credit;
                        $cart->membership_id=$scart->membership_id;

                        $cart->save();

                        if($scart->is_membership_credit == 1){
                            $membership = UserMembership::where('user_id',$user_id)->where('status',1)->first();
                            if($membership){
                                $membershipService = UserMembershipService::where([
                                    'service_id' => $scart->service_id,
                                    'user_membership_id' => $scart->membership_id,
                                ])->first();

                                if($membershipService){
                                    $membershipService->quantity = (int)$membershipService->quantity - 1;
                                    $membershipService->save();
                                }

                                $totalQuantity = UserMembershipService::where([
                                    'user_membership_id' => $scart->membership_id,
                                ])->sum('quantity');

                                if($totalQuantity == 0){
                                    $membership->status = 0;
                                    $membership->save();
                                }
                            }
                        }

                        
                }

                $cart=Cart::where('user_id',$user_id)->delete();
                $status = "1";
                $status = "Order Placed";
                if (config('global.server_mode') == 'local') {
                   // \Artisan::call('app:booking', ['request_id' => $order->order_id]);
                } else {
                    //\Artisan::call('app:booking', ['request_id' => $order->order_id]);
                   // exec("php " . base_path() . "/artisan app:booking " . escapeshellarg($order->order_id) . " > /dev/null 2>&1 &");
                }
                exec("php " . base_path() . "/artisan app:booking " . $order->order_id . " > /dev/null 2>&1 & ");
                
                exec("php " . base_path() . "/artisan assign:next_driver " . $order->order_id . " > /dev/null 2>&1 & ");
                
                
            }
            else{
           
                $status = "0";
                $status = "No cart item found";
            }

         
            
        }
        return response()->json(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => (object) $o_data], 200);
    }

    public function get_user_orders(REQUEST $request)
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
            if ($request->clear_cart && Cart::where($cart_condition)->delete()) {
                $message = "Cart cleared";
            }

            $orders = OrderModel::where('user_id', $user_id)
            ->where('payment_mode', 1)
            ->with([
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
            if ($request->clear_cart && Cart::where($cart_condition)->delete()) {
                $message = "Cart cleared";
            }

            $orders=OrderModel::where('user_id',$user_id)->
            where('order_id',$request->order_id)
            ->with('driver',
                'rating',
                'user','order.product',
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

    
    public function carwashbooking(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            // 'user_id' => 'required|integer',
             
             'service_id' => 'nullable',
             //'price' => 'nullable|numeric',
             'booking_date' => 'required|date',
             'time_slot' => 'required|string',
         ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $input = $request->all();
            
                   
                // $check_vehicle = Vehicle::find($request->vehicle_id);
                // if($check_vehicle)
                // {

                if(!empty($request->vehicle_id))
                {
                $vehicle = explode(",",$request->vehicle_id);
                }

                if(!empty($request->service_id))
                {
                $service_id = explode(",",$request->service_id);
                }
                
               
                
                $ins = [
                    'user_id' => $user_id,
                    'ninja_id' => $request->ninja_id,
                    'service_id' => $service_id[0] ?? 0,
                    'service_category_id' => $request->service_category_id ?? 0,
                    'vehicle_id' => $vehicle[0]??0,
                    'brand' => $request->brand ?? 0,
                    'sidebar' => $request->sidebar ?? '',
                    'front_glass' => $request->front_glass ?? '',
                    'already_tinted' => $request->already_tinted ?? '',
                    'tinting_level' => $request->tinting_level ?? 0,
                    'location' => $request->location,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'location1' => $request->location1,
                    'latitude1' => $request->latitude1,
                    'longitude1' => $request->longitude1,
                    'booking_date' => $request->booking_date,
                    'time_slot'    => $request->time_slot,
                    'payment_type'    => $request->payment_type,
                    'hours'          => $request->hours,
                    'price' => $request->price ?? 0,
                    'service_price' => $request->service_price ?? 0,
                    'tax_per' => SettingsModel::find(1)->tax_percentage??0,
                    'tax' => $request->tax ?? 0,
                    'grand_total' => $request->grand_total ?? 0,
                    'description' => $request->description ??'',
                    'recovery_type'=>$request->recovery_type??0,
                    'vehicle_list'=>$request->vehicle_id,
                    'service_list'=>$request->service_id,
                ];




                if ($request->hasFile('image')) {
                    $file = $request->file('image');
                    $dir = config('global.upload_path') . "/" . config('global.vehicle_image_upload_dir');
                    $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                    $file->move($dir, $file_name);

                    $ins['image'] = $file_name;
                    
                }
            
              
                    $ins['created_uid'] = session("user_id");
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    $datains = BookingTemp::create($ins);

                    $booking_id = "CL-".date('Ym').$datains->id;
                    $booking = BookingTemp::find($datains->id);
                    $booking->booking_id = $booking_id;
                    $booking->save();

                    
                    $wallet_amount_used = 0;

                    if ($request->payment_type == 2 || $request->payment_type == 3 || $request->payment_type == 4 || $request->payment_type == 5) {
                        $o_data = $this->payment_init_network_int($payment_token = $datains->id, (string) $invoice_id = $datains->id, $request->grand_total, $wallet_amount_used, $user_id, $request->address_id, $request->tax);
                        $status = 1;
                        $message = "";
                    } else {
                    $o_data['invoice_id'] = (string) $datains->id;
                    $o_data['payment_ref_id'] = "";
                    $o_data['output'] = (object) [];
                    }

                    $o_data['amount'] = $request->grand_total;
                   

                    $status = "1";
                    $message = "Booking save successfully";
                // }
                // if()
                // {
                //     $status = "0";
                //     $message = "Vehicle not found";
                // }
            

        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => $o_data,
        ], 200);
    }
    public function payment_init_stripe($payment_token, $invoice_id, $amount_to_pay, $payment_by_wallet, $user_id, $address_id, $tax_amount = 0)
    {
        $user = User::where(['id' => $user_id])->get()->first();
        $response = array();
        $data['client_reference_id'] = $invoice_id;
        $data['product'] = "Lacon";
        $data['description'] = "Product Purchase";
        $data['quantity'] = 1;
        $data['image'] = asset('/web_assets/images/logo-talents.png');
        $data['success_url'] = url('/') . '/payment_response/?sessio_id={CHECKOUT_SESSION_ID}&token=' . $payment_token;
        $data['cancel_url'] = url('/') . '/payment_cancel?sessio_id={CHECKOUT_SESSION_ID}&token={$payment_token}';
        $data['amount'] = $amount_to_pay * 100;
        $data['email'] = $user->email ?? '';

        //$address = new UserAdress();
        $add_r = [];
        if($address_id){
            //$address = UserAdress::get_address_details($address_id);
            $add_r = [
            'name' => $user->name ?? $user->first_name . ' ' . $user->last_name,
                'address' => [
                    'line1' => $address->address??'',
                    'city' => $address->city_name??'',
                    'state' => $address->state_name??'',
                    'country' => $address->country_name??'',
                ],
            ];
        }

        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $checkout_session = \Stripe\PaymentIntent::create([
            'amount' => ceil($amount_to_pay) * 100,
            'currency' => 'AED',
            'description' => "product purchase",
            'shipping' => $add_r,
        ]);

        $data['session_id'] = $checkout_session->id;
        $ref = $checkout_session->id;
        $paymentreport = [
            'transaction_id' => $invoice_id,
            'payment_status' => 'P',
            'user_id' => $user->id,
            'ref_id' => $payment_token,
            'amount' => $amount_to_pay,
            'created_at' => gmdate('Y-m-d H:i:s'),
            'wallet_amount_used' => $payment_by_wallet,
        ];
        $subTotal = $amount_to_pay;
        $paymentreport['vat'] = $tax_amount;
        \App\Models\PaymentReport::insert($paymentreport);

        $payment_ref = $checkout_session->client_secret;

        return compact('invoice_id', 'payment_ref');
    }
    public function payment_init_network_int($payment_token, $invoice_id, $amount_to_pay, $payment_by_wallet, $user_id, $address_id, $tax_amount = 0)
    {
        $user = User::where(['id' => $user_id])->get()->first();
        $response = array();
        $data['client_reference_id'] = $invoice_id;
        $data['product'] = "CLEANLINE";
        $data['description'] = "Product Purchase";
        $data['quantity'] = 1;
        $data['image'] = asset('/web_assets/images/logo-talents.png');
        $data['success_url'] = url('/') . '/payment_response/?sessio_id={CHECKOUT_SESSION_ID}&token=' . $payment_token;
        $data['cancel_url'] = url('/') . '/payment_cancel?sessio_id={CHECKOUT_SESSION_ID}&token={$payment_token}';
        $data['amount'] = $amount_to_pay * 100;
        $data['email'] = $user->email ?? 'buildmart@gmail.com';
        $data['user_id'] = $user->id ?? '0';
        $data['first_name'] = $user->first_name??'Clean';
        $data['last_name'] = $user->lastname??'Line';
        
        $addressL = [
                    'line1' => 'dubai',
                    'city' => 'dubai',
                    'state' => 'dubai',
                    'country' => 'dubai',
                ];
        if(true > 0 ) {
            ///$address = UserAdress::get_address_details($address_id);
            $addressL = [
                    'line1' => "Dubai",
                    'city' => "dubai",
                    'state' => "dubai",
                    'country' => "UAE",
                ];
            $data['address'] = "57WH+VV - Downtown Dubai - Dubai - United Arab Emirates";
        } 

        
        $data['session_id'] = '';;
        $ref = '';
        $payment_ref = '';
        $output = '';
        $payment_ref_id = '';

        if(true){
            $payment_gateway                = new NetworkApi(null);
            $payment_response = $payment_gateway->process_payment($data,null);

            if($payment_response['success'])
            {
                $data['paymentUrl']  =  $payment_response['paymentUrl'];
                $ref = $payment_response['output']->reference ?? '';
                $payment_ref_id = $ref ;
                $output  =  $payment_response['output'] ?? [];
            }

        }else{
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
            $checkout_session = \Stripe\PaymentIntent::create([
                'amount' => round($amount_to_pay) * 100,
                'currency' => 'AED',
                'description' => "product purchase",
                'shipping' => [
                    'name' => $user->name ?? $user->first_name . ' ' . $user->last_name,
                    'address' => $addressL,
                ],
            ]);

            $data['session_id'] = $checkout_session->id;
            $ref = $checkout_session->id;
            $payment_ref = $checkout_session->client_secret;

        }
        $paymentreport = [
            'transaction_id' => $invoice_id,
            'payment_status' => 'P',
            'user_id' => $user->id,
            'ref_id' => $ref,
            'amount' => $amount_to_pay,
            'created_at' => gmdate('Y-m-d H:i:s'),
            'wallet_amount_used' => $payment_by_wallet,
        ];
        $subTotal = $amount_to_pay;
        $paymentreport['vat'] = $tax_amount;
        \App\Models\PaymentReport::insert($paymentreport);

        if(true){
            return compact('invoice_id','payment_ref_id','output');

        }else{
            return compact('invoice_id', 'payment_ref');
        }
    }
    public function payment_response()
    {
    }
    public function payment_cancel()
    {
    }

    public function payment_success(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'invoice_id' => 'nullable|integer', 
            
         ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $input = $request->all();
          
            $datamain = BookingTemp::find($request->invoice_id);

             
                
                $ins = [
                    'user_id' => $user_id,
                    'ninja_id' => $datamain->ninja_id,
                    'service_id' => $vehicle[0]??0,
                    'service_category_id' => $datamain->service_category_id ?? 0,
                    'vehicle_id' => $datamain->vehicle_id ?? 0,
                    'brand' => $datamain->brand ?? 0,
                    'sidebar' => $datamain->sidebar ?? '',
                    'front_glass' => $datamain->front_glass ?? '',
                    'already_tinted' => $datamain->already_tinted ?? '',
                    'tinting_level' => $datamain->tinting_level ?? 0,
                    'location' => $datamain->location,
                    'latitude' => $datamain->latitude,
                    'longitude' => $datamain->longitude,
                    'location1' => $datamain->location1,
                    'latitude1' => $datamain->latitude1,
                    'longitude1' => $datamain->longitude1,
                    'booking_date' => $datamain->booking_date,
                    'time_slot'    => $datamain->time_slot,
                    'payment_type'    => $datamain->payment_type,
                    'price' => $datamain->price ?? 0,
                    'service_price' => $datamain->service_price ?? 0,
                    'tax_per' => $datamain->tax_per ?? 0,
                    'tax' => $datamain->tax ?? 0,
                    'grand_total' => $datamain->grand_total ?? 0,
                    'image' => $datamain->image??'',
                    'hours'          => $datamain->hours,
                    'description' => $datamain->description ??'',
                    'recovery_type'=>$datamain->recovery_type??0,
                ];
                
                    

            
              
                    $ins['created_uid'] = session("user_id");
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    $datains = Booking::create($ins);

                    $booking_id = "CL-".date('Ym').$datains->id;
                    $booking = Booking::find($datains->id);
                    $booking->booking_id = $booking_id;
                    $booking->save();

                    $vehicle = explode(",",$datamain->vehicle_list);
                    $services = explode(",",$datamain->service_list);
                    
                    if(!empty($datamain->vehicle_list))
                    {
                        foreach ($vehicle as $key => $value) {
                            $datavehicle = new BookingVehicles;
                            $datavehicle->booking_id = $datains->id;
                            $datavehicle->vehicle_id = $value;
                            $datavehicle->save();
                        }
                    }
                    
                    if(!empty($datamain->service_list))
                    {
                    
                    foreach ($services as $key => $value) {

                        $price = $this->pricing($datamain->service_category_id,$value,$datamain->vehicle_list);
                        $datavehicle = new BookingServices;
                        $datavehicle->booking_id = $datains->id;
                        $datavehicle->service_id = $value;
                        $datavehicle->price = $price;
                        $datavehicle->save();
                    }
                    }

                    $user = User::find($user_id);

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
                        \Artisan::call('app:booking ' . $datains->id);
                    } else {
                        exec("php " . base_path() . "/artisan app:booking " . $datains->id . " > /dev/null 2>&1 & ");
                    }

                    

                    $o_data['id'] = (string) $datains->id;
                    $o_data['booking_id'] = $booking_id;
                   

                    $status = "1";
                    $message = "Booking save successfully";
                
            

        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => $o_data,
        ], 200);
    }

    public function pricing($category,$service_id,$vehicle_id)
    {
        $category = $category;
       
      
       
            $datavehicletype = [];
            $service_ids = explode(",",$service_id);
            $vehicle_ids = explode(",",$vehicle_id);
          
       
        

        if(!empty($service_id)) 
        {

        foreach ($vehicle_ids as $key => $value) {
           $model = Vehicle::find($value)->model_id;
           $datavehicletype[] = VehicleModel::find($model)->type_id??0;
        }

        

        $price_calcualte = Pricing::whereIn('service',$service_ids)->get();
        $total_price = 0;
        foreach($price_calcualte as $value)
        {
            $dataprice = PriceList::orderBy('amount','asc')->where('pricing_id',$value->id);
            $dataprice =$dataprice->get();
            if(!empty($vehicle_id))
            {
             foreach($datavehicletype as $datav)
             {
                 $dataprice = PriceList::where('pricing_id',$value->id);
                 $dataprice = $dataprice->where('vehicle_type',$datav);
                 $dataprice =$dataprice->first();
                 $total_price = $total_price + $dataprice->amount;
             }
              
             
            }
            else
            {
                 foreach ($dataprice as $key => $value) {
                $total_price = $total_price + $value->amount;
                }
            }
        }

        
       
        }
        

       return $total_price;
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
    public function my_bookings(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
         ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $input = $request->all();
            
                   
                $datamain = Booking::with('service_category_data','service_list.service_data','service_list','ninja_data',
                'vehicle_list.vehicle_data','vehicle_list.vehicle_data.manufacturer',
                'vehicle_list.vehicle_data.model','vehicle_list.vehicle_data.city_data','brand_data','recovery_data')->where('user_id',$user_id)->orderBy('id','desc');
                if(!empty($request->status) || is_numeric($request->status == 0))
                {
                $datamain = $datamain->where('status',$request->status);
                }
                if(!empty($request->type))
                {
                $date = date('Y-m-d');
                if($request->type == 1)    
                {
                    $datamain = $datamain->where('booking_date',$date);
                }
                if($request->type == 2)    
                {
                    $datamain = $datamain->where('booking_date','>',$date);
                }

                if($request->type == 3)    
                {
                    $datamain = $datamain->where('booking_date','<',$date);
                }
               
                
                }

                if($request->page)
                {
                    $limit = $request->limit??10;
                    $page_no = $request->page; 
                    $start_from = ($page_no - 1) * $limit; 

                    $datamain = $datamain->skip($start_from)->take($limit);
                }
                $datamain = $datamain->get();

                foreach ($datamain as $key => $value) {
                    $datamain[$key]->user_name = $value->user_data->name??'';
                    $datamain[$key]->user_dial_code = $value->user_data->dial_code??'';
                    $datamain[$key]->user_phone = $value->user_data->phone??'';
                    $datamain[$key]->user_image = $value->user_data->user_image??'';
                    $datamain[$key]->payment_type_text = payment_mode($value->payment_type);
                    $datamain[$key]->status_text = status($value->status);
                    unset($value->user_data);
                    
                }
                $o_data = convert_all_elements_to_string($datamain->toArray());
                foreach ($o_data as $key => $value) {
                   
                    if(empty($o_data[$key]['ninja_data']))
                    {
                        $o_data[$key]['ninja_data'] = (object) [];
                    }
                    if(empty($o_data[$key]['brand_data']))
                    {
                        $o_data[$key]['brand_data'] = (object) [];
                    }
                    if(empty($o_data[$key]['recovery_data']))
                    {
                        $o_data[$key]['recovery_data'] = (object) [];
                    }
                }
               
                $status = "1";

        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => $o_data,
        ], 200);
    }

    public function my_booking_details(Request $request)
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
            
                   
                $datamain = Booking::where('id',$request->id)->with('service_category_data','service_list.service_data','ninja_data',
                'vehicle_list.vehicle_data','vehicle_list.vehicle_data.manufacturer',
                'vehicle_list.vehicle_data.model','vehicle_list.vehicle_data.city_data','brand_data','recovery_data')->where('user_id',$user_id)->first();

               
                    $datamain->user_name = $datamain->user_data->name??'';
                    $datamain->user_dial_code = $datamain->user_data->dial_code??'';
                    $datamain->user_phone = $datamain->user_data->phone??'';
                    $datamain->user_image = $datamain->user_data->user_image??'';
                    $datamain->payment_type_text = payment_mode($datamain->payment_type);
                    $datamain->status_text = status($datamain->status);
                    unset($datamain->user_data);
                    $o_data = convert_all_elements_to_string($datamain->toArray());
                    
                    if(empty($o_data['ninja_data']))
                    {
                        $o_data['ninja_data'] = (object) [];
                    }
                    
                    if(empty($o_data['brand_data']))
                    {
                        $o_data['brand_data'] = (object) [];
                    }
                    if(empty($o_data['recovery_data']))
                    {
                        $o_data['recovery_data'] = (object) [];
                    }
              
               
                    $status = "1";

        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => $o_data,
        ], 200);
    }
  public function time_slote(Request $request)
{
    $status = "0";
    $message = "";
    $o_data = [];
    $errors = (object) [];

    $validator = Validator::make($request->all(), [
        'access_token' => 'required',
        'date' => 'required|date',
        'service_id' => 'required',
    ]);

    if ($validator->fails()) {
        $status = "0";
        $message = "Validation error occurred";
        $errors = $validator->messages();
    } else {
        $user_id = $this->validateAccesToken($request->access_token);
        $time_list = [];
        $dayOfWeek = date('l', strtotime($request->date));

        // 🔹 Fetch available slots for this service provider (e.g. barber, clinic, etc.)
        $datamain = TimeSlote::select('time_slote.id', 'time_slote.user_id', 'time_slote')
            ->orderBy('time_slote_master', 'asc')
            ->where('day', $dayOfWeek)
            ->where('user_id', $request->service_id)
            ->leftJoin('time_slote_master', 'time_slote_master.id', '=', 'time_slote.time_slote_master')
            ->get();

        $timezone = 'Asia/Dubai';
        $now = Carbon::now($timezone)->addHour();
        $selectedDate = Carbon::parse($request->date, $timezone);

        // 🔹 Total drivers available
        $totalDrivers = \DB::table('users')
            ->where(['role' => 4, 'deleted' => 0])
            ->count();

        // 🔹 Fetch service_time (minutes) from categories
        $serviceTime = \DB::table('category')
            ->where('id', $request->service_id)
            ->value('service_time');

        // 🔹 Convert service_time → slots to block
        $slotsToBlock = 1;
        if (!empty($serviceTime) && $serviceTime > 0) {
            $slotsToBlock = (int) ceil($serviceTime / 60); // round up
        }

        // 🔹 Get all existing bookings for this service on this date
        $existingBookings = \DB::table('orders')
            ->join('order_products', 'orders.order_id', '=', 'order_products.order_id')
            ->where('order_products.service_id', $request->service_id)
            ->whereDate('order_products.booking_date', $request->date)
            ->whereNotNull('orders.driver_id')
            ->select('order_products.time_slot', 'orders.driver_id')
            ->get();

        // 🔹 Build blocked slot list
        $bookedSlots = [];
        foreach ($existingBookings as $booking) {
            $bookingStart = Carbon::parse($request->date . ' ' . $booking->time_slot, $timezone);

            for ($i = 0; $i < $slotsToBlock; $i++) {
                $blockTime = $bookingStart->copy()->addHours($i)->format('h:i A');
                $bookedSlots[] = $blockTime;
            }
        }

        // 🔹 Loop through all possible slots
        foreach ($datamain as $key => $value) {
            $time_range = $value->time_slote; // e.g. "14:00 - 15:00"
            $time_parts = explode(' - ', $time_range);
            $start_time = $time_parts[0];
            $slotDateTime = Carbon::parse($request->date . ' ' . $start_time, $timezone);

            // Skip past times if selected date is today
            if ($selectedDate->isToday() && $slotDateTime->lessThanOrEqualTo($now)) {
                continue;
            }

            // Skip if slot is already booked fully (based on driver count + blocking)
            $busyDrivers = $existingBookings->where('time_slot', $start_time)->count();
            if (in_array($start_time, $bookedSlots) || $busyDrivers >= $totalDrivers) {
                continue;
            }

            $time_list[] = $start_time;
        }

        $time_list = array_unique($time_list);

        foreach ($time_list as $key => $value) {
            $o_data[] = ['id' => (string) ($key + 1), 'time' => $value];
        }

        $message = "Available time slots";
        $status = "1";
    }

    return response()->json([
        'status' => $status,
        'message' => $message,
        'errors' => $errors,
        'oData' => $o_data,
    ], 200);
}



    


    public function update_location(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
         ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);
            $o_data = User::find($user_id);
            $o_data->location = $request->location;
            $o_data->latitude = $request->latitude;
            $o_data->longitude = $request->longitude;
            $o_data->save();

            $message = "Location updated";
            $status = "1";

        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => [],
        ], 200);
    }

    public function cancel_order(Request $request)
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
            $datamain->status = 10;
            $datamain->save();


            if (config('global.server_mode') == 'local') {
                \Artisan::call('app:booking_status_change ' . $datamain->id);
            } else {
                exec("php " . base_path() . "/artisan app:booking_status_change " . $datamain->id . " > /dev/null 2>&1 & ");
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

    public function reschedule_booking(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'id' => 'required',
            'booking_date' => 'required',
            'time_slot' => 'required',
         ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $input = $request->all();
            
                   
            $datamain = Booking::where('id',$request->id)->first();
            $datamain->booking_date = $request->booking_date;
            $datamain->time_slot = $request->time_slot;
            $datamain->save();


            // if (config('global.server_mode') == 'local') {
            //     \Artisan::call('app:booking_status_change ' . $datamain->id);
            // } else {
            //     exec("php " . base_path() . "/artisan app:booking_status_change " . $datamain->id . " > /dev/null 2>&1 & ");
            // }


               
                    $status = "1";
                    $message = "Rescheduled successfully";

        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => $o_data,
        ], 200);
    }

    public function add_rating(Request $request)
    {
        $status = 0;
        $message = "";
        $o_data = [];
        $errors = [];
        $redirectUrl = '';
    
        $rules = [
            'type' => "required|integer|min:1|max:3",
            'rating' => "required",
            'order_id' => "required|integer|min:1",
        ];
    
        $user_id = validateAccesToken($request->access_token);
        $ins = $where = [];
        $purchasestatus = 0;
    
        // Type-specific validation and query setup
        if ($request->type == 1) { // Product
            $rules['product_id'] = "required|integer";
 
        } 
    
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            $status = 0;
            $message = "Validation error occurred";
            $errors = $validator->messages();
        } else {
            // Check for existing rating
            if ($request->type == 1) {
            $check = Rating::where('type',1)
            ->where('product_id',$request->product_id)
            ->where('order_id',$request->order_id)->first();

            }
            elseif ($request->type == 2) {
                $check = Rating::where('type',2)
                ->where('order_id',$request->order_id)->first();
    
                }
    
            if (empty($check)) {
                if(!empty($request->rating)){
                    $rating_types=[0=>'Overall review',1=>'Friendly',2=>'Timing'];

                    foreach($request->rating as $key=>$rating_val){
                    $rating = new Rating();
                    $rating->type = $request->type;
                    $rating->user_id = $user_id;
                    $rating->title = $rating_types[$key];
                    $rating->rating = $rating_val;
                    $rating->comment = $request->comment;
                    $rating->order_id = $request->order_id;
                    $rating->product_id = $request->product_id;
                    $rating->save();

                    
                }

                if ($request->type == 1) {
                    $product = Product::find($request->product_id);
                   if ($product) {
                    
                       $prod_rating=Rating::where('title','Overall review')->where('product_id',$request->product_id)->get()->count();
                       $avg_rating = round(Rating::where('title','Overall review')->where('product_id', $request->product_id)->avg('rating'), 2);
                       $product->rating = $avg_rating;
                       $product->rating_count = $prod_rating;
                       $product->save();
                       $orders=OrderProductsModel::where('user_id',$user_id)->
                     where('order_id',$request->order_id)
                     ->where('product_id', $request->product_id)
                     ->update(['is_rated'=>1]);
                   }
               }
               else{
                $orders=OrderModel::where('user_id',$user_id)->
               where('order_id',$request->order_id)->update(['is_rated'=>1]);
               }
               
                }
                $status = '1';
                $message = "Rating added";
                
            } else {
                $status = '0';
                $message = "You have already rated this.";
            }
        }
    
        return response()->json([
            'status' => $status,
            'error' => $errors,
            'message' => $message,
            'oData' => $o_data,
        ], 200);
    }

    private function checkMembershipCredit($membership, $service_id, $user_id)
    {
        if ($membership && $membership->status == 1) {
            $creditToCheck = 1;

            $membershipService = UserMembershipService::where('user_membership_id', $membership->id)
                ->where('service_id', $service_id)
                ->first();
            
            $cartCount = Cart::where('user_id', $user_id)
                ->where('service_id', $service_id)
                ->where('item_type', '1')
                ->where('is_membership_credit', 1)
                ->where('membership_id', $membership->id)
                ->count();
            
            $creditToCheck = $creditToCheck + $cartCount;

            if ($membershipService && (int)$membershipService->quantity >= $creditToCheck) {
                return true;
            }
        }
        return false;
    }

    private function checkMembershipAfterRemoveItem($cartItems, $membership)
    {
        if($membership){
            foreach ($cartItems??[] as $item) {
            if ($item->item_type == 1) {
                $serviceId = $item->service_id;

                $membershipService = UserMembershipService::where('user_membership_id', $membership->id)
                    ->where('service_id', $serviceId)
                    ->first();

                if ($membershipService) {
                    $alreadyCount = Cart::where('item_type','1')->where('membership_id',$membership->id)->where('service_id',$serviceId)->count();
                    if((int)$membershipService->quantity > (int)$alreadyCount){
                        $item->membership_id = $membership->id;
                        $item->is_membership_credit = 1;
                        $item->price = 0;
                        $item->save();
                    }
                }
                
            }
        }
        }
    }
    
    public function cancel_booking(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'order_id'=>'required'
         ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);
            $order = OrderModel::find($request->order_id);
            if($order){
                if($order->user_id == $user_id){
                    if($order->status != 3 && $order->status != 4){
                        
                        $order->status = 4;
                        $order->save();
                        $status  = "1";
                        $message = "Order cancelled";
                        if($order->stripe_session_id != ''){
                            try {
                                \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
                                $paymentIntent = \Stripe\PaymentIntent::retrieve($order->stripe_session_id);
                                $cancelledIntent = $paymentIntent->cancel();
                        
                                // You can store or return the cancellation status
                                if ($cancelledIntent->status === 'canceled') {
                                    $order->stripe_cancel_response = json_encode($cancelledIntent);
                                    $order->stripe_is_cancelled = 1;
                                    $order->save();
                                } else {
                                    $order->stripe_cancel_response = json_encode($cancelledIntent);
                                    $order->stripe_is_cancelled = 0;
                                    $order->save();
                                }
                            } catch (ApiErrorException $e) {
                                $order->stripe_cancel_response = json_encode($e->getMessage());
                                $order->stripe_is_cancelled = 0;
                                $order->save();
                            }
                        }
                    }else{
                        $message = "order already processed";
                    }
                }else{
                    $message = "its not your order";
                }
            }else{
                $message = "invalid request";
            }

        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => $o_data,
        ], 200);
    }

}