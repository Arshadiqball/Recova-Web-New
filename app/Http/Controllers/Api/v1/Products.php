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
use App\Models\SkinColors;
use App\Models\VehicleType;
use App\Models\VendorModel;
use App\Models\Pricing;
use App\Models\NinjaCategorySelected;
use App\Models\SettingsModel;
use App\Models\Vehicle;
use App\Models\VehicleModel;
use App\Models\PriceList;
use App\Models\Coupons;
use App\Models\CouponCategory;
use App\Models\SubscriptionPurchased;
use App\Models\Booking;
use App\Models\MembershipPurchasedCount;
use App\Models\CouponSubCategory;
use App\Models\FreeBodywashApplied;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\RequestReceived;
use App\Models\CarwashDiscountInfo;
use App\Models\Product;
use App\Models\Brands;
use App\Models\ProductLikes;
use App\Models\OrderModel;
use Kreait\Firebase\Contract\Database;


class Products extends Controller
{

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    //
    public function getProductList(Request $request)
    {
        $status = "1";
        $message = "Products fetched successfully";
        $o_data = [];
        $errors = [];
        
        if($request->access_token){
            $user_id = $this->validateAccesToken($request->access_token); // however you get user ID
        }
        else{
            $user_id =0;
        }

        
        $limit = isset($request->limit) ? $request->limit : 10;
        $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;
        $packages = Product::with('images','category','brand')->where('product_status',1)->where('deleted',0)->where(['product_status' => 1])->withCount('orderItems');
        if($request->category_id){
            $packages= $packages->where('default_category_id',$request->category_id);
        }
        if($request->product_brand_id){
            $packages= $packages->where('product_brand_id',$request->product_brand_id);
        }

        if($request->product_type){
            $packages= $packages->where('product_type',$request->product_type);
        }

        

        if($request->liked_products){
            $prod_ids = ProductLikes::where(['user_id' => $user_id])
            ->pluck('product_id');
            $packages= $packages->whereIn('id',$prod_ids);
        }
        
        if ($request->search) {
            $searchTerm = strtolower($request->search);
            $packages = $packages->whereRaw('LOWER(product_name) LIKE ?', ['%' . $searchTerm . '%']);
        }
        
        
       $packages= $packages->limit($limit)->offset($offset);
       if($request->price){
        
       $packages=$packages->orderBy('regular_price',  $request->price)->get();
       }
       elseif($request->order_by=='new_arrival'){
        
        $packages=$packages->orderBy('id',  'desc')->get();
        }
        elseif ($request->order_by === 'sales') {
    $packages = Product::with('images','category','brand')->where('product_status',1)->where('deleted',0)->withCount('orderItems')
        ->orderByDesc('order_items_count')
        ->limit($limit)->offset($offset)
        ->get();

    
}

       else{

        $packages=$packages->orderBy('id',  'desc')->get();
       }
       
       
       
       foreach ($packages as $product) {
        $product->is_liked = ProductLikes::where('product_id', $product->id)
            ->where('user_id', $user_id)
            ->exists() ? '1' : '0';
    }
        $o_data['products'] = convert_all_elements_to_string($packages);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200);  
    }

    public function productYouMayList(Request $request)
{
    $status = "1";
    $message = "Products fetched successfully";
    $o_data = [];
    $errors = [];
    if($request->access_token){
    $user_id = $this->validateAccesToken($request->access_token);
    }
    else{
        $user_id=0;
    }
    $limit = isset($request->limit) ? $request->limit : 10;
    $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;

    $packages = Product::with('images', 'category', 'brand')->where('product_status',1)->where('deleted',0)
        ->inRandomOrder()
        ->limit($limit)
        ->offset($offset)
        ->get();

    foreach ($packages as $product) {
        $product->is_liked = ProductLikes::where('product_id', $product->id)
            ->where('user_id', $user_id)
            ->exists() ? '1' : '0';
    }

    $o_data['products'] = convert_all_elements_to_string($packages);

    return response()->json([
        'status' => $status,
        'error' => $errors,
        'message' => $message,
        'oData' => $o_data
    ], 200);
}


    public function getBrandsList(Request $request)
    {
        $status = "1";
        $message = "Brands fetched successfully";
        $o_data = [];
        $errors = [];

        
        $limit = isset($request->limit) ? $request->limit : 10;
        $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;
        $packages = Brands::limit($limit)->offset($offset)->orderBy('id', 'asc')->get();

        $o_data['brands'] = convert_all_elements_to_string($packages);

        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200);  
    }
    public function getProductDetail(Request $request)
    {
        $status = "1";
        $message = "Product fetched successfully";
        $o_data = [];
        $errors = [];

        
        $product = Product::with('ratings.customer','images','category','brand')->where('id',$request->product_id)->get();
        if($request->access_token){
        $user_id = $this->validateAccesToken($request->access_token);
        }
        else{
            $user_id =0; 
        }
        foreach ( $product as $sproduct) {
            $sproduct->is_liked = ProductLikes::where('product_id', $sproduct->id)
                ->where('user_id', $user_id)
                ->exists() ? '1' : '0';
        }
        
        $o_data['product'] =($product->first())? convert_all_elements_to_string($product)[0]:[];
       
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200);  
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
            'message' => trans('validation.data_fetched_successfully'),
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
            'message' => trans('validation.data_fetched_successfully'),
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
            'message' => trans('validation.data_fetched_successfully'),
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
            'message' => trans('validation.data_fetched_successfully'),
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
        $check_carwash_booked=0;
        $user_id = $this->validateAccesToken($request->access_token);
        $data['banner'] = BannerModel::get_banners_list($filter, $params)->get();
        if($user_id){
            $check_carwash_booked = 1;
        }
        
        $data['free_car_wash_Applied']=$check_carwash_booked;
        $data['show_popup']=1;
        $data['categories'] = Categories::where(['deleted' => 0, 'parent_id' => 0])
    ->orderByRaw("CASE WHEN name = 'Car Wash' THEN 1 ELSE 2 END")
    ->orderBy('id', 'asc')
    ->get();


        $datamain = Vehicle::with('manufacturer','model','country_data','state_data','city_data')
            ->orderBy('id','desc')
            ->where('user_id',$user_id)->get();

            foreach ($datamain as $key => $value) {
                $datamain[$key]->color_name = SkinColors::find($value->color_id)->name??'';
                $datamain[$key]->type_name = VehicleType::find($value->type_id)->model??'';
            }

            $datamain = convert_all_elements_to_string($datamain->toArray());


            foreach ($datamain as $key => $value) {
                if(empty($datamain[$key]['city_data']))
                    {
                        $datamain[$key]['city_data'] = (object) [];
                    }
            }
            $data['cars']=$datamain;
        
        return response()->json([
            'status' => (string) 1,
            'message' => trans('validation.data_fetched_successfully'),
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
            'message' => trans('validation.data_fetched_successfully'),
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
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
        } else {
        $category = $request->category_id;
        $search = $request->search;

        $user_id = $this->validateAccesToken($request->access_token);
        $pakage_id = 0;
        $check_carwash_booked = 1;
        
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
         
            
            $service_ids = explode(",",$request->service_id);
            $vehicle_ids = explode(",",$request->vehicle_id);
            //$datamain = $datamain->limit(1);
        }
       
        $datamain = $datamain->get();
        

        $total_price = 0;
        $applid_vehicle = 0;
        $max_price = '0';
        $prices = [];
        $discount='0';

        $$datamain = Categories::find($request->category_id);
        $tax_per = SettingsModel::find(1)->tax_percentage??0;
        $inspection_charge = SettingsModel::find(1)->service_price??0;
        $total_price=$datamain->service_charge;
        $tax_amount = 0;
                if(!empty($tax_per))
                {
                    $tax_amount = ($total_price * $tax_per)/100;
                }
                $grandtotal = $tax_amount + $total_price;
                
                $odata = convert_all_elements_to_string($datamain);
        $status = (string) 1;
        $message = trans('validation.data_fetched_successfully');
        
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
       // return $datamain;
        foreach ($datamain as $key => $value) {
           $applid_vehicle = 1;
           $pricingid = Pricing::where('service',$value->service)->first()->id??0;
           //$datamain[$key]->price = $value->price_data[0]->amount??0;
           $dataprice = PriceList::where('pricing_id',$pricingid)->orderBy('amount','asc')->first()->amount??0;

          //  $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
               //  ->where('main_category',$value->category_id)->where('service_id',$value->service)->first();
                 $datacount=0;    
                 if($datacount)
                 {
                     $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                      
                    if($avaialable_count > 0)
                    {
                        
                        if($applid_vehicle <= $avaialable_count)
                        {
                            
                        $dataprice = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        }
                        $datamain[$key]->package_applied = 1;
                    }
                 }
                
                //  if( $check_carwash_booked==0 && $value->category_id == 1 && $value->service == 1)
                //  {
                //     if($dataprice > $max_price)
                //     {
                //         $max_price = $dataprice;

                //         if(in_array($value->service,$service_ids)){
                //             $discount=$dataprice;
                //         }
                        
                //     }
                    
                //     $prices[] = $dataprice;
                //  }
                 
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
        $applid_vehicle = 0;
        $prices = [];
        
        foreach($price_calcualte as $value)
        {   
            $applid_vehicle = 1;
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


                //  $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                // ->where('main_category',$value->category_id)->where('service_id',$value->service)->first();
                 $datacount=0;
                 if($datacount)
                 {
                    $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                    if($avaialable_count > 0)
                    {
                        if($applid_vehicle <= $avaialable_count)
                        {
                            
                        $datamaount = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        
                        }
                        
                        $datamain[$key]->package_applied = 1;
                    }
                 } 
                //  if($check_carwash_booked==0 && $value->category_id == 1 && $value->service == 1)
                //  {
                    
                //     if($datamaount > $max_price)
                //     {
                //         $max_price = $datamaount;
                        
                //         if(in_array($value->service,$service_ids)){
                //             $discount=$datamaount;
                //         }
                        
                //     }
                //     $prices[] = $datamaount;
                //  }
                 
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
      
       
       
        
        $applid_vehicle = 0;
        
        
        foreach($datamain as $key => $datam)
        { 
            $applid_vehicle = 1;
            $datatotal = 0;
            $datamain[$key]->package_applied = 0;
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
                
                
                $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                 ->where('main_category',$datam->category_id)->where('service_id',$datam->service)->first();
                 
                 $datacount=0;
                 if($datacount)
                 {
                    $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                    if($avaialable_count > 0)
                    {
                        if($applid_vehicle <= $avaialable_count)
                        {
                        $datamaount = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        }
                        $datamain[$key]->package_applied = 1;
                    }
                 }
                 if($check_carwash_booked==0 && $datam->category_id == 1 && $datam->service == 1)
                 {
                   
                   
                    if($datamaount > $max_price)
                    { 
                        $max_price = $datamaount;
                        if(in_array($datam->service,$service_ids)){
                            $discount=$datamaount;
                        }
                       
                    }
                   $prices1[] = $datamaount;
                 }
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


                 

                  $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                 ->where('main_category',$datam->category_id)->where('service_id',$datam->service)->first();
                 $datacount=0;
                 if($datacount)
                 { 
                     
                     $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                     if($avaialable_count > 0)
                     {
                     
                        if($applid_vehicle <= $avaialable_count)
                        {
                        $datamaount = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        $datamain[$key]->price = $datamaount;
                        }
                        $datamain[$key]->package_applied = 1;
                    }
                  }
                  if($check_carwash_booked==0 && $datam->category_id == 1 && $datam->service == 1)
                  {
                    if($datamaount > $max_price)
                    {
                        $max_price = $datamaount;
                        if(in_array($datam->service,$service_ids)){
                            $discount=$datamaount;
                        }
                        
                    }
                    $prices1[] = $datamaount;
                  }
                  $datatotal = $datatotal + $datamaount;
                   }
                }
            }
            
            
       
            if($datatotal > 0) 
            {
                $datamain[$key]->price = $datatotal;
            }
        }
        
         
  
       
            $maxPrice = 0;
            $maxPrice_tb = 0;

            if($check_carwash_booked == 0)
            {
               
            $maxPrice_tb = $datamain->where('category_id', 1)->where('service',1)->max('price');
           
            $maxPriceItem = $datamain->where('category_id', 1)->where('service',1)->sortByDesc('price')->first();
           
            if($maxPriceItem && $maxPriceItem->is_selected == 1)
            {
            $maxPrice = $datamain->where('category_id', 1)->where('service',1)->max('price');
            }
            
            } 
            $sum = 0;
            if(!empty($prices))
            {
                $sum = array_sum($prices);
            }
            if(!empty($prices1))
            {
                $sum = array_sum($prices1);
            }
           
            $datamain = $datamain->map(function ($item) use ($max_price, $check_carwash_booked,$sum) {
                if ($item->category_id === 1 && $check_carwash_booked==0 && $item->service === 1) {
                    
                   // $item->price = $sum - $max_price;
                    // if($max_price == 0)
                    // {
                    //  $item->price = 0;   
                    // }
                    
                    if($item->price < 0)
                    {
                      $item->price = 0;  
                    }
                    
                }
                return $item;
            });
            $datamain = $datamain->sortBy('price')->values(); 
           
            
            $selected = 1;
            foreach($datamain as $prise)
            {
                if ($prise->category_id === 1 && $check_carwash_booked === 0 && $prise->service === 1 && $prise->is_selected == 0) {
                    $selected = 0;
                }
            }

            $tax_amount = 0;
            $grandtotal = 0;
            $tax_per = 0;
            
            if($total_price > 0)
            {
                
                if($selected == 0)
                {
                  $total_price = $total_price;  
                }
                else
                {
                    $total_price = $total_price - $max_price;  
                }
                
                $tax_per = SettingsModel::find(1)->tax_percentage??0;
                $inspection_charge = SettingsModel::find(1)->service_price??0;
                $tax_amount = 0;
                if(!empty($tax_per))
                {
                    $tax_amount = ($total_price * $tax_per)/100;
                }
                $grandtotal = $tax_amount + $total_price;
            }
        
    
        $odata = convert_all_elements_to_string($datamain);
        $status = (string) 1;
        $message = trans('validation.data_fetched_successfully');
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => $errors,
            'discount'=>$discount,
            'total_price' => (string) $total_price,
            'tax_per' => (string) $tax_per,
            'tax_amount' => (string) number_format($tax_amount, 2, '.', ''),
            'grand_total' => (string) number_format($grandtotal, 2, '.', ''),
            'oData' => $odata,
        ], 200);
    }

    public function pricing_old(Request $request)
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
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
        } else {
        $category = $request->category_id;
        $search = $request->search;

        $user_id = $this->validateAccesToken($request->access_token);

        $previouse_bookings = Booking::with('service_category_data','service_list.service_data','service_list','ninja_data',
        'vehicle_list.vehicle_data','vehicle_list.vehicle_data.manufacturer',
        'vehicle_list.vehicle_data.model','vehicle_list.vehicle_data.city_data','brand_data','recovery_data')->where('user_id',$user_id)->orderBy('id','desc')->first();
        $pakage_id = 0;
        $check_carwash_booked = 1;
        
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
         
            
            $service_ids = explode(",",$request->service_id);
            $vehicle_ids = explode(",",$request->vehicle_id);
            //$datamain = $datamain->limit(1);
        }
       
        $datamain = $datamain->get();
        

        $total_price = 0;
        $applid_vehicle = 0;
        $max_price = '0';
        $prices = [];
        $discount='0';
       // return $datamain;
        foreach ($datamain as $key => $value) {
           $applid_vehicle = 1;
           $pricingid = Pricing::where('service',$value->service)->first()->id??0;
           //$datamain[$key]->price = $value->price_data[0]->amount??0;
           $dataprice = PriceList::where('pricing_id',$pricingid)->orderBy('amount','asc')->first()->amount??0;

          //  $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
               //  ->where('main_category',$value->category_id)->where('service_id',$value->service)->first();
                 $datacount=0;    
                 if($datacount)
                 {
                     $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                      
                    if($avaialable_count > 0)
                    {
                        
                        if($applid_vehicle <= $avaialable_count)
                        {
                            
                        $dataprice = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        }
                        $datamain[$key]->package_applied = 1;
                    }
                 }
                
                //  if( $check_carwash_booked==0 && $value->category_id == 1 && $value->service == 1)
                //  {
                //     if($dataprice > $max_price)
                //     {
                //         $max_price = $dataprice;

                //         if(in_array($value->service,$service_ids)){
                //             $discount=$dataprice;
                //         }
                        
                //     }
                    
                //     $prices[] = $dataprice;
                //  }
                 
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
        $applid_vehicle = 0;
        $prices = [];
        
        foreach($price_calcualte as $value)
        {   
            $applid_vehicle = 1;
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


                //  $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                // ->where('main_category',$value->category_id)->where('service_id',$value->service)->first();
                 $datacount=0;
                 if($datacount)
                 {
                    $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                    if($avaialable_count > 0)
                    {
                        if($applid_vehicle <= $avaialable_count)
                        {
                            
                        $datamaount = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        
                        }
                        
                        $datamain[$key]->package_applied = 1;
                    }
                 } 
                //  if($check_carwash_booked==0 && $value->category_id == 1 && $value->service == 1)
                //  {
                    
                //     if($datamaount > $max_price)
                //     {
                //         $max_price = $datamaount;
                        
                //         if(in_array($value->service,$service_ids)){
                //             $discount=$datamaount;
                //         }
                        
                //     }
                //     $prices[] = $datamaount;
                //  }
                 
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
      
       
       
        
        $applid_vehicle = 0;
        
        
        foreach($datamain as $key => $datam)
        { 
            $applid_vehicle = 1;
            $datatotal = 0;
            $datamain[$key]->package_applied = 0;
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
                
                
                $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                 ->where('main_category',$datam->category_id)->where('service_id',$datam->service)->first();
                 
                 $datacount=0;
                 if($datacount)
                 {
                    $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                    if($avaialable_count > 0)
                    {
                        if($applid_vehicle <= $avaialable_count)
                        {
                        $datamaount = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        }
                        $datamain[$key]->package_applied = 1;
                    }
                 }
                 if($check_carwash_booked==0 && $datam->category_id == 1 && $datam->service == 1)
                 {
                   
                   
                    if($datamaount > $max_price)
                    { 
                        $max_price = $datamaount;
                        if(in_array($datam->service,$service_ids)){
                            $discount=$datamaount;
                        }
                       
                    }
                   $prices1[] = $datamaount;
                 }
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


                 

                  $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                 ->where('main_category',$datam->category_id)->where('service_id',$datam->service)->first();
                 $datacount=0;
                 if($datacount)
                 { 
                     
                     $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                     if($avaialable_count > 0)
                     {
                     
                        if($applid_vehicle <= $avaialable_count)
                        {
                        $datamaount = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        $datamain[$key]->price = $datamaount;
                        }
                        $datamain[$key]->package_applied = 1;
                    }
                  }
                  if($check_carwash_booked==0 && $datam->category_id == 1 && $datam->service == 1)
                  {
                    if($datamaount > $max_price)
                    {
                        $max_price = $datamaount;
                        if(in_array($datam->service,$service_ids)){
                            $discount=$datamaount;
                        }
                        
                    }
                    $prices1[] = $datamaount;
                  }
                  $datatotal = $datatotal + $datamaount;
                   }
                }
            }
            
            
       
            if($datatotal > 0) 
            {
                $datamain[$key]->price = $datatotal;
            }
        }
        
         
  
       
            $maxPrice = 0;
            $maxPrice_tb = 0;

            if($check_carwash_booked == 0)
            {
               
            $maxPrice_tb = $datamain->where('category_id', 1)->where('service',1)->max('price');
           
            $maxPriceItem = $datamain->where('category_id', 1)->where('service',1)->sortByDesc('price')->first();
           
            if($maxPriceItem && $maxPriceItem->is_selected == 1)
            {
            $maxPrice = $datamain->where('category_id', 1)->where('service',1)->max('price');
            }
            
            } 
            $sum = 0;
            if(!empty($prices))
            {
                $sum = array_sum($prices);
            }
            if(!empty($prices1))
            {
                $sum = array_sum($prices1);
            }
           
            $datamain = $datamain->map(function ($item) use ($max_price, $check_carwash_booked,$sum) {
                if ($item->category_id === 1 && $check_carwash_booked==0 && $item->service === 1) {
                    
                   // $item->price = $sum - $max_price;
                    // if($max_price == 0)
                    // {
                    //  $item->price = 0;   
                    // }
                    
                    if($item->price < 0)
                    {
                      $item->price = 0;  
                    }
                    
                }
                return $item;
            });
            $datamain = $datamain->sortBy('price')->values(); 
           
            
            $selected = 1;
            foreach($datamain as $prise)
            {
                if ($prise->category_id === 1 && $check_carwash_booked === 0 && $prise->service === 1 && $prise->is_selected == 0) {
                    $selected = 0;
                }
            }

            $tax_amount = 0;
            $grandtotal = 0;
            $tax_per = 0;
            
            if($total_price > 0)
            {
                
                if($selected == 0)
                {
                  $total_price = $total_price;  
                }
                else
                {
                    $total_price = $total_price - $max_price;  
                }
                
                $tax_per = SettingsModel::find(1)->tax_percentage??0;
                $inspection_charge = SettingsModel::find(1)->service_price??0;
                $tax_amount = 0;
                if(!empty($tax_per))
                {
                    $tax_amount = ($total_price * $tax_per)/100;
                }
                $grandtotal = $tax_amount + $total_price;
            }
        
    
        $odata = convert_all_elements_to_string($datamain);
        $status = (string) 1;
        $message = trans('validation.data_fetched_successfully');
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => $errors,
            'discount'=>$discount,
            'total_price' => (string) $total_price,
            'tax_per' => (string) $tax_per,
            'tax_amount' => (string) number_format($tax_amount, 2, '.', ''),
            'grand_total' => (string) number_format($grandtotal, 2, '.', ''),
            'oData' => $odata,
        ], 200);
    }

    public function pricing_checkout(Request $request)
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
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
        } else {
        $category = $request->category_id;
        $search = $request->search;

        $user_id = $this->validateAccesToken($request->access_token);

        $previouse_bookings = Booking::with('service_category_data','service_list.service_data','service_list','ninja_data',
        'vehicle_list.vehicle_data','vehicle_list.vehicle_data.manufacturer',
        'vehicle_list.vehicle_data.model','vehicle_list.vehicle_data.city_data','brand_data','recovery_data')->where('user_id',$user_id)->orderBy('id','desc')->first();
        $pakage_id = SubscriptionPurchased::with('count_data')->orderBy('id','desc')->where('user_id',$user_id)->first()->id??0;
        $check_carwash_booked =1;
        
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
         
            
            $service_ids = explode(",",$request->service_id);
            $vehicle_ids = explode(",",$request->vehicle_id);
            //$datamain = $datamain->limit(1);
        }
       
        $datamain = $datamain->get();
        
        

        $total_price = 0;
        $applid_vehicle = 0;
        $max_price = '0';
        $prices = [];
        $discount='0';
        foreach ($datamain as $key => $value) {
           $applid_vehicle = 1;
           $pricingid = Pricing::where('service',$value->service)->first()->id??0;
           //$datamain[$key]->price = $value->price_data[0]->amount??0;
           $dataprice = PriceList::where('pricing_id',$pricingid)->orderBy('amount','asc')->first()->amount??0;

          //  $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                // ->where('main_category',$value->category_id)->where('service_id',$value->service)->first();
                $datacount=0;
                 if($datacount)
                 {
                     $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                      
                    if($avaialable_count > 0)
                    {
                        
                        if($applid_vehicle <= $avaialable_count)
                        {
                           // $discount=$dataprice;
                        $dataprice = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        }
                        $datamain[$key]->package_applied = 1;
                    }
                 }
                
                 if($check_carwash_booked==0 && $value->category_id == 1 && $value->service == 1)
                 {
                    
                    if($dataprice > $max_price)
                    {
                        $max_price = $dataprice;
                        if(in_array($value->service,$service_ids)){
                            $discount=$dataprice;
                        }
                    }
                    $prices[] = $dataprice;
                 }
                 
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
        $applid_vehicle = 0;
        $prices = [];
        
        foreach($price_calcualte as $value)
        {   
            $applid_vehicle = 1;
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


                //  $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                 //->where('main_category',$value->category_id)->where('service_id',$value->service)->first();
                 $datacount=0;
                 if($datacount)
                 {
                    $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                    if($avaialable_count > 0)
                    {
                        if($applid_vehicle <= $avaialable_count)
                        {
                          //  $discount= $discount+$datamaount;
                        $datamaount = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        
                        }
                        
                        $datamain[$key]->package_applied = 1;
                    }
                 } 
                 if($check_carwash_booked==0 && $value->category_id == 1 && $value->service == 1)
                 {
                    
                    if($datamaount > $max_price)
                    {
                        $max_price = $datamaount;
                        if(in_array($value->service,$service_ids)){
                            $discount=$datamaount;
                        }
                    }
                    $prices[] = $datamaount;
                 }
                 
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
      
       
       
        
        $applid_vehicle = 0;
        
        
        foreach($datamain as $key => $datam)
        { 
            $applid_vehicle = 1;
            $datatotal = 0;
            $datamain[$key]->package_applied = 0;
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
                
                
                $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                 ->where('main_category',$datam->category_id)->where('service_id',$datam->service)->first();
                 
                
                 if($datacount)
                 {
                    $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                    if($avaialable_count > 0)
                    {
                        if($applid_vehicle <= $avaialable_count)
                        {
                       // $discount= $discount+$datamaount;
                        $datamaount = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        }
                        $datamain[$key]->package_applied = 1;
                    }
                 }
                 if($check_carwash_booked==0 && $datam->category_id == 1 && $datam->service == 1)
                 {
                   

                    if($datamaount > $max_price)
                    { 
                        $max_price = $datamaount;
                        if(in_array($datam->service,$service_ids)){
                            $discount=$datamaount;
                        }
                    }
                   $prices1[] = $datamaount;
                 }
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


                 

                  $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                 ->where('main_category',$datam->category_id)->where('service_id',$datam->service)->first();
                  
                 if($datacount)
                 { 
                     
                     $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                     if($avaialable_count > 0)
                     {
                     
                        if($applid_vehicle <= $avaialable_count)
                        {
                        //$discount= $discount+$datamaount;
                        $datamaount = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        $datamain[$key]->price = $datamaount;
                        }
                        $datamain[$key]->package_applied = 1;
                    }
                  }
                  if($check_carwash_booked==0 && $datam->category_id == 1 && $datam->service == 1)
                  {
                    if($datamaount > $max_price)
                    {
                        $max_price = $datamaount;
                        if(in_array($datam->service,$service_ids)){
                            $discount=$datamaount;
                        }
                    }
                    $prices1[] = $datamaount;
                  }
                  $datatotal = $datatotal + $datamaount;
                   }
                }
            }
            
            
       
            if($datatotal > 0) 
            {
                $datamain[$key]->price = $datatotal;
            }
        }
        
         
  
       
            $maxPrice = 0;
            $maxPrice_tb = 0;

            if($check_carwash_booked == 0)
            {
               
            $maxPrice_tb = $datamain->where('category_id', 1)->where('service',1)->max('price');
           
            $maxPriceItem = $datamain->where('category_id', 1)->where('service',1)->sortByDesc('price')->first();
           
            if($maxPriceItem && $maxPriceItem->is_selected == 1)
            {
            $maxPrice = $datamain->where('category_id', 1)->where('service',1)->max('price');
            }
            
            } 
            $sum = 0;
            if(!empty($prices))
            {
                $sum = array_sum($prices);
            }
            if(!empty($prices1))
            {
                $sum = array_sum($prices1);
            }
           
            $datamain = $datamain->map(function ($item) use ($max_price, $check_carwash_booked,$sum) {
                if ($item->category_id === 1 && $check_carwash_booked==0 && $item->service === 1) {
                    
                    $item->price = $sum - $max_price;
                    if($max_price == 0)
                    {
                     $item->price = 0;   
                    }
                    
                    if($item->price < 0)
                    {
                      $item->price = 0;  
                    }
                    
                }
                return $item;
            });
            $datamain = $datamain->sortBy('price')->values(); 
            
            $selected = 1;
            foreach($datamain as $prise)
            {
                if ($prise->category_id === 1 && $check_carwash_booked === 0 && $prise->service === 1 && $prise->is_selected == 0) {
                    $selected = 0;
                }
            }

            $tax_amount = 0;
            $grandtotal = 0;
            $tax_per = 0;
            
            if($total_price > 0)
            {
                
                if($selected == 0)
                {
                  $total_price = $total_price;  
                }
                else
                {
                    $total_price = $total_price - $max_price;  
                }
                
                $tax_per = SettingsModel::find(1)->tax_percentage??0;
                $inspection_charge = SettingsModel::find(1)->service_price??0;
                $tax_amount = 0;
                if(!empty($tax_per))
                {
                    $tax_amount = ($total_price * $tax_per)/100;
                }
                $grandtotal = $tax_amount + $total_price;
            }
        
    
        $odata = convert_all_elements_to_string($datamain);
        $status = (string) 1;
        $message = trans('validation.data_fetched_successfully');
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => $errors,
            'discount'=>$discount,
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
            'message' => trans('validation.data_fetched_successfully'),
            'errors' => [],
            'oData' => convert_all_elements_to_string($data),
        ], 200);
    }
    public function price_settings(Request $request)
    {
        $user_id = $this->validateAccesToken($request->access_token);

        $data = SettingsModel::select('tax_percentage','inspection_charge as service_price')->find(1);

        $datasub = SubscriptionPurchased::where('user_id',$user_id)->first();
                $data->subscription = (string) 0;
                $data->subscription_id = (string) 0;
                if($datasub)
                {
                    $data->subscription = (string) 1;
                    $data->subscription_id = (string) $datasub->id;
                }
        
        return response()->json([
            'status' => (string) 1,
            'message' => trans('validation.data_fetched_successfully'),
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
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
        } else {

        $data = Services::where(['services.deleted' => 0])
        ->where('active', 1)
        ->where('category_id', $request->category_id)
        ->orderBy('sort_order', 'asc')
        ->get();
        $status = (string) 1;
        $message = trans('validation.data_fetched_successfully');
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
            $message = trans('validation.data_fetched_successfully');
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
            $message = trans('validation.data_fetched_successfully');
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
            $message = trans('validation.data_fetched_successfully');
            $o_data = $page_data;
       
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => [],
            'oData' => convert_all_elements_to_string($o_data),
        ], 200);
    }
    public function getDiscountInfo(Request $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];

        $user_id = $this->validateAccesToken($request->access_token);
        if($user_id){
            $check_carwash_booked = 1;
        }
        $page_data = CarwashDiscountInfo::find(1)->toArray();
        $service_ids = explode(",",$request->service_id);

        $body_wash_service_id=1; // i put here 1 because in database its always one
           
            $message = trans('validation.data_fetched_successfully');
            $o_data = $page_data;

            if($check_carwash_booked==0 && $request->category_id==1 && in_array($body_wash_service_id,$service_ids)){
                $status = (string) 1;
            }
       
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
            $message = trans('validation.validation_error_occured');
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
                $message = trans('validation.successfully_submited');
                $errors = '';
            } else {
                $status = (string) 0;
                $message = trans('validation.something_went_wrong');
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

    public function apply_coupon(Request $request)
    {
        $odata = (object)[];
        $status = (string) 0;
        $message = "";
        $errors = (object)[];
        $validator = Validator::make(
            $request->all(),
            [
                'category_id' => 'required',
                //'service_id' => 'required',
                // 'make' => 'required',
                // 'model' => 'required',
            ]
        );
        $user_id = $this->validateAccesToken($request->access_token);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
        } else {
        $category = $request->category_id;
        $search = $request->search;
        
        $service_ids = explode(",",$request->service_id);
        $vehicle_ids = explode(",",$request->vehicle_id);
        
        $value_fetch = 1;
       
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
        
        
        $datamain = $datamain->get();
        $total_price = 0;
        $discount = 0;

        $pakage_id = SubscriptionPurchased::with('count_data')->orderBy('id','desc')->where('user_id',$user_id)->first()->id??0;
        $check_carwash_booked = 1;
        

        if(!empty($request->coupon_code))
        {
            $coupon = Coupons::where(['coupon_code' => $request->coupon_code, 'coupon_status' => 1])->where('start_date', '<=', date('Y-m-d'))->where('coupon_end_date', '>=', date('Y-m-d'))->first();
            if ($coupon) {
                $amount_type = $coupon->amount_type;
                $amount = $coupon->coupon_amount;
                $datacategory = CouponCategory::where('category_id', $request->category_id)->where('coupon_id',$coupon->coupon_id)->first();
                if(empty($datacategory))
                {
                    
                    $message = trans('validation.invalid_coupon_code');
                    $value_fetch = 0;
                    $status =  (string) 0;
                }
                else
                {
                    $check_count = CouponSubCategory::where('coupon_id',$coupon->coupon_id)->get()->count();
                    if($check_count > 0)
                    {
                        $grand_total_discount = 0;
                        $discount_total = 0;
                        foreach($datamain as $datam)
                        {
                            if(in_array($datam->service,$service_ids))
                            {
                            $sub_category = CouponSubCategory::where('coupon_id',$coupon->coupon_id)->where('sub_category_id',$datam->service)->first();
                            if($sub_category)
                            {
                                if(!empty($request->vehicle_id) && !empty($request->service_id))
                                {
                                
                                foreach($vehicle_ids as $vtype)
                                {
                                    $model = Vehicle::find($vtype)->model_id??0;
                                    $datavehicletype2 = VehicleModel::find($model)->type_id??0;
                                    $dataprice = PriceList::where('pricing_id',$datam->id);
                                    $dataprice = $dataprice->where('vehicle_type',$datavehicletype2)->first();
                                    $datamaount = $dataprice->amount??0;
                                    
                                    $discount = $datamaount - $amount;
                                    if ($amount_type == 1) {
                                    $discount = ($datamaount * $amount) / 100;
                                    }
                                    $grand_total_discount = $grand_total_discount + $discount;
                                }
                                
                                }
                                 
                            }
                            }
                            
                        }
                       

                        $discount = $grand_total_discount;
                        $amount_type = 2;

                        if($discount > 0)
                        {
                         $status = (string) 1;
                         $value_fetch = 0;
                         $message = trans('validation.success_your_promo_code_has_been_applied');
                        }
                        else
                        {
                            $message = trans('validation.invalid_coupon_code');
                            $value_fetch = 0;
                            $status =  (string) 0;
                        }
                        

                    }
                    else
                    {
                        $status = (string) 1;
                        $value_fetch = 0;
                        $discount = $amount;
                        $message = trans('validation.success_your_promo_code_has_been_applied');
                    }
                    
                    
                   
                    
                }
            }
            else
            {
                $discount = 0;
                $message = trans('validation.invalid_coupon_code');
                $value_fetch = 0;
                $status =  (string) 0;

            }
        }
        
        
        $total_price = 0;
        $applid_vehicle = 1;
        $max_price = 0;
        $selected = 1;
        foreach($datamain as $key => $datam)
        { 
            $applid_vehicle = 1;
            $datamain[$key]->is_selected = in_array($datam->service_data->id,$service_ids) ? '1' : '0';
            $datamain[$key]->package_applied = 0;
            $datatotal = 0;
            // if($datam->is_selected == 1)
            // {
              if(!empty($request->vehicle_id) && !empty($request->service_id))
              {
                foreach($vehicle_ids as $vtype)
               {
                $model = Vehicle::find($vtype)->model_id??0;
                $datavehicletype2 = VehicleModel::find($model)->type_id??0;
                $dataprice = PriceList::where('pricing_id',$datam->id);
                $dataprice = $dataprice->where('vehicle_type',$datavehicletype2)->first();
                $datamaount = $dataprice->amount??0;

                $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                ->where('main_category',$datam->category_id)->where('service_id',$datam->service)->first();
                if($datacount)
                {
                    $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                    if($avaialable_count > 0)
                    {
                        if($applid_vehicle <= $avaialable_count)
                        {
                        $datamaount = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        }
                        $datamain[$key]->package_applied = 1;
                    }
                }
                 if($check_carwash_booked == 0 && $datam->category_id == 1 && $datam->service == 1)
                  {
                    
                    if($datamaount > $max_price)
                    {
                        $max_price = $datamaount;
                    }
                    $prices[] = $datamaount;
                 }
                
                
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

                  $datacount = MembershipPurchasedCount::where('puchased_id',$pakage_id)
                 ->where('main_category',$datam->category_id)->where('service_id',$datam->service)->first();
                 if($datacount)
                 {
                    $avaialable_count = $datacount->free_count - $datacount->free_count_used;
                    if($avaialable_count > 0)
                    {
                        if($applid_vehicle <= $avaialable_count)
                        {
                        $datamaount = 0;
                        $applid_vehicle = $applid_vehicle + 1;
                        }
                        
                        $datamain[$key]->package_applied = 1;
                    }
                 }
                 if($check_carwash_booked == 0 && $datam->category_id == 1 && $datam->service == 1)
                  {
                    $item->price = $sum - $max_price;
                    if($datamaount > $max_price)
                    {
                        $max_price = $datamaount;
                    }
                    $prices[] = $datamaount;
                 }
                  $datatotal = $datatotal + $datamaount;
                   }
                }
            }
            
            
       
            if($datatotal > 0)
            {
                $datamain[$key]->price = $datatotal;
            }

            if($datamain[$key]->is_selected == 1)
            {
                    $total_price  = $total_price + $datatotal;
            }
            
            if($datam->category_id === 1 && $check_carwash_booked === 0 && $datam->service === 1 && $datam->is_selected == 0) {
                    $selected = 0;
            }
        }

        $datamain = $datamain->sortBy('price')->values(); 

        $maxPrice = 0;
        $maxPrice_tb = 0;

            if($check_carwash_booked == 0)
            {
            $maxPrice_tb = $datamain->where('category_id', 1)->where('service',1)->max('price');
            $maxPriceItem = $datamain->where('category_id', 1)->where('service',1)->sortByDesc('price')->first();
            $maxPriceItemId = $maxPriceItem ? $maxPriceItem->id : null;
            if($maxPriceItem && $maxPriceItem->is_selected == 1)
            {
            $maxPrice = $datamain->where('category_id', 1)->where('service',1)->max('price');
            }
            
            }
            
             $sum = 0;
            if(!empty($prices))
            {
                $sum = array_sum($prices);
            }
            $datamain = $datamain->map(function ($item) use ($max_price, $check_carwash_booked,$sum) {
                if ($item->category_id === 1 && $check_carwash_booked === 0 && $item->service === 1) {
                    $item->price = $sum - $max_price;
                    if($max_price == 0)
                    {
                     $item->price = 0;   
                    }
                    if($item->price < 0)
                    {
                      $item->price = 0;  
                    }
                }
                return $item;
            });



        $tax_amount = 0;
        $grandtotal = 0;
        $tax_per = 0;
        
        if($selected == 0)
        {
                  $total_price = $total_price;  
        }
        else
        {
                    $total_price = $total_price - $max_price;  
        }

        $total_price_after_discount = $total_price;

        if($total_price > 0)
        {
            
            $tax_per = SettingsModel::find(1)->tax_percentage??0;
            $inspection_charge = SettingsModel::find(1)->service_price??0;

            if($discount > 0)
            {
                $discount = $discount;
                if ($amount_type == 1) {
                    $discount = ($total_price * $amount) / 100;
                }
                $total_price_after_discount = $total_price - $discount;
            }
            $tax_amount = 0;
            if(!empty($tax_per))
            {
                $tax_amount = (($total_price - $discount)  * $tax_per)/100;
            }
            $grandtotal = $tax_amount + $total_price - $discount;
        }
        

        $odata = convert_all_elements_to_string($datamain);
        
        if($value_fetch == 1)
        {
            $status = (string) 1;
            $message = trans('validation.data_fetched_successfully');
        }
        
        
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => $errors,
            
            'total_price' => (string) $total_price,
            'total_price_after_discount' => (string) $total_price_after_discount,
            'tax_per' => (string) $tax_per,
            'discount' => (string) $discount,
            'tax_amount' => (string) number_format($tax_amount, 2, '.', ''),
            'grand_total' => (string) number_format($grandtotal, 2, '.', ''),
            'oData' => $odata,
        ], 200);
    }

    


    public function apply_coupon_old(Request $request)
    {
        $status = (string) 1;
        $message = "";
        $o_data = [];
        $errors = [];
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'coupon_code' => 'required',
        ]);

        if ($validator->fails()) {
            $status = (string) 0;
            $message = trans('validation.validation_error_occured');
            $errors = $validator->messages();
        } else {



            $user_id = $this->validateAccesToken($request->access_token);
            $coupon = Coupons::where(['coupon_code' => $request->coupon_code, 'coupon_status' => 1])->where('start_date', '<=', date('Y-m-d'))->where('coupon_end_date', '>=', date('Y-m-d'))->first();
            if ($coupon) {
                $o_data = $this->process_cart($user_id,'2');
                if ($o_data['cart_count'] == 0) {
                    $status = (string) 0;
                    $message = "No items in cart";
                    $errors = $validator->messages();
                    $o_data = [];
                } else if ($o_data['grand_total'] < $coupon->minimum_amount) {
                    $status = (string) 0;
                    $message = "Minimum order amount should be " . $coupon->minimum_amount;
                    $errors = $validator->messages();
                    $o_data = [];
                } else {
                    $applied_to = $coupon->applied_to;
                    $amount_type = $coupon->amount_type;
                    $amount = $coupon->coupon_amount;
                    $categories = CouponCategory::where('coupon_id', $coupon->coupon_id)->get()->toArray();
                    $categories = array_column($categories, 'category_id');
                    $discount = 0;
                    foreach ($o_data['cart_items'] as $key => $val) {
                        $det = $val['product_details'];
                        if ($applied_to == 1) {
                            if (in_array($val->product_details['category_id'], $categories)) {
                                $dis = $amount;
                                if ($amount_type == 1) {
                                    $dis = ($val->product_details['total_amount'] * $amount) / 100;
                                }
                                $det['coupon_discount'] = $dis;
                                $det['grand_total'] = $val->product_details['total_amount'] - $dis;
                                $discount += $dis;
                            } else {
                                $det['coupon_discount'] = 0;
                                $det['grand_total'] = $val->product_details['total_amount'];
                            }
                        } else {
                            $dis = $amount;
                            if ($amount_type == 1) {
                                $dis = ($val->product_details['total_amount'] * $amount) / 100;
                            }
                            $det['coupon_discount'] = 0;
                            $det['grand_total'] = $val->product_details['total_amount'];
                            $discount = $dis;
                        }
                        $o_data['cart_items'][$key]['product_details'] = $det;
                    }
                    $o_data['discount'] = number_format($discount, 2, '.', '');
                    $o_data['grand_total'] = number_format($o_data['grand_total'] - $discount, 2, '.', '');
                }
            } else {
                $o_data = null;
                $status = (string) 0;
                $message = "Invalid Coupon";
                $errors = $validator->messages();
            }
        }
        return response()->json(['status' => $status, 'message' => $message, 'errors' => $errors, 'oData' => $o_data]);
    }
    public function cancel_reasons(Request $request)
    {
        $lang = $request->header('lang');
        if($lang == 'en')
        {
            $odata = [['id'=>1, 'title'=>'No Show','reason'=>"Staff didn't come"],
            ['id'=>2, 'title'=>'Staff Arrived Late','reason'=>'Staff reached after the scheduled time'],
            ['id'=>3, 'title'=>'Reschedule', 'reason'=>'I would like to reschedule'],
            ['id'=>4, 'title'=>'Change Location','reason'=>'I would like to change service location']];
        }
        else
        {
            $odata = [['id'=>1, 'title'=>'No Show','reason'=>"Staff didn't come"],
            ['id'=>2, 'title'=>'Staff Arrived Late','reason'=>'Staff reached after the scheduled time'],
            ['id'=>3, 'title'=>'Reschedule', 'reason'=>'I would like to reschedule'],
            ['id'=>4, 'title'=>'Change Location','reason'=>'I would like to change service location']];
        }
        return response()->json([
            'status' => (string) 1,
            'message' => trans('validation.data_fetched_successfully'),
            'errors' => [],
            'oData' => convert_all_elements_to_string($odata),
        ], 200);
    }

    public function product_like_dislike(REQUEST $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'product_id' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $user_id = $this->validateAccesToken($request->access_token);
            $product_id = $request->product_id;
            $check_exist = ProductLikes::where(['product_id' => $product_id, 'user_id' => $user_id])->get();
            if ($check_exist->count() > 0) {
                ProductLikes::where(['product_id' => $product_id, 'user_id' => $user_id])->delete();
                $status = (string) 1;
                $message = "disliked";
            } else {
                $like = new ProductLikes();
                $like->product_id = $product_id;
                $like->user_id = $user_id;
                $like->created_at = gmdate('Y-m-d H:i:s');
                $like->save();
                if ($like->id > 0) {
                    $status = (string) 1;
                    $message = "liked";
                } else {
                    $message = "faild to like";
                }
            }
        }
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200);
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
         ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $input = $request->all();
            
                   
            $datamain = OrderModel::where('order_id',$request->id)->first();
            
           

            if ($request->hasFile('signature')) {
                
                $response = image_upload($request, config('global.vehicle_image_upload_dir'), 'signature');
                if ($response['status']) {
                    
                    $datamain->signature = $response['link'];
                }

            }
            
            $datamain->status = 5;
            $datamain->delivery_notes = $request->delivery_notes;
            
            $datamain->save();

            $user = User::where('id', $datamain->driver_id)->first();

            send_notification_to_user(
                $this->database,
                $user,
                [
                    'orderId' => $request->id,
                ],
                'status_change',
                time(),
                'Status Change',
                'Your order status has been changed to ' . order_status($datamain->status)
            );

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
                'Your order status has been changed to ' . order_status($datamain->status)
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
}