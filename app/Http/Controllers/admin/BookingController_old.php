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
use App\Models\TintingBrand;
use App\Models\Pricing;
use App\Models\SettingsModel;
use DateTime;

use Validator;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_heading = "Car Wash Bookings";
        $mdels = Booking::where('service_category_id', 1)->orderBy('id', 'desc')->get();
        
        return view('admin.booking.list',compact('mdels','page_heading'));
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
    public function get_vehicle_by_user_id(Request $request)
    {
        $vehicles = Vehicle::select('id', 'name')->where(['user_id' => $request->id])->get();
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

    public function maidbookings()
    {
        $page_heading = "Maid Bookings";
        $mdels = Booking::where('service_category_id', 6)->orderBy('id', 'desc')->get();
        return view('admin.booking.maid_booking',compact('mdels','page_heading'));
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

    public function Detailing()
    {
        $page_heading = "Detailing Bookings";
        $mdels =  Booking::where('service_category_id', 2)->orderBy('id', 'desc')->get();
        return view('admin.booking.detailsdetailing',compact('mdels','page_heading'));
    }

    public function Recovery()
    {
        $page_heading = "Recovery Bookings";
        $mdels =  Booking::where('service_category_id', 3)->orderBy('id', 'desc')->get();
        return view('admin.booking.detailsrecovery',compact('mdels','page_heading'));
    }

    public function Tinting()
    {
        $page_heading = "Tinting Bookings";
        $mdels =  Booking::where('service_category_id', 4)->orderBy('id', 'desc')->get();
        return view('admin.booking.detailstinting',compact('mdels','page_heading'));
    }
    public function Repairing()
    {
        $page_heading = "Repairing Bookings";
        $mdels =  Booking::where('service_category_id', 5)->orderBy('id', 'desc')->get();
        return view('admin.booking.detailsrepairing',compact('mdels','page_heading'));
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

   


    

   


  
}
