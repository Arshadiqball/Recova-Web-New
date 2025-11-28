<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TempOrderModel;
use App\Models\OrderModel;
use App\Models\SettingsModel;
use App\Models\OrderProductsModel;
use App\Models\Cart;
use App\Models\UserMembership;
use Hash;
use Validator;

class PaymentController extends Controller
{
    
    public function pay_order_amount(Request $request){
         
         $order = OrderModel::find($request->id);
         
         \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

$checkout_session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'mode' => 'payment',
    'line_items' => [[
        'price_data' => [
            'currency' => 'aed',
            'product_data' => [
                'name' => 'Product Purchase',
            ],
            'unit_amount' => round($order->grand_total * 100), // in cents
        ],
        'quantity' => 1,
    ]],
    'customer_email' => $user->email ?? null, // optional
    'success_url' => route('payment_success_order') . '?s_id={CHECKOUT_SESSION_ID}',
    'cancel_url' => route('payment_cancel'),
]);

// Save session ID in DB if needed for verification
$order->stripe_session_id = $checkout_session->id;
$order->save();

// Redirect user to Stripe’s checkout page
return redirect($checkout_session->url);

         
         
            
     }
     public function payment_success_order(REQUEST $request){
         
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        // Retrieve PaymentIntent using its ID (store this ID when creating the payment)
        // Retrieve the Checkout Session
        $session = \Stripe\Checkout\Session::retrieve($request->s_id);
        
        // Now get the PaymentIntent ID from the session
        $paymentIntentId = $session->payment_intent;
        
        // Retrieve the PaymentIntent details
        $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentIntentId);
        
        // Check if authorized (auth-only, not captured)
        $isAuthorized = (
            $paymentIntent->status === 'requires_capture' &&
            $paymentIntent->amount_capturable > 0
        );
        
        if ($session) {
            $new_order=OrderModel::where('stripe_session_id',$request->s_id)->first();
            $new_order->status=1;
            $new_order->payment_mode=1;
            $new_order->save();
             \Artisan::call('app:booking', ['request_id' => $new_order->order_id]);
                 \Artisan::call('assign:next_driver', ['id' => $new_order->order_id]);
          //  dd($new_order);
             return redirect(route('pay_success'));
        } else {
            // Payment not authorized or already captured/canceled
            // Handle error or show message
        }
        return redirect(route('pay_fail'));
    }
    public function payment_success(REQUEST $request){
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        // Retrieve PaymentIntent using its ID (store this ID when creating the payment)
        // Retrieve the Checkout Session
        $session = \Stripe\Checkout\Session::retrieve($request->sess_id);
        
        // Now get the PaymentIntent ID from the session
        $paymentIntentId = $session->payment_intent;
        
        // Retrieve the PaymentIntent details
        $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentIntentId);
        
        // Check if authorized (auth-only, not captured)
        $isAuthorized = (
            $paymentIntent->status === 'requires_capture' &&
            $paymentIntent->amount_capturable > 0
        );
        
        if ($isAuthorized) {
                
                $order=TempOrderModel::where('invoice_id',$request->sess_id)->first();
                $order->payment_mode=1;
                $order->save();
                
               
                
                $user=User::find($order->user_id);
                $user_id = $user->id;
                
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
                $cart=Cart::where('user_id',$user_id)->with('user_adress','service','car','car.manufacturer','car.color','car.model','car.country_data','car.state_data','car.city_data')->get();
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
                return redirect(route('pay_success'));
        } else {
            // Payment not authorized or already captured/canceled
            // Handle error or show message
        }
        return redirect(route('pay_fail'));
    }
    public function pay_success(){
        return view('pay_success');
    }
    
    public function pay_fail(){
        return view('payment_failed');
    }
    
    public function payment_cancel(){
        return view('payment_failed');
    }
}