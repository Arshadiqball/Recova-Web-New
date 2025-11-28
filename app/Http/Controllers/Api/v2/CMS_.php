<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Cities;
use App\Models\CountryModel;
use App\Models\States;
use App\Models\Article;
use App\Models\Area;
use App\Models\HelpModel;
use App\Models\ContactUsModel;
use App\Models\ContactUsSetting;
use App\Models\Categories;
use App\Models\Services;
use App\Models\BannerModel;
use App\Models\VendorModel;
use App\Models\Pricing;
use App\Models\NinjaCategorySelected;
use App\Models\SettingsModel;
use App\Models\Vehicle;
use App\Models\VehicleModel;
use App\Models\PriceList;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\RequestReceived;


class CMS extends Controller
{
    //
    public function default_location(Request $request)
    {
        $default = Cities::select('cities.id as city_id', 'states.id as emirate_id', 'cities.name as city_name', 'states.name as emirate_name')
            ->where('cities.id', 4)
            ->join('states', 'states.id', '=', 'cities.state_id')
            ->get()->first();
        return response()->json([
            'status' => (string) 1,
            'message' => 'Data fetched successfully',
            'errors' => [],
            'oData' => convert_all_elements_to_string($default),
        ], 200);
    }
    public function countrylist(Request $request)
    {
        $countries = CountryModel::where('active', 1)->get();
        if (!empty($countries)) {
            foreach ($countries as $key => $value) {
                $value->dial_code = (string) $value->dial_code;

                //$value->country_flag = get_uploaded_image_url($value->country_flag,config('global.flag_image_upload_dir'),'admin-assets/assets/img/placeholder.jpg');

            }
        }
        return response()->json([
            'status' => (string) 1,
            'message' => 'Data fetched successfully',
            'errors' => [],
            'oData' => convert_all_elements_to_string($countries),
        ], 200);
    }

    public function states(Request $request)
    {
        $where['states.deleted'] = 0;
        $where['states.active'] = 1;
        if ($request->country_id) {
            $where['states.country_id'] = $request->country_id;
        }
        $states = States::select('id', 'name')->where($where)->orderby('name', 'asc')->get();
        return response()->json([
            'status' => (string) 1,
            'message' => 'Data fetched successfully',
            'errors' => [],
            'oData' => convert_all_elements_to_string($states),
        ], 200);
    }
    public function cities(Request $request)
    {
        $where['cities.deleted'] = 0;
        $where['cities.active'] = 1;
        if ($request->state_id) {
            $where['cities.state_id'] = $request->state_id;
        }
        $cities = Cities::select('id', 'name')->where($where)->orderby('name', 'asc')->get();
        return response()->json([
            'status' => (string) 1,
            'message' => 'Data fetched successfully',
            'errors' => [],
            'oData' =>convert_all_elements_to_string( $cities),
        ], 200);
    }
    public function areas(Request $request)
    {
        $where['active'] = 1;
        if ($request->country_id) {
            $where['country_id'] = $request->country_id;
        }
        if ($request->city_id) {
            $where['state_id'] = $request->city_id;
        }
        $areas = Cities::where(['deleted' => 0])->select('*')->where($where)->orderby('name', 'asc')->get();
        return response()->json([
            'status' => (string) 1,
            'message' => 'Data fetched successfully',
            'errors' => [],
            'oData' => convert_all_elements_to_string($areas),
        ], 200);
    }
    public function home(Request $request)
    {
        $filter = [];
        $params = [];
        $params['search_key'] = $_GET['search_key'] ?? '';
        $search_key = $params['search_key'];
        $data['banner'] = BannerModel::get_banners_list($filter, $params)->get();
        $data['categories'] = Categories::where(['deleted' => 0, 'parent_id' => 0])->get();
        
        return response()->json([
            'status' => (string) 1,
            'message' => 'Data fetched successfully',
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    public function ninjas(Request $request)
    {
        $filter = [];
        $params = [];
        $category = $request->category_id;
        $search = $request->search;
       
        $datamain = VendorModel::select('id','name','email','user_image','rating')
        ->where(['role' => '4', 'users.deleted' => '0','active'=>1])
        ->orderBy('users.id', 'desc');

        if(!empty($category))
        {
            $ninjas = NinjaCategorySelected::select('user_id')->where('category_id',$category)->pluck('user_id')->toArray();
            $datamain = $datamain->whereIn('id',$ninjas);
        }
        if(!empty($search))
        {
             $datamain = $datamain->where('name', 'iLIKE', '%'.$search.'%');
        }
        
        $datamain = $datamain->get();

        $data = $datamain;
        
        return response()->json([
            'status' => (string) 1,
            'message' => 'Data fetched successfully',
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    public function pricing(Request $request)
    {
        $odata = (object)[];
        $status = (string) 0;
        $message = "";
        $errors = (object)[];
        $validator = Validator::make(
            $request->all(),
            [
                'category_id' => 'required',
                // 'service_id' => 'required',
                // 'make' => 'required',
                // 'model' => 'required',
            ]
        );
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
        $category = $request->category_id;
        $search = $request->search;
        
        $service_ids = explode(",",$request->service_id);
        
       
        $datamain = Pricing::with('service_data','make_data','modal_data','price_data')->where(['category_id'=>$category]);
        if(!empty($request->service_id))
        {
          // $datamain = $datamain->whereIn('service',$service_ids);   
        }
        if(!empty($request->make))
        {
          // $datamain = $datamain->where('make',$request->make);   
        }
        if(!empty($request->model))
        {
           // $datamain = $datamain->where('model',$request->model);   
        }
        
        
        $datavehicletype = [];
        if(!empty($request->service_id))
        {
            // if(empty($request->vehicle_id))
            // {
            //     $status = (string) 0;
            //   $message = "Validation error occured";
            //   $errors = "Vehicle id required";
            //     return response()->json([
            //         'status' => $status,
            //         'message' => $message,
            //         'errors' => $errors,
            //         'oData' => [],
            //     ], 200);
            // }
            
            $service_ids = explode(",",$request->service_id);
            $vehicle_ids = explode(",",$request->vehicle_id);
            //$datamain = $datamain->limit(1);
        }
       
        $datamain = $datamain->get();
        $total_price = 0;
        foreach ($datamain as $key => $value) {
           $pricingid = Pricing::where('service',$value->service)->first()->id??0;
           //$datamain[$key]->price = $value->price_data[0]->amount??0;
           $dataprice = PriceList::where('pricing_id',$pricingid)->orderBy('amount','asc')->first()->amount??0;
           $datamain[$key]->price = $dataprice;
           $datamain[$key]->is_selected = in_array($value->service_data->id,$service_ids) ? '1' : '0';
           
           if(empty($request->vehicle_id))
           {
               if($datamain[$key]->is_selected == 1)
               {
                  $total_price = $total_price + $dataprice; 
               }
               
           }
        }
        
        

        if(!empty($request->service_id))
        {
 
       if(!empty($request->vehicle_id))
            {
        foreach ($vehicle_ids as $key => $value) {
           $model = Vehicle::find($value)->model_id;
           
           $datavehicletype[] = VehicleModel::find($model)->type_id??0;
        }
           
        
        
        
        

        $price_calcualte = Pricing::whereIn('service',$service_ids)->get();
        
        $total_price = 0;
        $grand_total = 0;
        foreach($price_calcualte as $value)
        {
            
            $dataprice = PriceList::orderBy('amount','asc')->where('pricing_id',$value->id);
            $dataprice =$dataprice->get();
            if(!empty($request->vehicle_id))
            {
             foreach($datavehicletype as $datav)
             {
                 $dataprice = PriceList::where('pricing_id',$value->id);
                 $dataprice = $dataprice->where('vehicle_type',$datav);
                 $dataprice =$dataprice->first();
                 $datamaount = $dataprice->amount??0;
                 $total_price = $total_price + $datamaount;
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

        }
      

        $tax_amount = 0;
        $grandtotal = 0;
        $tax_per = 0;

        if($total_price > 0)
        {
            $tax_per = SettingsModel::find(1)->tax_percentage??0;
            $inspection_charge = SettingsModel::find(1)->service_price??0;
            $tax_amount = 0;
            if(!empty($tax_per))
            {
                $tax_amount = ($total_price * $tax_per)/100;
            }
            $grandtotal = $tax_amount + $total_price;
        }
        
        
        foreach($datamain as $key => $datam)
        { 
            $datatotal = 0;
            // if($datam->is_selected == 1)
            // {
                if(!empty($request->vehicle_id) && !empty($request->service_id))
              {
                foreach($vehicle_ids as $vtype)
               {
                $model = Vehicle::find($vtype)->model_id;
                $datavehicletype2 = VehicleModel::find($model)->type_id??0;
                $dataprice = PriceList::where('pricing_id',$datam->id);
                $dataprice = $dataprice->where('vehicle_type',$datavehicletype2)->first();
                $datamaount = $dataprice->amount??0;
                $datatotal = $datatotal + $datamaount;
               }
            //}
            }
            else
            {
                if(!empty($request->vehicle_id))
                {
                    $vehicle_ids = explode(",",$request->vehicle_id);
                    foreach($vehicle_ids as $vtype)
                    {
                  $model = Vehicle::find($vtype)->model_id;
                  $datavehicletype2 = VehicleModel::find($model)->type_id??0;
                  $dataprice = PriceList::where('pricing_id',$datam->id)->where('vehicle_type',$datavehicletype2)->orderBy('amount','asc')->first();
                  $datamaount = $dataprice->amount??0;
                  $datatotal = $datatotal + $datamaount;
                   }
                }
            }
            
            
       
            if($datatotal > 0)
            {
                $datamain[$key]->price = $datatotal;
            }
        }

        $datamain = $datamain->sortBy('price')->values(); 
        

        $odata = convert_all_elements_to_string($datamain);
        $status = (string) 1;
        $message = "Data fetched successfully";
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => $errors,
            'total_price' => (string) $total_price,
            'tax_per' => (string) $tax_per,
            'tax_amount' => (string) number_format($tax_amount, 2, '.', ''),
            'grand_total' => (string) number_format($grandtotal, 2, '.', ''),
            'oData' => $odata,
        ], 200);
    }
    public function category(Request $request)
    {
        $data = Categories::where(['deleted' => 0, 'parent_id' => 0])->get();
        
        return response()->json([
            'status' => (string) 1,
            'message' => 'Data fetched successfully',
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    public function price_settings(Request $request)
    {
        $data = SettingsModel::select('tax_percentage','inspection_charge as service_price')->find(1);
        
        return response()->json([
            'status' => (string) 1,
            'message' => 'Data fetched successfully',
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    public function services(Request $request)
    {
        $status = (string) 0;
        $message = "";
        $errors = '';
        $validator = Validator::make(
            $request->all(),
            [
                'category_id' => 'required',
            ]
        );
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

        $data = Services::where(['services.deleted' => 0])
        ->where('active', 1)
        ->where('category_id', $request->category_id)
        ->orderBy('sort_order', 'asc')
        ->get();
        $status = (string) 1;
        $message = "data fetched successfully";
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    public function get_page(Request $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];


        $page_data = Article::where(['id' => $request->page_id])->get();
        if ($page_data->count() > 0) {
            $status = (string) 1;
            $message = "data fetched successfully";
            $o_data = $page_data->first();
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => [],
            'oData' => convert_all_elements_to_string($o_data),
        ], 200);
    }
    public function get_faq(Request $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];


        $page_data = \App\Models\FaqModel::orderBy('id', 'asc')->get();
        if ($page_data->count() > 0) {
            $status = (string) 1;
            $message = "data fetched successfully";
            $o_data = $page_data;
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => [],
            'oData' => convert_all_elements_to_string($o_data),
        ], 200);
    }
    public function gethelp(Request $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];


        $page_data = ContactUsSetting::find(1)->toArray();
        
            $status = (string) 1;
            $message = "data fetched successfully";
            $o_data = $page_data;
       
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => [],
            'oData' => convert_all_elements_to_string($o_data),
        ], 200);
    }
    function submit_contact_us(Request $request)
    {


        $status = (string) 0;
        $message = "";
        $errors = '';
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'email' => 'required|email',
                'dial_code' => 'required',
                'phone' => 'required',
                'message' => 'required',
            ]
        );
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $name = $request->name;
            $email = $request->email;
            $phone = $request->dial_code . " " . $request->phone;
            $msg = $request->message;

            $contact['name'] = $name;
            $contact['email'] = $email;
            $contact['dial_code'] = $request->dial_code;
            $contact['mobile_number'] = $request->phone;
            $contact['message'] = $msg;
            $contact['updated_at'] = gmdate('Y-m-d H:i:s');
            $contact['created_at'] = gmdate('Y-m-d H:i:s');
            ContactUsModel::insert($contact);

            $mailbody =  view("mail.contact_us", compact('name', 'email', 'phone', 'msg'));
            $to = ContactUsSetting::first();

            if (send_email($to->email, 'New Contact Form Received', $mailbody)) {
                $status = (string) 1;
                $message = "Successfully submited";
                $errors = '';
            } else {
                $status = (string) 0;
                $message = "Something went wrong";
                $errors = '';
            }
        }
        return response()->json([
            'status' => (string) 1,
            'message' => $message,
            'errors' => $errors
        ], 200);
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
}