<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Divisions;
use App\Models\Categories;
use App\Models\Services;
use App\Models\VendorModel;
use App\Models\InspectionRequest;
use App\Models\TimeSloteMaster;
use App\Models\VehicleModel;
use App\Models\Vehicle;
use App\Models\TimeSlote;
use App\Models\TintingBrand;
use App\Models\Pricing;
use App\Models\User;
use App\Models\SettingsModel;
use App\Models\OrderModel;
use App\Models\UserAdress;
use Carbon\Carbon;
use DateTime;
use Kreait\Firebase\Auth\UserMetaData;
use Kreait\Firebase\Contract\Database;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\OrderProductsModel;

use Validator;

class BookingController extends Controller

{
      public $database;
    public function __construct(Database $database)
    {
        $this->database = $database;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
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
            'unit_amount' => round($order->total * 100), // in cents
        ],
        'quantity' => 1,
    ]],
    'customer_email' => $user->email ?? null, // optional
    'success_url' => route('payment_success') . '?session_id={CHECKOUT_SESSION_ID}',
    'cancel_url' => route('payment_cancel'),
]);

// Save session ID in DB if needed for verification
$order->stripe_session_id = $checkout_session->id;
$order->save();

// Redirect user to Stripe’s checkout page
return redirect($checkout_session->url);

         
         dd($order);
            
     }
     
     public function time_slote(Request $request)
{
    $status = "0";
    $message = "";
    $o_data = [];
    $errors = (object) [];

    $validator = Validator::make($request->all(), [
    ]);

    if ($validator->fails()) {
        $status = "0";
        $message = "Validation error occurred";
        $errors = $validator->messages();
    } else {
        $time_list = [];
        $dayOfWeek = date('l', strtotime($request->date));

        // ðŸ”¹ Fetch available slots for this service provider (e.g. barber, clinic, etc.)
        $datamain = TimeSlote::select('time_slote.id', 'time_slote.user_id', 'time_slote')
            ->orderBy('time_slote_master', 'asc')
            ->where('day', $dayOfWeek)
            ->where('user_id', $request->service_id)
            ->leftJoin('time_slote_master', 'time_slote_master.id', '=', 'time_slote.time_slote_master')
            ->get();
            

        $timezone = 'Asia/Dubai';
        $now = Carbon::now($timezone)->addHour();
        $selectedDate = Carbon::parse($request->date, $timezone);

        // ðŸ”¹ Total drivers available
        $totalDrivers = \DB::table('users')
            ->where(['role' => 4, 'deleted' => 0])
            ->count();

        // ðŸ”¹ Fetch service_time (minutes) from categories
        $serviceTime = \DB::table('category')
            ->where('id', $request->service_id)
            ->value('service_time');

        // ðŸ”¹ Convert service_time â†’ slots to block
        $slotsToBlock = 1;
        if (!empty($serviceTime) && $serviceTime > 0) {
            $slotsToBlock = (int) ceil($serviceTime / 60); // round up
        }

        // ðŸ”¹ Get all existing bookings for this service on this date
        $existingBookings = \DB::table('orders')
            ->join('order_products', 'orders.order_id', '=', 'order_products.order_id')
            ->where('order_products.service_id', $request->service_id)
            ->whereDate('order_products.booking_date', $request->date)
            ->whereNotNull('orders.driver_id')
            ->select('order_products.time_slot', 'orders.driver_id')
            ->get();
           
        // ðŸ”¹ Build blocked slot list
        $bookedSlots = [];
        foreach ($existingBookings as $booking) {
            $timeSlot = trim($booking->time_slot);
            // If time slot is numeric (e.g. "11"), make it "11:00"
    if (preg_match('/^\d{1,2}$/', $timeSlot)) {
        $booking->time_slot .= ':00';
    }
            $bookingStart = Carbon::parse($request->date . ' ' . $booking->time_slot, $timezone);

            for ($i = 0; $i < $slotsToBlock; $i++) {
                $blockTime = $bookingStart->copy()->addHours($i)->format('h:i A');
                $bookedSlots[] = $blockTime;
            }
        }

        // ðŸ”¹ Loop through all possible slots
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
        echo json_encode(['slots' => $o_data]);
   
}
     
     
    public function index3(Request $request)
    {

         // dd($request->all());
         $mdels = Booking::where('service_category_id', 1)->orderBy('id', 'desc')->get();

        $customerIds = $mdels->pluck('user_id')->toArray();   
        $customers = User::whereIn('id', $customerIds)->get();

        $customer_id=null;
        $from_date=null;
        $to_date=null;

       
        if ($request->customer) {
            $mdels = Booking::where('service_category_id', 1)->where('user_id',$request->customer)->orderBy('id', 'desc')->get(); 
            $customer_id=$request->customer;
        } 

        if ($request->from_date && $request->to_date) {
            $from_date = Carbon::parse($request->from_date)->startOfDay();  
            $to_date = Carbon::parse($request->to_date)->endOfDay();  

            $mdels = Booking::where('service_category_id', 1)
            ->whereBetween('created_at', [$from_date, $to_date])
            ->orderBy('id', 'desc')
            ->get();

            $from_date=$request->from_date;
            $to_date=$request->to_date;
        }


        if ($request->from_date) {
            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $mdels = Booking::where('service_category_id', 1)
                            ->where('created_at', '>=', $from_date)
                            ->orderBy('id', 'desc')
                            ->get();
            $from_date=$request->from_date;
        }


        if ($request->to_date) {
            $to_date = Carbon::parse($request->to_date)->startOfDay();
            $mdels = Booking::where('service_category_id', 1)
                            ->where('created_at', '<=', $to_date)
                            ->orderBy('id', 'desc')
                            ->get();
            $to_date=$request->to_date;
        }


         

        $page_heading = "Car Wash Bookings";
         
 
        
        return view('admin.booking.list',compact('mdels','page_heading','customers','customer_id','from_date','to_date')); 
    }



     public function index(Request $request)
    {

        // dd($request->all());
 
        $mdels = Booking::query();
        $customer_id = null;
        $from_date = null;
        $to_date = null; 
        $mdels->where('status', 1); 
        if ($request->customer) {
            $mdels->where('user_id', $request->customer);
            $customer_id = $request->customer;
        }

        if ($request->from_date && $request->to_date) { 
            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $to_date = Carbon::parse($request->to_date)->endOfDay();
 
            $mdels->whereBetween('created_at', [$from_date, $to_date]);
 
            $from_date = $request->from_date;
            $to_date = $request->to_date;

        } elseif ($request->from_date) {

            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $mdels->where('created_at', '>=', $from_date);
            $from_date = $request->from_date;

        } elseif ($request->to_date) { 

            $to_date = Carbon::parse($request->to_date)->endOfDay();
            $mdels->where('created_at', '<=', $to_date);
            $to_date = $request->to_date;
        }
 
        $mdels->where('service_category_id', 1)
              ->orderBy('id', 'desc');
 
       
 
        if($request->export){


            $fileName = 'booking_list.csv';  
            $booking = $mdels->get();
     

            $headers = array(
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            );
           
            $columns = array(  'Booking Id','Booking Date', 'Booking Status','Sub Total','Customer Name','Customer Email','Customer Phone','Price Sub Total','Price Service charge','Price Tax','Price Grand Total','Price Payment Type','Scheduled Date','Scheduled Time','Vehicle Name','Vehicle Plate Code','Vehicle Plate Number','Vehicle Type','Vehicle Model Year','Vehicle Country','Vehicle City','Ninja Name','Ninja Email','Ninja Phone');
    
            $callback = function() use($booking, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($booking as $key => $book) {
                    $row['Booking Id']  = $book->booking_id ?? null ; 
                    $row['Booking Date']  = get_date_in_timezone($book->created_at) ?? null;
                    $row['Booking Status']  = "Pending";
                    $row['Sub Total']    = $book->price ?? null ;
                    $row['Customer Name']  = userDetail($book->user_id)->name ?? null; 
                    $row['Customer Email']  = userDetail($book->user_id)->email ?? null; 
                    $row['Customer Phone']  = (userDetail($book->user_id)->dial_code . userDetail($book->user_id)->phone ) ?? null;  
                    $row['Price Sub Total']  = $book->price ?? null; 
                    $row['Price Service charge']  = $book->service_price ?? null; 
                    $row['Price Tax']  = $book->tax ?? null;  
                    $row['Price Grand Total']  = $book->grand_total ?? null; 
                    $row['Price Payment Type']  = payment_mode($book->payment_type) ?? null; 
                     $row['Scheduled Date']  = date('F d, Y', strtotime($book->booking_date)) ?? null; 
                    $row['Scheduled Time']  = date('h:i A', strtotime($book->time_slot)) ?? null; 
                     $row['Vehicle Name']  = vehicleDetail($book->vehicle_id)->name ?? null; 
                    // $row['Vehicle Color']  = $book->vehicle_id ? colorDetail(vehicleDetail($book->vehicle_id)->color_id)->name : null;  
                    $row['Vehicle Plate Code']  = vehicleDetail($book->vehicle_id)->plate_code ?? null; 
                    $row['Vehicle Plate Number']  = vehicleDetail($book->vehicle_id)->plate_number ?? null; 
                    $row['Vehicle Type']  = vehicleDetail($book->vehicle_id)->type_id ?  vehicle_typeDetail(vehicleDetail($book->vehicle_id)->type_id)->model : null;
                    $row['Vehicle Model Year']  = vehicleDetail($book->vehicle_id)->year ?? null;  
                    $row['Vehicle Country']  = $book->vehicle_id ? countryDetail(vehicleDetail($book->vehicle_id)->country_id)->name : null; 
                    $row['Vehicle City']  = $book->vehicle_id ? cityDetail(vehicleDetail($book->vehicle_id)->city_id)->name : null; 
                    $row['Ninja Name']    = userDetail($book->ninja_id)->name ?? null;
                    $row['Ninja Email']    = userDetail($book->ninja_id)->email ?? null;
                    $row['Ninja Phone']    = userDetail($book->ninja_id)->phone ?? null; 

                    fputcsv($file, array($row['Booking Id'],$row['Booking Date'], $row['Booking Status'],$row['Sub Total'],$row['Customer Name'],$row['Customer Email'],$row['Customer Phone'],$row['Price Sub Total'],$row['Price Service charge'],$row['Price Tax'],$row['Price Grand Total'],$row['Price Payment Type'],$row['Scheduled Date'],$row['Scheduled Time'],$row['Vehicle Name'],$row['Vehicle Plate Code'],$row['Vehicle Plate Number'],$row['Vehicle Type'],$row['Vehicle Model Year'],$row['Vehicle Country'],$row['Vehicle City'],$row['Ninja Name'],$row['Ninja Email'],$row['Ninja Phone']));
                } 
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        }


         $mdels = $mdels->get(); 
        
        // dd($mdels);
 

        $customerIds = $mdels->pluck('user_id')->toArray();
        $customers = User::whereIn('id', $customerIds)->get();


        $page_heading = "Car Wash Bookings";
         
  
        return view('admin.booking.list',compact('mdels','page_heading','customers','customer_id','from_date','to_date'));
    }



    public function details(Request $request, $id)
    {
        
        if (!check_permission('bookings', 'Details')) {
            abort(404);
        }
        $page_heading = "Bookings Details";

        $filter['order_id'] = $id;

        $page = (int) $request->page ?? 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;
        // $user_id = Auth::user()->id;
        $list     =  Booking::where('id',$id)->first();
       
        return view('admin.booking.details', compact('page_heading', 'list'));
    }
    
    public function order_delete(Request $request, $id)
    {
        
        
        $page_heading = "Bookings Details";

        $filter['order_id'] = $id;

        $page = (int) $request->page ?? 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;
        // $user_id = Auth::user()->id;
        
          OrderProductsModel::where('order_id',$id)->delete();
          OrderModel::where('order_id',$id)->delete();
       
       
    }
    public function create()
    {
    
        $page_heading = "Booking";
        $mode = "create";
        $id = "";
        $name = "";
        $sort_order = "";
        $parent_id = "";
        $image = "";
        $active = "1";
        $banner_image = "";
        $division_id = "";
        $category = [];
        $divisions = Divisions::where(['deleted' => 0,'active'=>1])->get();
        $categories = Categories::where(['deleted' => 0,'active'=>1, 'parent_id' => 0])->get();
        $services = Services::where(['deleted' => 0,'active'=>1])->get();
        $models = VehicleModel::where(['status'=>1])->get();
        
        $ninjas = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')
            ->where(['role' => '4', 'users.deleted' => '0'])
            //->with('vendordata')
            ->orderBy('users.id', 'desc')->get();
        $customers = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')
            ->where(['role' => '2', 'users.deleted' => '0'])
            //->with('vendordata')
            ->orderBy('users.id', 'desc')->get();
            foreach ($customers as $key => $value) {
                $customers[$key]->qoutation_count = InspectionRequest::where('user_id',$value->id)->where('quotation_status','>',0)->get()->count();
            }
            $timeslote = TimeSloteMaster::where('id','>=',10)->where('id','<=',19)->get();
        return view("admin.booking.create", compact('page_heading','models','services','customers','timeslote','ninjas', 'category', 'mode', 'id', 'name','sort_order', 'parent_id', 'image', 'active', 'categories', 'banner_image','divisions','division_id'));
    }
       public function store(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $redirectUrl = '';

        $validator = Validator::make($request->all(), [
           // 'user_id' => 'required|integer',
            
            'service_id' => 'nullable|integer',
            //'price' => 'nullable|numeric',
            'booking_date' => 'required|date',
            'time_slot' => 'required|string',
        ]);
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $input = $request->all();
            
            $tax_per = SettingsModel::find(1)->tax_percentage??0;
            $cart=new OrderProductsModel;
                    $tax_amount = 0;
                    if(!empty($tax_per))
                    {
                        $tax_amount = ($scart->price * $tax_per)/100;
                    }
            if ($request->location) {
                $location = explode(",", $request->location);
                $lat = $location[0];
                $long = $location[1];
                }else{
                    $lat =null;
                    $long = null;
                    
                }


                if ($request->location1) {
                    $location1 = explode(",", $request->location1);
                    $lat1 = $location1[0];
                    $long1 = $location1[1];
                    }else{
                        $lat1 =null;
                        $long1 = null;
                        
                    }
                   
                
                
                $booking_id = substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 4);
                $ins = [
                    'user_id' => $request->user_id,
                    'ninja_id' => $request->ninja_id,
                    'service_id' => $request->service_id ?? 0,
                    'service_category_id' => $request->service_category_id ?? 0,
                    'vehicle_id' => $request->vehicle_id ?? 0,
                    'brand' => $request->brand ?? 0,
                    'sidebar' => $request->sidebar ?? '',
                    'front_glass' => $request->front_glass ?? '',
                    'already_tinted' => $request->already_tinted ?? '',
                    'tinting_level' => $request->tinting_level ?? 0,
                    'location' => $request->txt_location,
                    'latitude' => $lat,
                    'longitude' => $long,
                    'location1' => $request->txt_location1,
                    'latitude1' => $lat1,
                    'longitude1' => $long1,
                    'booking_date' => $request->booking_date,
                    'time_slot'    => $request->time_slot,
                    'booking_id' => $booking_id,
                    'price' => $request->price ?? 0,
                    'service_price' => $request->service_price ?? 0,
                    'tax' => $request->tax ?? 0,
                    'grand_total' => $request->grand_total ?? 0,
                ];
                
                

            
              
                    $ins['created_uid'] = session("user_id");
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    Booking::create($ins);
                    $status = "1";
                    $message = "Booking added successfully";
                
            

        }

        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    public function manualOrderCreate()
    {
        $page_heading = "Manual Booking Creation";
        $mode = "create";
        $divisions = Divisions::where(['deleted' => 0, 'active' => 1])->get();
        $categories = Categories::where(['deleted' => 0, 'active' => 1, 'parent_id' => 0])->get();
        $services = Services::where(['deleted' => 0, 'active' => 1])->get();
        $models = VehicleModel::where(['status' => 1])->get();

        $ninjas = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')
            ->where(['role' => '4', 'users.deleted' => '0'])
            ->orderBy('users.id', 'desc')->get();
            
             $customers = VendorModel::select(
                '*',
                'users.name      as name',
                'users.active    as active',
                'users.id        as id',
                'users.updated_at as updated_at'
            )
            ->withCount('orders')
            ->where([
                'role'          => 2,
                'users.deleted' => 0,
            ])->orderBy('users.id', 'desc')->get();

        $timeslote = TimeSloteMaster::where('id', '>=', 10)->where('id', '<=', 19)->get();

        return view("admin.booking.manual_create", compact(
            'page_heading', 'models', 'services', 'ninjas','customers', 'categories', 'timeslote', 'divisions', 'mode'
        ));
    }

    public function manualOrderStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|string|max:100',
            'service_id' => 'required|integer',
            'booking_date' => 'required|date',
          //  'ninja_id'     => 'required|integer',
            'time_slot' => 'required|string',
            'vehicle_id' => 'nullable|integer',
            'payment_method' => 'required|integer',
            'txt_location1' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => "0",
                'message' => "Validation error occurred",
                'error' => $validator->messages(),
            ], 200);
        }

        DB::beginTransaction();
        try {
            // 1️⃣ Check if user exists or create new
            $user = User::find($request->user_id);
           
            if (!empty($request->txt_location1)) {
                $address = new UserAdress();
                    $address->user_id = $request->user_id;
                    $address->full_name = $request->full_name ?? "";
                    $address->dial_code = $request->dial_code ?? " ";
                    $address->phone = $request->phone ?? " ";
                    $address->address_line_1 = $request->location1_address;
                    $address->country_id = $request->country_id ?? 0;
                    $address->state_id = $request->emitrate_id ?? 0;
                    $address->city_id = $request->city_id ?? 0;
        
                    $address->apartment = $request->apartment;
                    $address->street = $request->street??0;
                    
                    $address->land_mark = $request->land_mark;
                    $address->building_name = $request->building_name;
                    $address->latitude = $request->location1_lat;
                    $address->longitude = $request->location1_lng;
                    $address->location = $request->location1_address;
                    $address->address_type = $request->address_type ?? 0;
                    $address->is_default = $request->is_default??0;
                    $address->status = 1;
                    $address->save(); // full address text
            }

            

            // 2️⃣ Create Temp Order or Direct Order
            $invoiceId = strtoupper(Str::random(8));
            $service = Services::find($request->service_id);
            $price = $service->price ?? 0;

            $tax_per = SettingsModel::find(1)->tax_percentage ?? 0;
            $tax = ($price * $tax_per) / 100;
            $grand_total = $price + $tax;

            $order = new OrderModel();
            $order->invoice_id = $invoiceId;
            $order->user_id = $user->id;
            $order->driver_id = 0;
            $order->payment_mode = $request->payment_method; 
            $order->total = $price;
            $order->vat = $tax;
            $order->grand_total = $grand_total;
            $order->payment_type = $request->payment_method; // manual cash/card
            $order->discount = 0;
            $order->address_id= $address->id;
            $order->status =($request->payment_type==1)?0: 1; // confirmed
            $order->save();

            // 3️⃣ Create Order Product
            $orderProduct = new OrderProductsModel();
            $orderProduct->order_id = $order->order_id;
            $orderProduct->user_id = $user->id;
            $orderProduct->service_id = $request->service_id;
            $orderProduct->item_type = 1; // service
            $orderProduct->price = $price;
            $orderProduct->quantity = 1;
            $orderProduct->grand_total = $grand_total;
            $orderProduct->booking_date = $request->booking_date;
            $orderProduct->time_slot = $request->time_slot;
            $orderProduct->car_id = $request->vehicle_id;
           // $orderProduct->pickup_location = $request->location;
            //$orderProduct->drop_location = $request->location1 ?? null;
            $orderProduct->address_id = $address->id;
            $orderProduct->save();
           
            if($request->payment_method==1){
                $order->payment_mode = 0;
                $order->status = 0;
                $order->save();
                
                \Artisan::call('app:confirmbooking', ['request_id' => $order->order_id]);
                
          //  exec("php " . base_path() . "/artisan app:confirmbooking " . $order->order_id . " > /dev/null 2>&1 & ");
            }
            else{
                $order->payment_mode = 3;
                $order->status = 1;
                $order->save();
                 \Artisan::call('app:booking', ['request_id' => $order->order_id]);
                 \Artisan::call('assign:next_driver', ['id' => $order->order_id]);
             //   exec("php " . base_path() . "/artisan app:booking " . $order->order_id . " > /dev/null 2>&1 & ");
                
              //  exec("php " . base_path() . "/artisan assign:next_driver " . $order->order_id . " > /dev/null 2>&1 & ");
            }
            
            
             $user = User::find($request->ninja_id);

                // send_notification_to_user(
                //     $this->database,
                //     $user,
                //     [
                //         'orderId' => $order->order_id
                //     ],
                //     'order_assigned',
                //     time(),
                //     'Service Assigned',
                //     'You have assigned a new service.'
                // );

            
            

            DB::commit();

            return response()->json([
                'status' => "1",
                'message' => "Manual booking created successfully",
                'order_id' => $order->order_id,
                'invoice_id' => $invoiceId,
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => "0",
                'message' => "Something went wrong: " . $e->getMessage(),
            ], 500);
        }
    }




    public function get_vehicle_by_user_id(Request $request)
    {
        $vehicles = Vehicle::where(['user_id' => $request->id])->get();
        foreach($vehicles as $item){
            //  $country = DB::table('country')->where('id', $item->country_id)->value('name');
            //     $city = DB::table('cities')->where('id', $item->city_id)->value('name');
            //     $type = DB::table('vehicle_types')->where('id', $item->type_id)->value('model');
            //     $color = DB::table('skin_colors')->where('id', $item->color_id)->value('name');
                $item->name=$item->manufacturer->name.' '.$item->model->model.'('.$item->year.')';
                    
        }
        echo json_encode(['vehicles' => $vehicles]);
    }
    public function createdetailing()
    {
    
        $page_heading = "Booking";
        $mode = "create";
        $id = "";
        $name = "";
        $sort_order = "";
        $parent_id = "";
        $image = "";
        $active = "1";
        $banner_image = "";
        $division_id = "";
        $category = [];
        $divisions = Divisions::where(['deleted' => 0,'active'=>1])->get();
        $categories = Categories::where(['deleted' => 0,'active'=>1, 'parent_id' => 0])->get();
        $services = Services::where(['deleted' => 0,'active'=>1,'category_id'=>2])->get();
        $models = VehicleModel::where(['status'=>1])->get();
        
        $ninjas = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')
            ->where(['role' => '4', 'users.deleted' => '0'])
            //->with('vendordata')
            ->orderBy('users.id', 'desc')->get();
        $customers = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')
            ->where(['role' => '2', 'users.deleted' => '0'])
            //->with('vendordata')
            ->orderBy('users.id', 'desc')->get();
            foreach ($customers as $key => $value) {
                $customers[$key]->qoutation_count = InspectionRequest::where('user_id',$value->id)->where('quotation_status','>',0)->get()->count();
            }
            $timeslote = TimeSloteMaster::where('id','>=',10)->where('id','<=',19)->get();
            
        return view("admin.booking.createdetailing", compact('page_heading','models','services','customers','timeslote','ninjas', 'category', 'mode', 'id', 'name','sort_order', 'parent_id', 'image', 'active', 'categories', 'banner_image','divisions','division_id'));
    }
    public function createrecovery()
    {
    
        $page_heading = "Booking";
        $mode = "create";
        $id = "";
        $name = "";
        $sort_order = "";
        $parent_id = "";
        $image = "";
        $active = "1";
        $banner_image = "";
        $division_id = "";
        $category = [];
        $divisions = Divisions::where(['deleted' => 0,'active'=>1])->get();
        $categories = Categories::where(['deleted' => 0,'active'=>1, 'parent_id' => 0])->get();
        $services = Services::where(['deleted' => 0,'active'=>1,'category_id'=>3])->get();
        $models = VehicleModel::where(['status'=>1])->get();
        
        $ninjas = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')
            ->where(['role' => '4', 'users.deleted' => '0'])
            //->with('vendordata')
            ->orderBy('users.id', 'desc')->get();
        $customers = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')
            ->where(['role' => '2', 'users.deleted' => '0'])
            //->with('vendordata')
            ->orderBy('users.id', 'desc')->get();
            foreach ($customers as $key => $value) {
                $customers[$key]->qoutation_count = InspectionRequest::where('user_id',$value->id)->where('quotation_status','>',0)->get()->count();
            }
            $timeslote = TimeSloteMaster::where('id','>=',10)->where('id','<=',19)->get();
            
        return view("admin.booking.createrecovery", compact('page_heading','models','services','customers','timeslote','ninjas', 'category', 'mode', 'id', 'name','sort_order', 'parent_id', 'image', 'active', 'categories', 'banner_image','divisions','division_id'));
    }
    public function createrepairing()
    {
    
        $page_heading = "Booking";
        $mode = "create";
        $id = "";
        $name = "";
        $sort_order = "";
        $parent_id = "";
        $image = "";
        $active = "1";
        $banner_image = "";
        $division_id = "";
        $category = [];
        $divisions = Divisions::where(['deleted' => 0,'active'=>1])->get();
        $categories = Categories::where(['deleted' => 0,'active'=>1, 'parent_id' => 0])->get();
        $services = Services::where(['deleted' => 0,'active'=>1,'category_id'=>5])->get();
        $models = VehicleModel::where(['status'=>1])->get();
        
        $ninjas = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')
            ->where(['role' => '4', 'users.deleted' => '0'])
            //->with('vendordata')
            ->orderBy('users.id', 'desc')->get();
        $customers = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')
            ->where(['role' => '2', 'users.deleted' => '0'])
            //->with('vendordata')
            ->orderBy('users.id', 'desc')->get();
            foreach ($customers as $key => $value) {
                $customers[$key]->qoutation_count = InspectionRequest::where('user_id',$value->id)->where('quotation_status','>',0)->get()->count();
            }
            $timeslote = TimeSloteMaster::where('id','>=',10)->where('id','<=',19)->get();
            
        return view("admin.booking.createrepairing", compact('page_heading','models','services','customers','timeslote','ninjas', 'category', 'mode', 'id', 'name','sort_order', 'parent_id', 'image', 'active', 'categories', 'banner_image','divisions','division_id'));
    }
    public function createtinting()
    {
    
        $page_heading = "Booking";
        $mode = "create";
        $id = "";
        $name = "";
        $sort_order = "";
        $parent_id = "";
        $image = "";
        $active = "1";
        $banner_image = "";
        $division_id = "";
        $category = [];
        $divisions = Divisions::where(['deleted' => 0,'active'=>1])->get();
        $categories = Categories::where(['deleted' => 0,'active'=>1, 'parent_id' => 0])->get();
        $services = Services::where(['deleted' => 0,'active'=>1,'category_id'=>4])->get();
        $models = VehicleModel::where(['status'=>1])->get();
        $brands = TintingBrand::where(['deleted'=>0])->get();
        
        $ninjas = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')
            ->where(['role' => '4', 'users.deleted' => '0'])
            //->with('vendordata')
            ->orderBy('users.id', 'desc')->get();
        $customers = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')
            ->where(['role' => '2', 'users.deleted' => '0'])
            //->with('vendordata')
            ->orderBy('users.id', 'desc')->get();
            foreach ($customers as $key => $value) {
                $customers[$key]->qoutation_count = InspectionRequest::where('user_id',$value->id)->where('quotation_status','>',0)->get()->count();
            }
            $timeslote = TimeSloteMaster::where('id','>=',10)->where('id','<=',19)->get();
            
        return view("admin.booking.createtinting", compact('page_heading','brands','models','services','customers','timeslote','ninjas', 'category', 'mode', 'id', 'name','sort_order', 'parent_id', 'image', 'active', 'categories', 'banner_image','divisions','division_id'));
    }

    public function maidbookings(Request $request)
    {
        

          $mdels = Booking::query();
        $customer_id = null;
        $from_date = null;
        $to_date = null;
 
        if ($request->customer) {
            $mdels->where('user_id', $request->customer);
            $customer_id = $request->customer;
        }

        if ($request->from_date && $request->to_date) { 
            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $to_date = Carbon::parse($request->to_date)->endOfDay();
 
            $mdels->whereBetween('created_at', [$from_date, $to_date]);
 
            $from_date = $request->from_date;
            $to_date = $request->to_date;

        } elseif ($request->from_date) {

            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $mdels->where('created_at', '>=', $from_date);
            $from_date = $request->from_date;

        } elseif ($request->to_date) { 

            $to_date = Carbon::parse($request->to_date)->endOfDay();
            $mdels->where('created_at', '<=', $to_date);
            $to_date = $request->to_date;
        }
 
        $mdels->where('service_category_id', 5)
              ->orderBy('id', 'desc');
 
       
 
        if($request->export){


            $fileName = 'Maid_Booking_list.csv';  
            $booking = $mdels->get();
     
 
            $headers = array(
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            );

            $columns = array(  'Booking Id','Booking Date', 'Booking Status','Sub Total','Customer Name','Customer Email','Customer Phone','Price Sub Total','Price Service charge','Price Tax','Price Grand Total','Price Payment Type','Scheduled Date','Scheduled Time','Vehicle Name','Vehicle Plate Code','Vehicle Plate Number','Vehicle Type','Vehicle Model Year','Vehicle Country','Vehicle City','Ninja Name','Ninja Email','Ninja Phone','Location');

            $callback = function() use($booking, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
 
                foreach ($booking as $key => $book) {
                    $row['Booking Id']  = $book->booking_id ?? null ; 
                    $row['Booking Date']  = get_date_in_timezone($book->created_at) ?? null;
                    $row['Booking Status']  = "Pending";
                    $row['Sub Total']    = $book->price ?? null ;
                    $row['Customer Name']  = userDetail($book->user_id)->name ?? null; 
                    $row['Customer Email']  = userDetail($book->user_id)->email ?? null; 
                    $row['Customer Phone']  = (userDetail($book->user_id)->dial_code . userDetail($book->user_id)->phone ) ?? null;  
                    $row['Price Sub Total']  = $book->price ?? null; 
                    $row['Price Service charge']  = $book->service_price ?? null; 
                    $row['Price Tax']  = $book->tax ?? null;  
                    $row['Price Grand Total']  = $book->grand_total ?? null; 
                    $row['Price Payment Type']  = payment_mode($book->payment_type) ?? null; 
                     $row['Scheduled Date']  = date('F d, Y', strtotime($book->booking_date)) ?? null; 
                    $row['Scheduled Time']  = date('h:i A', strtotime($book->time_slot)) ?? null; 
                     $row['Vehicle Name']  = vehicleDetail($book->vehicle_id)->name ?? null; 
                    // $row['Vehicle Color']  = $book->vehicle_id ? colorDetail(vehicleDetail($book->vehicle_id)->color_id)->name : null;  
                    $row['Vehicle Plate Code']  = vehicleDetail($book->vehicle_id)->plate_code ?? null; 
                    $row['Vehicle Plate Number']  = vehicleDetail($book->vehicle_id)->plate_number ?? null; 
                    $row['Vehicle Type']  = vehicleDetail($book->vehicle_id)->type_id ?  vehicle_typeDetail(vehicleDetail($book->vehicle_id)->type_id)->model : null;
                    $row['Vehicle Model Year']  = vehicleDetail($book->vehicle_id)->year ?? null;  
                    $row['Vehicle Country']  = $book->vehicle_id ? countryDetail(vehicleDetail($book->vehicle_id)->country_id)->name : null; 
                    $row['Vehicle City']  = $book->vehicle_id ? cityDetail(vehicleDetail($book->vehicle_id)->city_id)->name : null; 
                    $row['Ninja Name']    = userDetail($book->ninja_id)->name ?? null;
                    $row['Ninja Email']    = userDetail($book->ninja_id)->email ?? null;
                    $row['Ninja Phone']    = userDetail($book->ninja_id)->phone ?? null; 
                    $row['Location']  = $book->location ?? null; 
                    


                    fputcsv($file, array($row['Booking Id'],$row['Booking Date'], $row['Booking Status'],$row['Sub Total'],$row['Customer Name'],$row['Customer Email'],$row['Customer Phone'],$row['Price Sub Total'],$row['Price Service charge'],$row['Price Tax'],$row['Price Grand Total'],$row['Price Payment Type'],$row['Scheduled Date'],$row['Scheduled Time'],$row['Vehicle Name'],$row['Vehicle Plate Code'],$row['Vehicle Plate Number'],$row['Vehicle Type'],$row['Vehicle Model Year'],$row['Vehicle Country'],$row['Vehicle City'],$row['Ninja Name'],$row['Ninja Email'],$row['Ninja Phone'],$row['Location']));
                } 

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        }


         $mdels = $mdels->get(); 
        
        // dd($mdels);
 

        $customerIds = $mdels->pluck('user_id')->toArray();
        $customers = User::whereIn('id', $customerIds)->get();


        $page_heading = "Maid Bookings";


 
        return view('admin.booking.maid_booking',compact('mdels','page_heading','customers','customer_id','from_date','to_date'));


    }

 

    public function Detailing1()
    {
        $page_heading = "Detailing Bookings";
        $mdels =  Booking::where('service_category_id', 2)->orderBy('id', 'desc')->get();
        return view('admin.booking.detailsdetailing',compact('mdels','page_heading'));
    }
    public function Recovery1()
    {
        $page_heading = "Recovery Bookings";
        $mdels =  Booking::where('service_category_id', 3)->orderBy('id', 'desc')->get();
        return view('admin.booking.detailsrecovery',compact('mdels','page_heading'));
    }

    public function Tinting1()
    {
        $page_heading = "Tinting Bookings";
        $mdels =  Booking::where('service_category_id', 4)->orderBy('id', 'desc')->get();
        return view('admin.booking.detailstinting',compact('mdels','page_heading'));
    }
    public function Repairing1()
    {
        $page_heading = "Repairing Bookings";
        $mdels =  Booking::where('service_category_id', 5)->orderBy('id', 'desc')->get();
        return view('admin.booking.detailsrepairing',compact('mdels','page_heading'));
    }

     public function Detailing(Request $request)
    {   
 


        $mdels = Booking::query();
        $customer_id = null;
        $from_date = null;
        $to_date = null;
 
        if ($request->customer) {
            $mdels->where('user_id', $request->customer);
            $customer_id = $request->customer;
        }

        if ($request->from_date && $request->to_date) { 
            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $to_date = Carbon::parse($request->to_date)->endOfDay();
 
            $mdels->whereBetween('created_at', [$from_date, $to_date]);
 
            $from_date = $request->from_date;
            $to_date = $request->to_date;

        } elseif ($request->from_date) {

            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $mdels->where('created_at', '>=', $from_date);
            $from_date = $request->from_date;

        } elseif ($request->to_date) { 

            $to_date = Carbon::parse($request->to_date)->endOfDay();
            $mdels->where('created_at', '<=', $to_date);
            $to_date = $request->to_date;
        }
 
        $mdels->where('service_category_id', 2)
              ->orderBy('id', 'desc');
 
       
 
        if($request->export){


            $fileName = 'Detailing_Booking_list.csv';  
            $booking = $mdels->get();
     

            $headers = array(
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            );

            $columns = array(  'Booking Id','Booking Date', 'Booking Status','Sub Total','Customer Name','Customer Email','Customer Phone','Price Sub Total','Price Service charge','Price Tax','Price Grand Total','Price Payment Type','Scheduled Date','Scheduled Time','Vehicle Name','Vehicle Plate Code','Vehicle Plate Number','Vehicle Type','Vehicle Model Year','Vehicle Country','Vehicle City','Ninja Name','Ninja Email','Ninja Phone','Location');

            $callback = function() use($booking, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
 
                foreach ($booking as $key => $book) {
                    $row['Booking Id']  = $book->booking_id ?? null ; 
                    $row['Booking Date']  = get_date_in_timezone($book->created_at) ?? null;
                    $row['Booking Status']  = "Pending";
                    $row['Sub Total']    = $book->price ?? null ;
                    $row['Customer Name']  = userDetail($book->user_id)->name ?? null; 
                    $row['Customer Email']  = userDetail($book->user_id)->email ?? null; 
                    $row['Customer Phone']  = (userDetail($book->user_id)->dial_code . userDetail($book->user_id)->phone ) ?? null;  
                    $row['Price Sub Total']  = $book->price ?? null; 
                    $row['Price Service charge']  = $book->service_price ?? null; 
                    $row['Price Tax']  = $book->tax ?? null;  
                    $row['Price Grand Total']  = $book->grand_total ?? null; 
                    $row['Price Payment Type']  = payment_mode($book->payment_type) ?? null; 
                     $row['Scheduled Date']  = date('F d, Y', strtotime($book->booking_date)) ?? null; 
                    $row['Scheduled Time']  = date('h:i A', strtotime($book->time_slot)) ?? null; 
                     $row['Vehicle Name']  = vehicleDetail($book->vehicle_id)->name ?? null; 
                    // $row['Vehicle Color']  = $book->vehicle_id ? colorDetail(vehicleDetail($book->vehicle_id)->color_id)->name : null;  
                    $row['Vehicle Plate Code']  = vehicleDetail($book->vehicle_id)->plate_code ?? null; 
                    $row['Vehicle Plate Number']  = vehicleDetail($book->vehicle_id)->plate_number ?? null; 
                    $row['Vehicle Type']  = vehicleDetail($book->vehicle_id)->type_id ?  vehicle_typeDetail(vehicleDetail($book->vehicle_id)->type_id)->model : null;
                    $row['Vehicle Model Year']  = vehicleDetail($book->vehicle_id)->year ?? null;  
                    $row['Vehicle Country']  = $book->vehicle_id ? countryDetail(vehicleDetail($book->vehicle_id)->country_id)->name : null; 
                    $row['Vehicle City']  = $book->vehicle_id ? cityDetail(vehicleDetail($book->vehicle_id)->city_id)->name : null; 
                    $row['Ninja Name']    = userDetail($book->ninja_id)->name ?? null;
                    $row['Ninja Email']    = userDetail($book->ninja_id)->email ?? null;
                    $row['Ninja Phone']    = userDetail($book->ninja_id)->phone ?? null; 
                    $row['Location']  = $book->location ?? null; 
                    


                    fputcsv($file, array($row['Booking Id'],$row['Booking Date'], $row['Booking Status'],$row['Sub Total'],$row['Customer Name'],$row['Customer Email'],$row['Customer Phone'],$row['Price Sub Total'],$row['Price Service charge'],$row['Price Tax'],$row['Price Grand Total'],$row['Price Payment Type'],$row['Scheduled Date'],$row['Scheduled Time'],$row['Vehicle Name'],$row['Vehicle Plate Code'],$row['Vehicle Plate Number'],$row['Vehicle Type'],$row['Vehicle Model Year'],$row['Vehicle Country'],$row['Vehicle City'],$row['Ninja Name'],$row['Ninja Email'],$row['Ninja Phone'],$row['Location']));
                } 
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        }


         $mdels = $mdels->get(); 
        
        // dd($mdels);
 

        $customerIds = $mdels->pluck('user_id')->toArray();
        $customers = User::whereIn('id', $customerIds)->get();


        $page_heading = "Detailing Bookings";


 
        return view('admin.booking.detailsdetailing',compact('mdels','page_heading','customers','customer_id','from_date','to_date'));
 
    }

    public function Recovery(Request $request)
    {
        

        $mdels = Booking::query();
        $customer_id = null;
        $from_date = null;
        $to_date = null;
 
        if ($request->customer) {
            $mdels->where('user_id', $request->customer);
            $customer_id = $request->customer;
        }

        if ($request->from_date && $request->to_date) { 
            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $to_date = Carbon::parse($request->to_date)->endOfDay();
 
            $mdels->whereBetween('created_at', [$from_date, $to_date]);
 
            $from_date = $request->from_date;
            $to_date = $request->to_date;

        } elseif ($request->from_date) {

            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $mdels->where('created_at', '>=', $from_date);
            $from_date = $request->from_date;

        } elseif ($request->to_date) { 

            $to_date = Carbon::parse($request->to_date)->endOfDay();
            $mdels->where('created_at', '<=', $to_date);
            $to_date = $request->to_date;
        }
 
        $mdels->where('service_category_id', 3)
              ->orderBy('id', 'desc');
 
       
 
        if($request->export){


            $fileName = 'Recovery_Booking_list.csv';  
            $booking = $mdels->get();
     

            $headers = array(
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            );

            $columns = array(  'Booking Id','Booking Date', 'Booking Status','Sub Total','Customer Name','Customer Email','Customer Phone','Price Sub Total','Price Service charge','Price Tax','Price Grand Total','Price Payment Type','Scheduled Date','Scheduled Time','Vehicle Name','Vehicle Plate Code','Vehicle Plate Number','Vehicle Type','Vehicle Model Year','Vehicle Country','Vehicle City','Ninja Name','Ninja Email','Ninja Phone','Pick-Up Location','Drop-Off Location');

            $callback = function() use($booking, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
 
                foreach ($booking as $key => $book) {
                    $row['Booking Id']  = $book->booking_id ?? null ; 
                    $row['Booking Date']  = get_date_in_timezone($book->created_at) ?? null;
                    $row['Booking Status']  = "Pending";
                    $row['Sub Total']    = $book->price ?? null ;
                    $row['Customer Name']  = userDetail($book->user_id)->name ?? null; 
                    $row['Customer Email']  = userDetail($book->user_id)->email ?? null; 
                    $row['Customer Phone']  = (userDetail($book->user_id)->dial_code . userDetail($book->user_id)->phone ) ?? null;  
                    $row['Price Sub Total']  = $book->price ?? null; 
                    $row['Price Service charge']  = $book->service_price ?? null; 
                    $row['Price Tax']  = $book->tax ?? null;  
                    $row['Price Grand Total']  = $book->grand_total ?? null; 
                    $row['Price Payment Type']  = payment_mode($book->payment_type) ?? null; 
                     $row['Scheduled Date']  = date('F d, Y', strtotime($book->booking_date)) ?? null; 
                    $row['Scheduled Time']  = date('h:i A', strtotime($book->time_slot)) ?? null; 
                     $row['Vehicle Name']  = vehicleDetail($book->vehicle_id)->name ?? null; 
                    // $row['Vehicle Color']  = $book->vehicle_id ? colorDetail(vehicleDetail($book->vehicle_id)->color_id)->name : null;  
                    $row['Vehicle Plate Code']  = vehicleDetail($book->vehicle_id)->plate_code ?? null; 
                    $row['Vehicle Plate Number']  = vehicleDetail($book->vehicle_id)->plate_number ?? null; 
                    $row['Vehicle Type']  = vehicleDetail($book->vehicle_id)->type_id ?  vehicle_typeDetail(vehicleDetail($book->vehicle_id)->type_id)->model : null;
                    $row['Vehicle Model Year']  = vehicleDetail($book->vehicle_id)->year ?? null;  
                    $row['Vehicle Country']  = $book->vehicle_id ? countryDetail(vehicleDetail($book->vehicle_id)->country_id)->name : null; 
                    $row['Vehicle City']  = $book->vehicle_id ? cityDetail(vehicleDetail($book->vehicle_id)->city_id)->name : null; 
                    $row['Ninja Name']    = userDetail($book->ninja_id)->name ?? null;
                    $row['Ninja Email']    = userDetail($book->ninja_id)->email ?? null;
                    $row['Ninja Phone']    = userDetail($book->ninja_id)->phone ?? null; 
                    $row['Pick-Up Location']  = $book->location ?? null; 
                    $row['Drop-Off Location']  = $book->location1 ?? null; 
                    


                    fputcsv($file, array($row['Booking Id'],$row['Booking Date'], $row['Booking Status'],$row['Sub Total'],$row['Customer Name'],$row['Customer Email'],$row['Customer Phone'],$row['Price Sub Total'],$row['Price Service charge'],$row['Price Tax'],$row['Price Grand Total'],$row['Price Payment Type'],$row['Scheduled Date'],$row['Scheduled Time'],$row['Vehicle Name'],$row['Vehicle Plate Code'],$row['Vehicle Plate Number'],$row['Vehicle Type'],$row['Vehicle Model Year'],$row['Vehicle Country'],$row['Vehicle City'],$row['Ninja Name'],$row['Ninja Email'],$row['Ninja Phone'],$row['Pick-Up Location'],$row['Drop-Off Location']));
                }  
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        }


         $mdels = $mdels->get(); 
        
        // dd($mdels);
 

        $customerIds = $mdels->pluck('user_id')->toArray();
        $customers = User::whereIn('id', $customerIds)->get();


        $page_heading = "Recovery Bookings";


 
        return view('admin.booking.detailsrecovery',compact('mdels','page_heading','customers','customer_id','from_date','to_date'));
    }

    public function Tinting(Request $request)
    {   
        $mdels = Booking::query();
        $customer_id = null;
        $from_date = null;
        $to_date = null;
 
        if ($request->customer) {
            $mdels->where('user_id', $request->customer);
            $customer_id = $request->customer;
        }

        if ($request->from_date && $request->to_date) { 
            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $to_date = Carbon::parse($request->to_date)->endOfDay();
 
            $mdels->whereBetween('created_at', [$from_date, $to_date]);
 
            $from_date = $request->from_date;
            $to_date = $request->to_date;

        } elseif ($request->from_date) {

            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $mdels->where('created_at', '>=', $from_date);
            $from_date = $request->from_date;

        } elseif ($request->to_date) { 

            $to_date = Carbon::parse($request->to_date)->endOfDay();
            $mdels->where('created_at', '<=', $to_date);
            $to_date = $request->to_date;
        }
 
        $mdels->where('service_category_id', 4)
              ->orderBy('id', 'desc');
 
       
 
        if($request->export){


            $fileName = 'Tinting_Booking_list.csv';  
            $booking = $mdels->get();
     

            $headers = array(
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            );

             $columns = array(  'Booking Id','Booking Date', 'Booking Status','Sub Total','Customer Name','Customer Email','Customer Phone','Price Sub Total','Price Service charge','Price Tax','Price Grand Total','Price Payment Type','Scheduled Date','Scheduled Time','Vehicle Name','Vehicle Plate Code','Vehicle Plate Number','Vehicle Type','Vehicle Model Year','Vehicle Country','Vehicle City','Ninja Name','Ninja Email','Ninja Phone','Location');

            $callback = function() use($booking, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
 
                foreach ($booking as $key => $book) {
                    $row['Booking Id']  = $book->booking_id ?? null ; 
                    $row['Booking Date']  = get_date_in_timezone($book->created_at) ?? null;
                    $row['Booking Status']  = "Pending";
                    $row['Sub Total']    = $book->price ?? null ;
                    $row['Customer Name']  = userDetail($book->user_id)->name ?? null; 
                    $row['Customer Email']  = userDetail($book->user_id)->email ?? null; 
                    $row['Customer Phone']  = (userDetail($book->user_id)->dial_code . userDetail($book->user_id)->phone ) ?? null;  
                    $row['Price Sub Total']  = $book->price ?? null; 
                    $row['Price Service charge']  = $book->service_price ?? null; 
                    $row['Price Tax']  = $book->tax ?? null;  
                    $row['Price Grand Total']  = $book->grand_total ?? null; 
                    $row['Price Payment Type']  = payment_mode($book->payment_type) ?? null; 
                     $row['Scheduled Date']  = date('F d, Y', strtotime($book->booking_date)) ?? null; 
                    $row['Scheduled Time']  = date('h:i A', strtotime($book->time_slot)) ?? null; 
                     $row['Vehicle Name']  = vehicleDetail($book->vehicle_id)->name ?? null; 
                    // $row['Vehicle Color']  = $book->vehicle_id ? colorDetail(vehicleDetail($book->vehicle_id)->color_id)->name : null;  
                    $row['Vehicle Plate Code']  = vehicleDetail($book->vehicle_id)->plate_code ?? null; 
                    $row['Vehicle Plate Number']  = vehicleDetail($book->vehicle_id)->plate_number ?? null; 
                    $row['Vehicle Type']  = vehicleDetail($book->vehicle_id)->type_id ?  vehicle_typeDetail(vehicleDetail($book->vehicle_id)->type_id)->model : null;
                    $row['Vehicle Model Year']  = vehicleDetail($book->vehicle_id)->year ?? null;  
                    $row['Vehicle Country']  = $book->vehicle_id ? countryDetail(vehicleDetail($book->vehicle_id)->country_id)->name : null; 
                    $row['Vehicle City']  = $book->vehicle_id ? cityDetail(vehicleDetail($book->vehicle_id)->city_id)->name : null; 
                    $row['Ninja Name']    = userDetail($book->ninja_id)->name ?? null;
                    $row['Ninja Email']    = userDetail($book->ninja_id)->email ?? null;
                    $row['Ninja Phone']    = userDetail($book->ninja_id)->phone ?? null; 
                    $row['Location']  = $book->location ?? null; 
                    


                    fputcsv($file, array($row['Booking Id'],$row['Booking Date'], $row['Booking Status'],$row['Sub Total'],$row['Customer Name'],$row['Customer Email'],$row['Customer Phone'],$row['Price Sub Total'],$row['Price Service charge'],$row['Price Tax'],$row['Price Grand Total'],$row['Price Payment Type'],$row['Scheduled Date'],$row['Scheduled Time'],$row['Vehicle Name'],$row['Vehicle Plate Code'],$row['Vehicle Plate Number'],$row['Vehicle Type'],$row['Vehicle Model Year'],$row['Vehicle Country'],$row['Vehicle City'],$row['Ninja Name'],$row['Ninja Email'],$row['Ninja Phone'],$row['Location']));
                } 
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        }


         $mdels = $mdels->get(); 
        
        // dd($mdels);
 

        $customerIds = $mdels->pluck('user_id')->toArray();
        $customers = User::whereIn('id', $customerIds)->get();


        $page_heading = "Tinting Bookings";


 
        return view('admin.booking.detailstinting',compact('mdels','page_heading','customers','customer_id','from_date','to_date'));
 
    }



    public function Repairing(Request $request)
    {   
        $mdels = Booking::query();
        $customer_id = null;
        $from_date = null;
        $to_date = null;
 
        if ($request->customer) {
            $mdels->where('user_id', $request->customer);
            $customer_id = $request->customer;
        }

        if ($request->from_date && $request->to_date) { 
            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $to_date = Carbon::parse($request->to_date)->endOfDay();
 
            $mdels->whereBetween('created_at', [$from_date, $to_date]);
 
            $from_date = $request->from_date;
            $to_date = $request->to_date;

        } elseif ($request->from_date) {

            $from_date = Carbon::parse($request->from_date)->startOfDay();
            $mdels->where('created_at', '>=', $from_date);
            $from_date = $request->from_date;

        } elseif ($request->to_date) { 

            $to_date = Carbon::parse($request->to_date)->endOfDay();
            $mdels->where('created_at', '<=', $to_date);
            $to_date = $request->to_date;
        }
 
        $mdels->where('service_category_id', 5)
              ->orderBy('id', 'desc');
              
 
       
 
        if($request->export){


            $fileName = 'Repairing_Booking_list.csv';  
            $booking = $mdels->get();
     

            $headers = array(
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            );

             $columns = array(  'Booking Id','Booking Date', 'Booking Status','Sub Total','Customer Name','Customer Email','Customer Phone','Price Sub Total','Price Service charge','Price Tax','Price Grand Total','Price Payment Type','Scheduled Date','Scheduled Time','Vehicle Name','Vehicle Plate Code','Vehicle Plate Number','Vehicle Type','Vehicle Model Year','Vehicle Country','Vehicle City','Ninja Name','Ninja Email','Ninja Phone','Location');

            $callback = function() use($booking, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
 
                foreach ($booking as $key => $book) {
                    $row['Booking Id']  = $book->booking_id ?? null ; 
                    $row['Booking Date']  = get_date_in_timezone($book->created_at) ?? null;
                    $row['Booking Status']  = "Pending";
                    $row['Sub Total']    = $book->price ?? null ;
                    $row['Customer Name']  = userDetail($book->user_id)->name ?? null; 
                    $row['Customer Email']  = userDetail($book->user_id)->email ?? null; 
                    $row['Customer Phone']  = (userDetail($book->user_id)->dial_code . userDetail($book->user_id)->phone ) ?? null;  
                    $row['Price Sub Total']  = $book->price ?? null; 
                    $row['Price Service charge']  = $book->service_price ?? null; 
                    $row['Price Tax']  = $book->tax ?? null;  
                    $row['Price Grand Total']  = $book->grand_total ?? null; 
                    $row['Price Payment Type']  = payment_mode($book->payment_type) ?? null; 
                     $row['Scheduled Date']  = date('F d, Y', strtotime($book->booking_date)) ?? null; 
                    $row['Scheduled Time']  = date('h:i A', strtotime($book->time_slot)) ?? null; 
                     $row['Vehicle Name']  = vehicleDetail($book->vehicle_id)->name ?? null; 
                  
                    // $row['Vehicle Color']  = $book->vehicle_id ? colorDetail(vehicleDetail($book->vehicle_id)->color_id)->name : null;  
                    $row['Vehicle Plate Code']  = vehicleDetail($book->vehicle_id)->plate_code ?? null; 
                    $row['Vehicle Plate Number']  = vehicleDetail($book->vehicle_id)->plate_number ?? null;
                    $row['Vehicle Type']  = vehicleDetail($book->vehicle_id)->type_id ?  vehicle_typeDetail(vehicleDetail($book->vehicle_id)->type_id)->model : null; 
                    //$row['Vehicle Type']  = vehicleDetail($book->vehicle_id)->type_id ?  vehicle_typeDetail(vehicleDetail($book->vehicle_id)->type_id)->model : null; 
                    $row['Vehicle Model Year']  = vehicleDetail($book->vehicle_id)->year ?? null;  
                   
                    $row['Vehicle Country']  = $book->vehicle_id ? countryDetail(vehicleDetail($book->vehicle_id)->country_id)->name : null; 
                    $row['Vehicle City']  = $book->vehicle_id ? cityDetail(vehicleDetail($book->vehicle_id)->city_id)->name : null; 
                    $row['Ninja Name']    = userDetail($book->ninja_id)->name ?? null;
                    $row['Ninja Email']    = userDetail($book->ninja_id)->email ?? null;
                    $row['Ninja Phone']    = userDetail($book->ninja_id)->phone ?? null; 
                    $row['Location']  = $book->location ?? null; 
                   


                    fputcsv($file, array($row['Booking Id'],$row['Booking Date'], $row['Booking Status'],$row['Sub Total'],$row['Customer Name'],$row['Customer Email'],$row['Customer Phone'],$row['Price Sub Total'],$row['Price Service charge'],$row['Price Tax'],$row['Price Grand Total'],$row['Price Payment Type'],$row['Scheduled Date'],$row['Scheduled Time'],$row['Vehicle Name'],$row['Vehicle Plate Code'],$row['Vehicle Plate Number'],$row['Vehicle Type'],$row['Vehicle Model Year'],$row['Vehicle Country'],$row['Vehicle City'],$row['Ninja Name'],$row['Ninja Email'],$row['Ninja Phone'],$row['Location']));
                } 
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        }


         $mdels = $mdels->get(); 
        
        // dd($mdels);
 

        $customerIds = $mdels->pluck('user_id')->toArray();
        $customers = User::whereIn('id', $customerIds)->get();


        $page_heading = "Repairing Bookings";


 
        return view('admin.booking.detailsrepairing',compact('mdels','page_heading','customers','customer_id','from_date','to_date'));
 
    }

    public function get_price_detils(Request $request)
    {
        //$datamain = Services::find($request->service_id);
        $settings = SettingsModel::first();

        $service_id = $request->service_id??0;
        $service_category_id = $request->service_category_id??0;
        $vehicle_id = $request->vehicle_id??0;

        $datavehicle = Vehicle::find($vehicle_id);

        $manufacturer_id = $datavehicle->manufacturer_id??0;
        $model_id = $datavehicle->model_id??0;

       
        $datamain = Pricing::where(['category_id'=>$service_category_id,
            'service'=>$service_id,'make'=>$manufacturer_id,'model'=>$model_id])->first();
   
        return view('admin.booking.price_details',compact('datamain','settings'));
    }

    public function get_price_detils_rep_booking(Request $request)
    {
        //$datamain = Services::find($request->service_id);
        $settings = SettingsModel::first();

        $service_id = $request->service_id??0;
        $service_category_id = $request->service_category_id??0;
        
        
        $manufacturer_id = VehicleModel::find($request->model_id)->manufacturer_id??0;
        $model_id = $request->model_id??0;

       
        $datamain = Pricing::where(['category_id'=>$service_category_id,
            'service'=>$service_id,'make'=>$manufacturer_id,'model'=>$model_id])->first();
   
        return view('admin.booking.price_details',compact('datamain','settings'));
    }

   
    

   


   
public function cancel_booking($id)
{
    $message = "Something went wrong";

    $order = OrderModel::find($id);
    if ($order) {
        if ($order->status != 3 && $order->status != 4) {
            $order->status = 4;
            $order->save();
            $message = "Order cancelled successfully";

            if ($order->stripe_session_id != '') {
                try {
                    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
                    $paymentIntent = \Stripe\PaymentIntent::retrieve($order->stripe_session_id);
                    $cancelledIntent = $paymentIntent->cancel();

                    $order->stripe_cancel_response = json_encode($cancelledIntent);
                    $order->stripe_is_cancelled = $cancelledIntent->status === 'canceled' ? 1 : 0;
                    $order->save();
                } catch (\Stripe\Exception\ApiErrorException $e) {
                    $order->stripe_cancel_response = json_encode($e->getMessage());
                    $order->stripe_is_cancelled = 0;
                    $order->save();
                }
            }
        } else {
            $message = "Order already processed";
        }
    } else {
        $message = "Invalid request";
    }

    return redirect()->back()->with('status', $message);
}

  
}
