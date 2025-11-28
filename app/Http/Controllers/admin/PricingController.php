<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Services;
use App\Models\Categories;
use App\Models\Manufacturer;
use App\Models\VehicleModel;
use App\Models\Pricing;
use App\Models\VehicleType;
use App\Models\PriceList;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;

class PricingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!check_permission('pricing', 'View')) {
            abort(404);
        }
        $page_heading = "Pricing";
        $datamain = Pricing::orderBy('id', 'desc')
        ->get();

        return view('admin.pricing.list', compact('page_heading', 'datamain'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!check_permission('services', 'Create')) {
            abort(404);
        }
        $page_heading = "Pricing";
        $mode = "create";
        $id = "";
        $sort_order = "";
        $category_id = "";
        $make = "";
        $model = []; 
        $categories = Categories::where(['deleted' => 0])->whereNotIn('id', [3, 4])->orderBy('sort_order', 'asc')->get();
        $datamake = Manufacturer::get();
        $types = VehicleType::orderBy('id','asc')->get();
        $services = [];
        $price_list = [];
        return view("admin.pricing.create", compact('page_heading','price_list', 'model','types','services','make','mode', 'id','sort_order','categories','category_id','datamake'));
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
        

        $rules = [
            'category_id' => 'required',
        ];
        

        $validator = Validator::make(
            $request->all(),
            $rules,
            [
                'category_id.required' => 'category_id is required',
            ]
        );
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            foreach ($validator->messages()->toArray() as $key => $row) {
                $errors[0][$key] = $row[0];
            }
           
        }  else {
            $input = $request->all();

            $check = Pricing::where(['category_id'=>$request->category_id,
            'service'=>$request->service,'make'=>$request->make,'model'=>$request->model])->where('id','!=',$request->id)->get()->count();
            if($check == 0)
            {

               

            $ins = [
                'category_id' => $request->category_id,
                'service' => $request->service,
                'make' => $request->make??0,
                'model' => $request->model??0,
                'price' => 0,
                'updated_at' => gmdate('Y-m-d H:i:s'),
            ];

           

           
            

           
            
            if ($request->id != "") {
                $services = Pricing::find($request->id);
                $services->update($ins);
                $insid = $request->id;
                $status = "1";
                $message = "Pricing updated succesfully";
            } else {
                $ins['created_at'] = gmdate('Y-m-d H:i:s');
                $inid = Pricing::create($ins);

                $insid = $inid->id;
                $status = "1";
                $message = "Pricing added successfully";
            }


            $types = VehicleType::orderBy('id','asc')->get();
            $pricing = $request->prices;

            PriceList::where('pricing_id',$insid)->delete();
            foreach ($types as $key => $value) {
               $datains = new PriceList;
               $datains->pricing_id  = $insid;
               $datains->amount  = $pricing[$key];
               $datains->vehicle_type  = $value->id;
               $datains->save();
            }
            }
            else
            {
                     $errors[0]['category_id'] = 'Pricing already added';
                   
                     $status = "0";
                     $message = "Validation error occured";
                     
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
       
        $datamain = Pricing::find($id);
        if ($datamain) {
            $page_heading = "Pricing ";
            $mode = "edit";
            $id = $datamain->id;
            $sort_order = $datamain->sort_order;
            $category_id = $datamain->category_id;
            $price = $datamain->price;
            $service_id = $datamain->service;
            $make = $datamain->make;
            $modal = $datamain->model;
            
            $categories = Categories::where(['deleted' => 0])->orderBy('sort_order', 'asc')->get();
            $datamake = Manufacturer::get();
            $services = Services::where('category_id',$datamain->category_id)->get();
            $model = VehicleModel::where('manufacturer_id',$datamain->make)->get();
            $types = VehicleType::orderBy('id','asc')->get();
            $price_list = PriceList::orderBy('vehicle_type','asc')->where('pricing_id',$id)->get();

           
            return view("admin.pricing.create", compact('page_heading','price_list','types','services','modal','service_id','model','datamake','make','price','categories','category_id', 'datamain','sort_order', 'mode', 'id'));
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
    public function destroy($id)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $category = Pricing::find($id);
        if ($category) {
            $category->delete();
            $status = "1";
            $message = "Pricing removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);

    }
    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";
        if (Services::where('id', $request->id)->update(['active' => $request->status])) {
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
    function getservices(Request $request){
        $cat_id = $request->cat_id??0;
        $datamain = Services::select('name','id')->where(['services.deleted' => 0,'category_id'=>$cat_id])
        ->orderBy('name', 'asc')
        ->get()->toArray();
        
            if(count($datamain)==0)
            { $data ="0"; }
            echo  json_encode($datamain);
             }
    function getModel(Request $request){
                $make_id = $request->make??0;
                $datamain = VehicleModel::select('model as name','id')->where(['status' => 1,'manufacturer_id'=>$make_id])
                ->orderBy('name', 'asc')
                ->get()->toArray();
                
                    if(count($datamain)==0)
                    { $data ="0"; }
                    echo  json_encode($datamain);
     }
             
}
