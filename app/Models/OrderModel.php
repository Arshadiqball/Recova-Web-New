<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;
class OrderModel extends Model
{
    protected $table = "orders";
    protected $primaryKey = "order_id";
    protected $guarded = [];
    public $appends = ['payment_mode_text','status_text','payment_method_text'];
 

    public function getStartingImageAttribute($value)
{
    if (!$value) {
        return [];
    }

    // If it's JSON (array of images)
    if (is_array(json_decode($value, true))) {
        $images = json_decode($value, true);
        return array_map(function ($img) {
            return get_uploaded_image_url($img, 'vehicle_image_upload_dir');
        }, $images);
    }

    // Otherwise single string (backward compatibility)
    return [get_uploaded_image_url($value, 'vehicle_image_upload_dir')];
}

    public function getSignatureAttribute($value)
    {
        if($value)
        {
         return get_uploaded_image_url($value,'vehicle_image_upload_dir');
           // return asset($value);
        }
        else
        {
            return '';
        }
    }


 public function getCompletedImageAttribute($value)
{
    if (!$value) {
        return [];
    }

    // If it's JSON (array of images)
    if (is_array(json_decode($value, true))) {
        $images = json_decode($value, true);
        return array_map(function ($img) {
            return get_uploaded_image_url($img, 'vehicle_image_upload_dir');
        }, $images);
    }

    // Otherwise single string (backward compatibility)
    return [get_uploaded_image_url($value, 'vehicle_image_upload_dir')];
}
    

    protected function getPaymentModeTextAttribute($value)
    {
        $modes=[0=>'Not Paid',1=>'Paid',3=>'Paid'];
        $data = isset($modes[$this->payment_mode])?$modes[$this->payment_mode]:'not paid';
        return $data;
    }

    protected function getPaymentMethodTextAttribute($value)
    {
        $modes=[1=>'Card',2=>'Apple',3=>'Cash'];
        $data = isset($modes[$this->payment_type])?$modes[$this->payment_type]:'not paid';
        return $data;
    }
    protected function getStatusTextAttribute($value)
    {
        $modes=[0=>'Pending',1=>'Accepted',2=>'Processing',3=>'Completed',4=>'Canceled',5=>'Delivered'];
        $data = isset($modes[$this->status])?$modes[$this->status]:'Pending';
        return $data;
    }
  public function products(){
    return $this->hasMany(OrderProductsModel::class, 'order_id', 'order_id');
  
   }
   public function customer(){
    return $this->hasOne(User::class, 'id', 'user_id');
   }
   public function driver(){
    return $this->hasOne(User::class, 'id', 'driver_id');
   }
   public function store(){
    return $this->hasOne(User::class, 'id', 'store_id');
   }
   public function deligate(){
    return $this->hasOne(DeligateModel::class, 'id', 'request_deligate');
   }
   static function tickets($order_id){
    return DB::table('tickets')->where('order_id',$order_id)->get();
   }
   public static function order_list($vendor_id){

    $list=OrderModel::select('order_products.*','orders.*','user_address.address','user_address.phone',DB::raw("CONCAT(res_users.first_name,' ',res_users.last_name) as customer_name"))->join('order_products','order_products.order_id','=','orders.order_id')
              ->join('res_users','res_users.id','=','orders.user_id')
              ->leftjoin('user_address','user_address.user_id','=','orders.user_id')
              ->orderBy('orders.order_id','desc')
              ->distinct('orders.order_id')
               ->where('vendor_id',$vendor_id)->paginate(10);
               if($list->total()){     
                foreach($list->items() as $key=>$row){
               
                    $list->items()[$key]->tickets=OrderModel::tickets($row->id);
                    $list->items()[$key]->product_name=OrderProductsModel::product_name($row->product_id,$row->product_type);
                    $list->items()[$key]->vendor_total = DB::table('order_products')->where('vendor_id',$vendor_id)->where('order_id',$row->order_id)->sum('total');
                    
                }
              }
      return $list;
   }
   public static function order_details($vendor_id,$order_id){

    $list=OrderModel::select('order_products.*','orders.*','user_address.address','user_address.phone',DB::raw("CONCAT(res_users.first_name,' ',res_users.last_name) as customer_name"))->join('order_products','order_products.order_id','=','orders.order_id')
              ->join('res_users','res_users.id','=','orders.user_id')
              ->leftjoin('user_address','user_address.user_id','=','orders.user_id')
              ->where('orders.order_id',$order_id)
              ->distinct('orders.order_id')
               ->where('vendor_id',$vendor_id)->paginate(10);
               if($list->total()){     
                foreach($list->items() as $key=>$row){
                    $filter = ['order_id'=>$order_id,'order_products.vendor_id'=>$vendor_id];
                    $list->items()[$key]->tickets=OrderModel::tickets($row->id);
                    $list->items()[$key]->vendor_total = DB::table('order_products')->where('vendor_id',$vendor_id)->where('order_id',$row->order_id)->sum('total');
                   
                    $order_products = OrderProductsModel::product_details($filter);
                    $order_events = OrderProductsModel::events_details($filter);
                    $order_services = OrderProductsModel::services_details($filter);
                    $order_packages = OrderProductsModel::packages_details($filter);
                    $list->items()[$key]->products = process_product_data($order_products);
                    $list->items()[$key]->events = process_events_data($order_events);
                    $list->items()[$key]->services = process_service_data($order_services);
                    $list->items()[$key]->packages = process_package_data($order_packages);

                    
                }
              }
      return $list;
   }
   public static function order_details_email($order_id){

    $list=OrderModel::select('order_products.*','orders.*','user_address.address','user_address.phone',DB::raw("CONCAT(res_users.first_name,' ',res_users.last_name) as customer_name"),'res_users.firebase_user_key','res_users.fcm_token')->join('order_products','order_products.order_id','=','orders.order_id')
              ->join('res_users','res_users.id','=','orders.user_id')
              ->leftjoin('user_address','user_address.id','=','orders.address_id')
              ->where('orders.order_id',$order_id)
              ->distinct('orders.order_id')
               ->paginate(10);
               if($list->total()){     
                foreach($list->items() as $key=>$row){
                    $filter = ['order_id'=>$order_id];
                    $list->items()[$key]->tickets=OrderModel::tickets($row->id);
                    $list->items()[$key]->vendor_total = DB::table('order_products')->where('order_id',$row->order_id)->sum('total');
                   
                    $order_products = OrderProductsModel::product_details($filter);
                    $order_events = OrderProductsModel::events_details($filter);
                    $order_services = OrderProductsModel::services_details($filter);
                    $order_packages = OrderProductsModel::packages_details($filter);
                    $list->items()[$key]->products = process_product_data($order_products);
                    $list->items()[$key]->events = process_events_data($order_events);
                    $list->items()[$key]->services = process_service_data($order_services);
                    $list->items()[$key]->packages = process_package_data($order_packages);

                    
                }
              }
      return $list;
   }
   public static function get_orders($filter=[]){
        $data = DB::table('orders')
                ->orderBy('orders.order_id','desc')
                ->select('orders.*');
                if(!empty($filter['user_id']))
                {
                 $data->where('orders.user_id',$filter['user_id']);
                }
                if(!empty($filter['status']))
                {
                 $data->where('orders.status',$filter['status']);
                }
                if(!empty($filter['type']))
                {
                  $data->whereIn('orders.oder_type',$filter['type']); 
                }
        return $data;
    }
    public static function get_order_details($filter=[]){
        $data = DB::table('orders')
                ->select('orders.*');
                if(!empty($filter['user_id']))
                {
                 $data->where('orders.user_id',$filter['user_id']);
                }
                if(!empty($filter['order_id']))
                {
                 $data->where('orders.order_id',$filter['order_id']);
                }

        return $data;
    }
   public function order()
{
    return $this->hasMany(OrderProductsModel::class, 'order_id', 'order_id');
}

public function user_adress()
{
    return $this->belongsTo(UserAdress::class, 'address_id', 'id');
}

public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}

public function rating()
{
    return $this->hasOne(Rating::class, 'order_id','order_id')
                ->where('title', 'Overall review')
                ->where('type', 2)
                ->latest(); // optional: gets the latest by default timestamps
}


}
