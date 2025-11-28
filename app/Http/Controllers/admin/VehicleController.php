<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\VehicleModel;
use App\Models\Manufacturer;
use App\Models\States;
use App\Models\CountryModel;
use App\Models\Cities;
use App\Models\VehicleType;
use App\Models\SkinColors;
use Validator;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $all = new Vehicle;
        if(!empty($request->customer))
        {
           $all = $all->where('user_id',$request->customer);
        }
        
        $all = $all->get();
        
        $customer_id = $request->customer;
		return view('admin.vehicle.list',compact('all','customer_id'));
	}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $page_heading = "Add New Vehicle";
        $manufacturer = Manufacturer::get();
        $types = VehicleType::get();
        $colors = SkinColors::where(['deleted' => 0])->get();
        $datamain = "";
        $model = VehicleModel::get();
        
        $customer_id = $request->customer;
        $states = [];
        $cities = [];
        
        $countries  = CountryModel::orderBy('name','asc')->get();
        return view('admin.vehicle.create',compact('page_heading','colors','types','datamain','countries','cities','states','manufacturer','model','customer_id'));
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
           // 'chassis_number' => 'required',
            'plate_number' => 'required',
            'manufacturer' => 'required',
            'model' => 'required',
            'year' => 'required',
        ]);
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $dir = config('global.upload_path') . "/" . config('global.vehicle_image_upload_dir');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->move($dir, $file_name);
                
            }else{
                $file_name = "";
            }
         
            Vehicle::create([
                //'name' => $request->name,
                'type_id' => $request->type_id,
                'color_id' => $request->color_id,
               // 'chassis_number' => $request->chassis_number,
                'plate_number' => $request->plate_number,
                'plate_code' => $request->plate_code,
                'manufacturer_id' => $request->manufacturer,
                'model_id' => $request->model,
                'country_id' => $request->country_id,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'year' => $request->year,
                'user_id' => $request->customer_id,
                'image' => $file_name
            ]);
            $status = "1";
            $message = "Vehicle added successfully";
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
        $vehicle = Vehicle::find($id);
        $states = States::where('country_id',$vehicle->country_id)->get();
        $cities = Cities::where('state_id',$vehicle->state_id)->get();
        $countries  = CountryModel::orderBy('name','asc')->get();
        $page_heading = "Edit Vehicle";
        $manufacturer = Manufacturer::get();
        $model = VehicleModel::where('manufacturer_id',$vehicle->manufacturer_id)->where('status',1)->get();
        $types = VehicleType::get();
        $colors = SkinColors::where(['deleted' => 0])->get();
        
        return view('admin.vehicle.edit',compact('vehicle','colors','page_heading','manufacturer','model','types','countries','states','cities'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            //'chassis_number' => 'required',
            'plate_number' => 'required',
            'manufacturer' => 'required',
            'model' => 'required',
            'year' => 'required',
        ]);
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $dir = config('global.upload_path') . "/" . config('global.vehicle_image_upload_dir');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->move($dir, $file_name);
                
            }else{
                
                $file_name = "";
            }
            $updateData = [
                //'name' => $request->name,
                'type_id' => $request->type_id,
               // 'chassis_number' => $request->chassis_number,
                'color_id' => $request->color_id,
                'plate_number' => $request->plate_number,
                'plate_code' => $request->plate_code,
                'manufacturer_id' => $request->manufacturer,
                'model_id' => $request->model,
                'country_id' => $request->country_id,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'year' => $request->year,
                'user_id' => $request->customer_id,
            ];
            if ($file_name !== "") {
                $updateData['image'] = $file_name;
            }
            Vehicle::whereId($request->id)->update($updateData);
          
          
            $status = "1";
            $message = "Vehicle updated successfully";
        }
        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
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
        $vehicle = Vehicle::whereId($id)->first();
        if($vehicle != null){
            $vehicle->delete();
            $status = "1";
            $message = "Vehicle deleted successfully";
        }
        else{
            $status = "0";
            $message = "Vehicle not found";
        }
        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);
    }
    function getmodel(Request $request){
        $makeid = $request->make??0;
         $datamain = VehicleModel::where('manufacturer_id',$makeid)->where('status',1)->get()->toArray();
         if(empty($datamain)){
            $datamain = VehicleModel::where('status',1)->get()->toArray();
         }
       
        
            if(count($datamain)==0)
            { $data ="0"; }
            echo  json_encode($datamain);
             }
}
