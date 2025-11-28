<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\MembershipPaymentReport;
use App\Models\TempMembership;
use App\Models\TempMembershipService;
use App\Models\TempUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\UserMembership;
use App\Models\UserMembershipService;

class MembershipController extends Controller
{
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

    public function getPackagesList(Request $request)
    {
        $status = "1";
        $message = "Packages fetched successfully";
        $o_data = [];
        $errors = [];
        
        $myPackages = UserMembership::with(['membership','services'])->where(['user_id' => $this->validateAccesToken($request->access_token), 'status' => 1])->get();

        $limit = isset($request->limit) ? $request->limit : 10;
        $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;
        // Get all active packages
        $packages = Membership::with('services.category')
            ->where(['deleted' => 0, 'active' => 1])
            ->limit($limit)
            ->offset($offset)
            ->orderBy('id', 'asc')
            ->get();

        // Remove packages that are already in myPackages
        $myPackageIds = $myPackages->pluck('plan_id')->toArray();
        $packages = $packages->reject(function ($package) use ($myPackageIds) {
            return in_array($package->id, $myPackageIds);
        })->values();

        $o_data['packages'] = convert_all_elements_to_string($packages);
        $o_data['my_packages'] = convert_all_elements_to_string($myPackages);
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200);  
    }

    public function checkout(Request $request)
    {
        $status = (string) 1;
        $message = "";
        $o_data = [];
        $errors = [];
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'plan_id' => 'required|exists:memberships,id',
            'coupon_code' => 'nullable|exists:promo_codes,code',
        ]);

        if ($validator->fails()) {
            $status = (string) 0;
            $message = $validator->errors()->first();
            $errors = $validator->messages();
        } else {
            $user = $this->validateAccesToken($request->access_token);
            $membership = UserMembership::where(['user_id' => $user, 'status' => 1])->first();
            if($membership){
                return response()->json([
                    'status' => "0", 
                    'message' => "You already have an active subscription. You can only subscribe to one package at a time.", 
                    'errors' => (object) $errors, 
                    'oData' => (object)$o_data
                ]); 
            }
            $o_data = $this->process_cart($request);
        }

        $o_data = convert_all_elements_to_string($o_data);

        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => (object)$o_data]);    
    }

    public function process_cart($request=null)
    {
        $tax_amount = 0;

        $cart_total = 0;
        $duration_preiod = '';
        $taxable_amount  = 0;
        $discount_amount = 0;
        
        $plan = Membership::with('services.category')->where('id', $request->plan_id)->first();
        $cart_total = $plan->price;
        $duration_preiod = $plan->duration;

        $grand_total = $tax_amount + $cart_total - $discount_amount;
        $cart_count = 1;
        $cart_items = [$plan];

        return [
            'cart_total'            => number_format($cart_total, 2, '.', ''), 
            'tax_amount'            => number_format($tax_amount, 2, '.', ''), 
            'grand_total'           => number_format($grand_total, 2, '.', ''), 
            'cart_count'            => (string)$cart_count,
            'cart_items'            => ($cart_items),
            'duration_period'       => (string)$duration_preiod,
            'taxable_amount'           => number_format($taxable_amount, 2, '.', ''),
            'discount_amount'        => number_format($discount_amount, 2, '.', ''),
            'currency'               => 'AED',
        ];
    }

    public function paymentInit(Request $request)
    {
        $status = (string) 0;
        $o_data = [];
        $errors = [];
        $message = "Unable to initialize the payment";

        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'plan_id' => 'required|exists:memberships,id',
            'payment_type' => 'required|integer',
            'duration' => 'nullable|exists:plan_durations,id',
            'coupon_code' => 'nullable|exists:promo_codes,code',
        ]);

        if ($validator->fails()) {
            http_response_code(200);
                echo json_encode([
                    'status' => (string) 0,
                    'message' => $message = $validator->errors()->first(),
                    'oData' => (object) [],
                    'errors' => (object) $validator->messages(),
                ]);
                exit;
        }

        $userId = $this->validateAccesToken($request->access_token);
        $user = User::find($userId);

        $membership = UserMembership::where(['user_id' => $userId, 'status' => 1])->first();
            if($membership){
                return response()->json([
                    'status' => "0", 
                    'message' => "You already have an active subscription. You can only subscribe to one package at a time.", 
                    'errors' => (object) $errors, 
                    'oData' => (object)$o_data
                ]); 
            }

        $cart = $this->process_cart($request);
        
        if($cart['grand_total'] > 0){
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
            $checkout_session = \Stripe\PaymentIntent::create([
                'amount' => $cart['grand_total'] * 100,
                'currency' => 'AED',
                'description' => 'Wallet Recharge (via App)',
                'shipping' => [
                    'name' => $user->first_name??'' . ' ' . $user->last_name??'',
                    'address' => [
                        'line1' => '',
                        'state' => '',
                        'city' => '',
                        'country' => '',
                    ],
                ],
            ]);

            $ref = $checkout_session->client_secret;
            $invoice_id = $userId . uniqid() . time();
            $paymentreport = [
                'transaction_id' => $invoice_id,
                'payment_status' => 'Pending',
                'user_id' => $userId,
                'ref_id' => $ref,
                'amount' => $cart['grand_total'],
                'method_type' => $request->payment_type,
            ];

            MembershipPaymentReport::insert($paymentreport);
            
            $o_data['payment_ref'] = $ref;
            $o_data['invoice_id'] = $invoice_id;
        } else {
            $o_data['payment_ref'] = '';
            $o_data['invoice_id'] = '';
        }

        $tempOrder = TempMembership::create([
            'user_id' => $userId,
            'package_id' => $request->plan_id,
            'payment_method' => $request->payment_type,
            'total_price' => $cart['cart_total'],
            'currency' => 'AED',
            'discount' => $cart['discount_amount'],
            'promo_code' => $request->coupon_code,
            'grand_total' => $cart['grand_total'],
            'transaction_id' => $o_data['invoice_id'],
            'duration' => $cart['duration_period'],
        ]);
        

        $membership = Membership::with('services.category')->where('id',$request->plan_id)->first();
        foreach ($membership->services as $service) {
            $tempService = new TempMembershipService();
            $tempService->temp_membership_id = $tempOrder->id;
            $tempService->service_id = $service->id;
            $tempService->name = $service->category->name;
            $tempService->description = substr($service->category->description, 0, 255);
            $tempService->service_unique_id = $service->category->service_unique_id;
            $tempService->image = $service->category->image;
            $tempService->price = $service->category->service_charge;
            $tempService->slug = $service->category->slug;
            $tempService->save();
        }
        

        $o_data['order_id'] = $tempOrder->id;

        $status = (string) 1;
        $message = "";

        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => (object)$o_data]);
    }

    public function paymentSuccess(Request $request)
    {
        $status = (string) 0;
        $message = "Unable to place the order";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'order_id' => 'required|exists:temp_memberships,id',
        ]);

        if ($validator->fails()) {
            http_response_code(200);
            echo json_encode([
                'status' => (string) 0,
                'message' => "Validation error occured",
                'oData' => (object) [],
                'errors' => (object) $validator->messages(),
            ]);
            exit;
        }

        $user = $this->validateAccesToken($request->access_token);

        $tempOrder = TempMembership::where('id', $request->order_id)->first();
        $paymentReport = MembershipPaymentReport::where('transaction_id', $tempOrder->transaction_id)->first();

        if($paymentReport){
            $paymentReport->update(['payment_status' => 'Success']);
        }

        $membershipPlan = UserMembership::create([
            'name' => $tempOrder->package->name,
            'duration' => $tempOrder->duration,
            'description' => $tempOrder->package->description,
            'plan_id' => $tempOrder->package_id,
            'user_id' => $tempOrder->user_id,
            'payment_method' => $tempOrder->payment_method,
            'total_price' => $tempOrder->total_price,
            'currency' => $tempOrder->currency,
            'discount' => $tempOrder->discount,
            'promo_code' => $tempOrder->promo_code,
            'price' => $tempOrder->grand_total,
            'payment_id' => $paymentReport->id??null,
            'expiry_date' => date('Y-m-d H:i:s', strtotime('+' . $tempOrder->duration . ' days')),
            'status' => 1,
        ]);

        UserMembership::where('user_id', $tempOrder->user_id)->whereNotIn('id',[$membershipPlan->id])->update(['status' => 0]);

        foreach ($tempOrder->services??[] as $key => $service) {
            $newService = new UserMembershipService();
            $newService->user_id = $tempOrder->user_id;
            $newService->user_membership_id = $membershipPlan->id;
            $newService->service_id = $service->subscription->service_id;
            $newService->name = $service->name;
            $newService->description = $service->description;
            $newService->price = $service->price;
            $newService->quantity = $service->subscription->quantity;
            $newService->service_unique_id = $service->service_unique_id;
            $newService->image = $service->subscription->category->getAttributes()['image'] ?? null;
            $newService->save();
        }

        TempMembershipService::where('temp_membership_id', $tempOrder->id)->delete();
        $tempOrder->delete();

        $status = (string) 1;
        $message = "Package purchased successfully";
        $o_data['invoice_id'] = $paymentReport->transaction_id??null;
        $o_data['payment_ref'] = $paymentReport->ref_id??null;
        $o_data['order_id'] = $membershipPlan->id;
        $o_data['user_id'] = $tempOrder->user_id;

        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => (object)$o_data]);
    }
} 