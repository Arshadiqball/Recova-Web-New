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
use App\Models\PublicBusinessInfos;
use App\Models\AccountType;
use App\Models\UserMembership;
use App\Models\InspectionRequest;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportReports;
use Validator;
use Carbon\Carbon;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

     

public function index(Request $request)
{
    if (!check_permission('customers', 'View')) {
        abort(404);
    }

    $page_heading = 'Customers';

    $query = VendorModel::select(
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
            ]);

    /* ──────  apply filters  ────── */

    if ($request->filled('customer_id')) {
        $customer_id= $request->customer_id;
        $customer_id = substr($customer_id, 11);
        $query->where('id', $customer_id);
     }

    if ($request->filled('name')) {
        $query->where('users.name', 'like', "%{$request->name}%");
       
    }

    if ($request->filled('email')) {
        $query->where('users.email', 'like', "%{$request->email}%");
    }

    if ($request->filled('phone')) {
        $query->where('users.phone', substr($request->phone, 4));
    }

    if ($request->has('status') && $request->status !== '' && $request->status !== null) {
         
        $query->where('users.active', $request->status);
    }
    $query->whereNotNull('users.email');
    // date range on users.created_at
    if ($request->filled('from_date')) {
        $query->whereDate('users.created_at', '>=', Carbon::parse($request->from_date));
    }
    if ($request->filled('to_date')) {
        $query->whereDate('users.created_at', '<=', Carbon::parse($request->to_date));
    }

    /* ──────  fetch data  ────── */

    $datamain = $query->orderByDesc('users.id')->get();

    // optional: replace this loop with withCount() for performance
    foreach ($datamain as $row) {
        $row->qoutation_count = InspectionRequest::where('user_id', $row->id)
                                ->where('quotation_status', '>', 0)
                                ->count();
    }
    $countries = CountryModel::orderBy('name', 'asc')->get();
    
    if ($request->excel != 'Export') {

    return view('admin.customer.list', compact('page_heading', 'datamain','countries'));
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
            $rows[$key]['created_date'] = web_date_in_timezone($item->created_at, 'd-M-Y h:i A');
            

            $i++;
        }
        $headings = [
            "#",
            "Customer Id",
            "Full Name",
            "Contact Number",
            "Email ID",
            "Created Date",
        ];
        $coll = new ExportReports([$rows], $headings);
        $ex = Excel::download($coll, 'customers_' . date('d_m_Y_h_i_s') . '.xlsx');
        if (ob_get_length()) {
            ob_end_clean();
        }

        return $ex;
    }
}

public function memberShips(Request $request)
    {
        if (!check_permission('category','View')) {
            abort(404);
        }
        $page_heading = "Subscriptions";
       
        $memberships = UserMembership::with('services')->where(['user_id' => $request->user_id, 'status' => 0])->get();
        
        return view('admin.customer.membership_list', compact('page_heading', 'memberships'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!check_permission('customers', 'Create')) {
            abort(404);
        }
        $page_heading = "Customers";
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
        
        return view("admin.customer.create", compact('page_heading',  'id', 'name', 'dial_code', 'active', 'prefix', 'countries'));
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
                        'name' => $request->first_name.' '.$request->last_name,
                        'email' => $request->email,
                        'dial_code' => $request->dial_code,
                        'phone' => $request->phone,
                        'role' => '2', //customer
                        'first_name' => $request->first_name,
                        'last_name' => $request->last_name,
                        'user_name' => $request->name,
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
                        $status = "1";
                        $message = "Customer updated succesfully";
                    } else {
                        $ins['phone_verified'] = 1;
                        $ins['created_at'] = gmdate('Y-m-d H:i:s');
                        $ins['unique_user_id'] = generateAutoId();
                        $userid = VendorModel::create($ins)->id;
                        $user=VendorModel::find($userid);
                        $user->unique_user_id= $ins['unique_user_id'];
                        $user->save();
                        $status = "1";
                        $message = "Customer added successfully";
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
    public function edit(Request $request,$id)
    {
        if (!check_permission('customers', 'Edit')) {
            abort(404);
        }
        $page_heading =($request->view==1)?"View Customer": "Edit Customer";
        $datamain = VendorModel::find($id);
        if (!$datamain) {
            abort(404);
        }
        $countries = CountryModel::orderBy('name', 'asc')->get();
        $user_image = asset($datamain->user_image);
        if ($datamain) {
            return view("admin.customer.create", compact('page_heading', 'datamain', 'id', 'countries', 'user_image'));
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
            $datatb->email = $datatb->email.'_deleted';
            $datatb->phone = $datatb->phone.'_deleted';
            $datatb->active = 0;
            $datatb->save();
            $status = "1";
            $message = "Customer removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);
    }
}