<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankCodetypes;
use App\Models\BankdataModel;
use App\Models\BankModel;
use App\Models\Cities;
use App\Models\CountryModel;
use App\Models\IndustryTypes;
use App\Models\States;
use App\Models\VendorDetailsModel;
use App\Models\VendorModel;
use App\Models\BlockUser;
use App\Models\UserReport;
use App\Models\TimeSloteMaster;
use App\Models\NinjaCategorySelected;
use App\Models\Categories;
use App\Models\TimeSlote;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportReports;

class TechnicianController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!check_permission('technician', 'View')) {
            abort(404);
        }
        $page_heading = "Staff";
        $datamain = VendorModel::select('*', 'users.name as name', 'users.active as active', 'users.id as id', 'users.updated_at as updated_at')->with('country_data')
            ->where(['role' => '4', 'users.deleted' => '0'])->withCount([
        'pendingServices as pending_services_count',
        'acceptedServices as accepted_services_count',
        'completedServices as completed_services_count',
    ]);
            
           
    if ($request->filled('customer_id')) {
       $customer_id= $request->customer_id;
       $customer_id = substr($customer_id, 11);
       $datamain->where('id', $customer_id);
    }

    if ($request->filled('name')) {
        $datamain->where('users.name', 'like', "%{$request->name}%");
       
    }

    if ($request->filled('email')) {
        $datamain->where('users.email', 'like', "%{$request->email}%");
    }

    if ($request->filled('phone')) {
        $datamain->where('users.phone', substr($request->phone, 4));
    }

    if ($request->has('status') && $request->status !== '' && $request->status !== null) {
         
        $datamain->where('users.active', $request->status);
    }
    if ($request->has('country_id') && $request->status !== '' && $request->status !== null) {
         
        $datamain->where('users.country_id', $request->country_id);
    }

    // date range on users.created_at
    if ($request->filled('from_date')) {
        $datamain->whereDate('users.created_at', '>=', Carbon::parse($request->from_date));
    }
    if ($request->filled('to_date')) {
        $datamain->whereDate('users.created_at', '<=', Carbon::parse($request->to_date));
    }
            //->with('vendordata')
           $datamain=$datamain->orderBy('users.id', 'desc')->get();
           $countries = CountryModel::orderBy('name', 'asc')->get();
           if ($request->excel != 'Export') {
        return view('admin.technician.list', compact('page_heading', 'datamain','countries'));
    }else {
        $list=$datamain;
        $rows = array();
        $i = 1;
        foreach ($list as $key => $item) {
            
            $rows[$key]['i'] = $i;
            $rows[$key]['cust_id'] = config('global.sale_order_prefix').date(date('Ymd', strtotime($item->created_at))).$item->order_id;;
            $rows[$key]['customer_name'] = $item->name??$item->customer_name;
            $rows[$key]['phone'] = '+'.str_replace("+","",$item->dial_code.' '.$item->phone);
            $rows[$key]['email'] = $item->email;
            $rows[$key]['years_of_experience'] = $item->years_of_experience;
            $rows[$key]['nationality']=($item->country_data)?$item->country_data->name:'';
            $rows[$key]['created_date'] = web_date_in_timezone($item->created_at, 'd-M-Y h:i A');
            

            $i++;
        }
        $headings = [
            "#",
            "Staff Id",
            "Full Name",
            "Contact Number",
            "Email ID",
            'Years of Experience',
            'Nationality',
            "Created Date",
        ];
        $coll = new ExportReports([$rows], $headings);
        $ex = Excel::download($coll, 'staff_' . date('d_m_Y_h_i_s') . '.xlsx');
        if (ob_get_length()) {
            ob_end_clean();
        }

        return $ex;
    }
    
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!check_permission('technician', 'Create')) {
            abort(404);
        }
        $page_heading = "Staff";
        $mode = "create";
        $id = "";
        $prefix = "";
        $name = "";
        $dial_code = "";
        $image = "";
        $active = "1";
        $states = [];
        $cities = [];
        $countries = CountryModel::orderBy('name', 'asc')->get();
        $categories = Categories::where(['deleted' => 0, 'parent_id' => 0])->get();
        $ninja_category_selected = [];
        
        return view("admin.technician.create", compact('page_heading', 'ninja_category_selected', 'id', 'name', 'categories','dial_code', 'active', 'prefix', 'countries'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $redirectUrl = '';

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',

            // 'last_name' => 'required',
        ]);
        if (!empty($request->password)) {
            $validator = Validator::make($request->all(), [
                'confirm_password' => 'required',
            ]);
        }
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $input = $request->all();

            $lemail = strtolower($request->email);            
            $check_exist = VendorModel::whereRaw("LOWER(email) = '$lemail'")->where('id', '!=', $request->id)->get()->toArray();
            if (empty($check_exist)) {
                $check_exist_phone = VendorModel::where('phone', $request->phone)->where('id', '!=', $request->id)->get()->toArray();
                if (empty($check_exist_phone)) {

                    $ins = [
                        'name' => $request->name,
                        'email' => $request->email,
                        'dial_code' => $request->dial_code,
                        'phone' => $request->phone,
                        'role' => '4', //technician
                        'first_name' => $request->first_name,
                        'last_name' => $request->last_name,
                        'user_name' => $request->name,
                        'specialization' => $request->specialization,
                        'country_id' => $request->country_id,
                    ];
                  
                    if ($request->password) {
                        $ins['password'] = bcrypt($request->password);
                    }
                    
                    if ($request->hasFile('logo')) {
                        
                    $response = image_upload($request,'users','logo');
                   
                    if($response['status']){
                        $ins['user_image'] = $response['link'];
                    }
                       
                    }
                    

                    if ($request->id != "") {
                        $ins['updated_at'] = gmdate('Y-m-d H:i:s');
                        $user = VendorModel::find($request->id);
                        $user->update($ins);
                        
                         $user->years_of_experience= $request->years_of_experience;
                        
                        if ($request->hasFile('proof_id')) {
                        
                    $response = image_upload($request,'users','proof_id');
                    
                   
                    if($response['status']){
                        $user->proof_id = $response['link'];
                    }
                       
                    }
                        
                        $user->save();

                        $userid = $request->id;
                        $status = "1";
                        $message = "Staff updated succesfully";
                    } else {
                        $ins['created_at'] = gmdate('Y-m-d H:i:s');
                         $ins['unique_user_id'] = generateAutoId();
                        $userid = VendorModel::create($ins)->id;
                         $user=VendorModel::find($userid);
                        $user->unique_user_id= $ins['unique_user_id'];
                        $user->years_of_experience= $request->years_of_experience;
                        
                        if ($request->hasFile('proof_id')) {
                        
                    $response = image_upload($request,'users','proof_id');
                   
                    if($response['status']){
                        $user->proof_id = $response['link'];
                    }
                       
                    }
                        
                        $user->save();
                        $status = "1";
                        $message = "Staff added successfully";
                    }
                    NinjaCategorySelected::where('user_id',$userid)->delete();
                    foreach ($request->category as $key => $catvalue) {
                        $datacat = new NinjaCategorySelected();
                        $datacat->user_id = $userid;
                        $datacat->category_id = $catvalue;
                        $datacat->save();
                    }
                    

                } else {
                    $status = "0";
                    $message = "Phone number should be unique";
                    $errors['phone'] = "Already exist";
                }
            } else {
                $status = "0";
                $message = "Email should be unique";
                $errors['email'] = $request->email . " already added";
            }
        }
        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!check_permission('technician', 'Edit')) {
            abort(404);
        }
        $page_heading = "Edit Staff";
        $datamain = VendorModel::find($id);
      //dd($datamain);
        
        if (!$datamain) {
            abort(404);
        }
        $countries = CountryModel::orderBy('name', 'asc')->get();
        
        $categories = Categories::where(['deleted' => 0, 'parent_id' => 0])->get();
        $ninja_category_selected = NinjaCategorySelected::select('category_id')->where('user_id',$id)->pluck('category_id')->toArray();
        $user_image = asset($datamain->user_image);
        if ($datamain) {
            return view("admin.technician.create", compact('page_heading','countries', 'ninja_category_selected','categories','datamain', 'id', 'countries', 'user_image'));
        } else {
            abort(404);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    public function time_slote($id)
    {
        if (!check_permission('technician', 'Create')) {
            abort(404);
        }
        $user = Categories::find($id);
        $page_heading = "Category - ".$user->name;
        
        $mode = "create";
        $states = [];
        $cities = [];
        $user_id = $id;
        $datamain = TimeSlote::where('user_id',$id)->get();
        //$timeslote = TimeSloteMaster::where('id','>=',10)->where('id','<=',19)->get();
        $timeslote = TimeSloteMaster::OrderBy('id','asc')->get();
        
        return view("admin.technician.time_slote", compact('page_heading','user_id','datamain','timeslote'));
    }

    public function time_slote_save(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $redirectUrl = '';

        $validator = Validator::make($request->all(), [
            'time_slot' => 'required',
            'day'       => 'required',
        ]);
        
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $input = $request->all();
            $time_slote_master = $request->time_slot;
            $day = $request->day;

            TimeSlote::where('user_id',$request->user_id)->delete();
            foreach ($time_slote_master as $key => $value) {
                $check = TimeSlote::where(['time_slote_master'=>$value,'day'=>$day[$key],
                'user_id'=>$request->user_id,
                ])
                ->where('id','!=',$request->id)
                ->get()->count();
                if($check == 0)
                {
                    $datains = new TimeSlote;
                    $datains->user_id = $request->user_id;
                    $datains->time_slote_master = $value;
                    $datains->day = $day[$key];
                    $datains->save();
                }
                
            }

            $status = "1";
            $message = "Time slot saved successfully";
           
        }
        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";
        if (VendorModel::where('id', $request->id)->update(['active' => $request->status])) {
            $status = "1";
            $msg = "Successfully activated";
            if (!$request->status) {
                $msg = "Successfully deactivated";
            }
            $message = $msg;
        } else {
            $message = "Something went wrong";
        }
        echo json_encode(['status' => $status, 'message' => $message]);
    }
    public function verify(Request $request)
    {
        $status = "0";
        $message = "";
        if (VendorModel::where('id', $request->id)->update(['verified' => $request->status])) {
            $status = "1";
            $msg = "Successfully verified";
            if (!$request->status) {
                $msg = "Successfully updated";
            }
            $message = $msg;
        } else {
            $message = "Something went wrong";
        }
        echo json_encode(['status' => $status, 'message' => $message]);
    }
    public function destroy($id)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $datatb = VendorModel::find($id);
        if ($datatb) {
            $datatb->deleted = 1;
            $datatb->active = 0;
            $datatb->save();
            $status = "1";
            $message = "Deleted successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);
    }
}