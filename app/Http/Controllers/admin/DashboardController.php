<?php

namespace App\Http\Controllers\Admin;
use App\Models\VendorModel;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderProductsModel;
use App\Models\InspectionRequest;
use App\Models\Categories;
use App\Models\Booking;
use App\Models\Vehicle;
use DB;
use Carbon\Carbon;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $page_heading = "Dashboard";
        $services = Categories::where(['category.deleted'=>'0'])->get()->count();
        $customers  = VendorModel::where(['role'=>'2','users.deleted'=>'0'])->whereNotNull('email')->get()->count();
        $ninjas = VendorModel::where(['role'=>'4','users.deleted'=>'0'])->whereNotNull('email')->get()->count();
        $admins = VendorModel::where(['role'=>'1','users.deleted'=>'0'])->get()->count();
        $products = ProductModel::where(['product.deleted'=>0])->get()->count();
        $orders = OrderModel::get()->count();
        $qoute_request = InspectionRequest::where('quotation_status','!=',0)->get()->count();

        $latest_orders =  OrderModel::select('orders.*','users.name',DB::raw("CONCAT(users.first_name,' ',users.last_name) as customer_name"))->leftjoin('users','users.id','orders.user_id')->with(['customer'])->orderBy('orders.order_id','DESC')->limit(10)->get();
        foreach($latest_orders as $key => $val){
            $lowest_order_prd_status = OrderProductsModel::where('order_id', $val->order_id)->orderby('order_status', 'asc')->first();
                if (isset($lowest_order_prd_status->order_status)) {
                    $latest_orders[$key]->status = $val->status;
                    $latest_orders[$key]->status_text = order_status($val->status);
                } else {
                    $latest_orders[$key]->status_text = order_status($val->status);
                }
        }
        // 
        $ready_for_delivery = OrderProductsModel::where('order_status',config('global.order_status_ready_for_delivery'))->join('orders','orders.order_id','order_products.order_id')->select('orders.created_at','orders.booking_date','orders.order_id','order_products.total','product_name',DB::raw("CONCAT(users.first_name,' ',users.last_name) as customer_name",'users.name'))->leftjoin('users','users.id','orders.user_id')->join('product', 'product.id', 'order_products.product_id')->limit(10)->get();


        $st_count['pending_count'] = OrderProductsModel::where('order_status',config('global.order_status_pending'))->where('is_returned',0)->get()->count();

        $st_count['accepted_count'] = OrderProductsModel::where('order_status',config('global.order_status_accepted'))->where('is_returned',0)->get()->count();

        $st_count['ready_for_delivery_count'] = OrderProductsModel::where('order_status',config('global.order_status_ready_for_delivery'))->where('is_returned',0)->get()->count();

        $st_count['dispatched_count'] = OrderProductsModel::where('order_status',config('global.order_status_dispatched'))->where('is_returned',0)->get()->count();

        $st_count['delivered_count'] = OrderProductsModel::where('order_status',config('global.order_status_delivered'))->where('is_returned',0)->get()->count();

        $st_count['cancelled_count'] = OrderProductsModel::where('order_status',config('global.order_status_cancelled'))->where('is_returned',0)->get()->count();

        $st_count['return_pending_count'] = OrderProductsModel::where('order_status',config('global.order_status_returned'))->where('is_returned',1)->where('ret_status',0)->get()->count();

        $st_count['returned_count'] = OrderProductsModel::where('order_status',config('global.order_status_returned'))->where('is_returned',1)->where('ret_status',1)->get()->count();

        $st_count['return_rejected_count'] = OrderProductsModel::where('order_status',config('global.order_status_returned'))->where('is_returned',1)->where('ret_status',2)->get()->count();
        

        $monthlyVendr = array('1'=>0,'2'=>0,'3'=>0,'4'=>0,'5'=>0,'6'=>0,'7'=>0,'8'=>0,'9'=>0,'10'=>0,'11'=>0,'12'=>0);
        $year = gmdate('Y');
        foreach ($monthlyVendr as $key => $value) {
            $monthlyVendr[$key] = VendorModel::where(['role'=>'3','users.deleted'=>'0'])->whereRaw("(EXTRACT(MONTH from created_at) = {$key} AND (EXTRACT(YEAR from created_at) = {$year}))")->count();            
        }

        $last_7_days = $this->getLastNDays(7,'Y-m-d');
        $weeklyVendr = $this->getLastNDays(7,'N');
        $last_7_days_name = $this->getLastNDays(7,'l');
        // $weeklyDet = VendorModel::where(['role'=>'3','users.deleted'=>'0'])->where('created_at','>=',$last_7_days[0])->get();
        // dd($weeklyDet);
        foreach ($last_7_days as $key => $value) {
            $st = $value.' 00:00:00';
            $end = $value.' 23:59:59';
            $weeklyVendr[$key] =VendorModel::where(['role'=>'3','users.deleted'=>'0'])->where('created_at','>=',$st)->where('created_at','<=',$end)->count();
        }
        $cy = gmdate('Y');
        $yrs = [];
        $yr_array = [];
        for ($i = $cy-6; $i <= $cy; $i++) {
            $yrs[$i] = 0;
            array_push($yr_array,$i);
        }

        $yearlyVendr = $yrs;
        foreach ($yearlyVendr as $key => $value) {
            $yearlyVendr[$key] = VendorModel::where(['role'=>'3','users.deleted'=>'0'])->whereRaw("((EXTRACT(YEAR from created_at) = {$key}))")->count();
        }
        $carwashbookings = Booking::where('service_category_id',1)->get()->count();
        $detailinghbookings = Booking::where('service_category_id',2)->get()->count();
        $recoveryhbookings = Booking::where('service_category_id',3)->get()->count();
        $tintingbookings = Booking::where('service_category_id',4)->get()->count();
        $repairingbookings = Booking::where('service_category_id',5)->get()->count();
        $inspection_request = InspectionRequest::get()->count();
        $vehicles = Vehicle::get()->count();
        // Aggregate bookings by service name
    $serviceBookings = DB::table('order_products')
    ->join('category', 'order_products.service_id', '=', 'category.id')
    ->select('category.name', DB::raw('COUNT(*) as total'))
    ->groupBy('category.name')
    ->pluck('total', 'name')
    ->toArray();
    
    $productBookings = DB::table('order_products')
    ->join('product', 'order_products.product_id', '=', 'product.id')
    ->select('product.product_name', DB::raw('COUNT(*) as total'))
    ->groupBy('product.product_name')
    ->orderByDesc('total')    // 🆗 Order by most bookings
    ->limit(4)                // 🆗 Only top 4
    ->pluck('total', 'product.product_name')
    ->toArray();
    
    // Bookings per day (last 7 days)
    $dailyData = OrderModel::where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
        ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
        ->groupBy('date')
        ->orderBy('date')
        ->pluck('total', 'date')
        ->toArray();

    // Normalize to all 7 days
    $days = collect();
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i)->toDateString();
        $days[$date] = $dailyData[$date] ?? 0;
    }

    $bookingsPerDay = $days->values()->toArray(); // e.g. [3, 2, 4, 0, 1, 6, 2]
    $bookingsLabels = $days->keys()->map(function ($d) {
    return \Carbon\Carbon::parse($d)->format('D');
})->toArray();

$monthlyRevenue = OrderModel::where('created_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())
    ->selectRaw("TO_CHAR(created_at, 'YYYY-MM') as month, SUM(grand_total) as total")
    ->groupBy('month')
    ->orderBy('month')
    ->pluck('total', 'month')
    ->toArray();

$revenueLabels = [];
$revenueData = [];

for ($i = 5; $i >= 0; $i--) {
    $month = Carbon::now()->subMonths($i);
    $label = $month->format('F'); // e.g. "June"
    $key = $month->format('Y-m'); // e.g. "2025-06"
    $revenueLabels[] = $label;
    $revenueData[] = round($monthlyRevenue[$key] ?? 0); // default to 0 if not found
}
$all_customers  = VendorModel::where(['role'=>'2','users.deleted'=>'0'])->withCount('orders')->whereNotNull('email')->limit(10)->orderby('id','desc')->get();

    return view('admin.dashboard', compact(
        'all_customers',
        'orders',
        'serviceBookings',
        'productBookings',
        'bookingsPerDay',
        'bookingsLabels','revenueLabels',
        'revenueData','page_heading','carwashbookings','vehicles','repairingbookings','tintingbookings','recoveryhbookings','detailinghbookings','customers','services','admins','ninjas','qoute_request','products','inspection_request','latest_orders','ready_for_delivery','st_count','monthlyVendr','weeklyVendr','yearlyVendr','last_7_days_name'));
    }
    function getLastNDays($days, $format = 'd/m'){
        $m = gmdate("m"); $de= gmdate("d"); $y= gmdate("Y");
        $dateArray = array();
        for($i=0; $i<=$days-1; $i++){
            $dateArray[] =  gmdate($format, mktime(0,0,0,$m,($de-$i),$y)); 
        }
        return array_reverse($dateArray);
    }
}
