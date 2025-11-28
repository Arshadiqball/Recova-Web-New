<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RtaPolygonModel;
use App\Models\RatPolygonPrices;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use DB;
class RtaPolygonController extends Controller
{
    //
    public function index(){
        $page_heading = "RTA Coordinates";
        return view('admin.rta.list', compact('page_heading'));
    }

    public function create($id = null){
        $page_heading              = "RTA Coordiates";
        $title           = "";
        $fee               = "";
        $status                    = "";
        $type ='';
        $polygon_coordinates = [];
        $prices = [];
        if($id != null){
            $rate                      = RtaPolygonModel::with(['prices'])->find($id);
            $fee           = $rate->fee;
            $title               = $rate->title;
            $status                    = $rate->status;
            $type          = $rate->type;
            $polygon_coordinates = json_decode($rate->polygon_coordinates);
            $polygon_coordinates =$rate->polygon_coordinates;
            $prices_list = $rate->prices;
            foreach($prices_list as $d=>$k){
                $prices[$k->day][] = $k->toArray();
            }
            //printr($prices); exit;
            $page_heading              = "Edit ";
        }
        return view('admin.rta.create', compact('page_heading','id', 'title', 'fee',  'status','polygon_coordinates','type','prices'));
    }

    public function store(Request $request){
        $rateID  = $request->input('id');
        $validator = Validator::make($request->all(), [
            'polygon_coordinates' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'errors'  => $validator->errors(),
                'message' => 'Please fix the form errors.',
            ], 422);
        }
        try {
            if(!empty($rateID)){
                $rate    = RtaPolygonModel::find($rateID);
            } else {
                $rate    = new RtaPolygonModel();
                $rate->created_at = gmdate('Y-m-d H:i:s');
            }
            $rate->title        = $request->input('title');
            $rate->fee            = $request->input('multiplied_value')??0;
            $rate->status              = $request->input('status');
            $rate->type              = $request->input('type');
            $rate->polygon_coordinates    = $request->polygon_coordinates;
            
            $coordinates = json_decode($request->polygon_coordinates);

            // Ensure the first and last coordinates are the same to close the polygon
            if ($coordinates[0] !== end($coordinates)) {
                $coordinates[] = $coordinates[0]; // Close the polygon by adding the first coordinate at the end
            }
            
            $polygon_wkt = 'POLYGON((' . implode(', ', array_map(function ($coords) {
                return "{$coords[0]} {$coords[1]}";
            }, $coordinates)) . '))';
            
            $rate->polygon_coordinates_enc = DB::raw("ST_GeomFromText('$polygon_wkt')");
            
            
            $rate->updated_at = gmdate('Y-m-d H:i:s');
            $rate->save();
            RatPolygonPrices::where(['rat_polygon_id'=>$rate->id])->delete();
            if($request->prices){
                if(isset($request->prices['sun']['time_from'])){
                    foreach($request->prices['sun']['time_from'] as $key => $value){
                        $new = new RatPolygonPrices();
                        $new->rat_polygon_id = $rate->id;
                        $new->time_from = $value;
                        $new->day = 'sun';
                        $new->time_to = $request->prices['sun']['time_to'][$key];
                        $new->price = $request->prices['sun']['charge'][$key];
                        $new->save();
                        
                    }
                }
                if(isset($request->prices['mon']['time_from'])){
                    foreach($request->prices['mon']['time_from'] as $key => $value){
                        $new = new RatPolygonPrices();
                        $new->rat_polygon_id = $rate->id;
                        $new->time_from = $value;
                        $new->day = 'mon';
                        $new->time_to = $request->prices['mon']['time_to'][$key];
                        $new->price = $request->prices['mon']['charge'][$key];
                        $new->save();
                        
                    }
                }
                if(isset($request->prices['tue']['time_from'])){
                    foreach($request->prices['tue']['time_from'] as $key => $value){
                        $new = new RatPolygonPrices();
                        $new->rat_polygon_id = $rate->id;
                        $new->time_from = $value;
                        $new->day = 'tue';
                        $new->time_to = $request->prices['tue']['time_to'][$key];
                        $new->price = $request->prices['tue']['charge'][$key];
                        $new->save();
                        
                    }
                }
                if(isset($request->prices['wed']['time_from'])){
                    foreach($request->prices['wed']['time_from'] as $key => $value){
                        $new = new RatPolygonPrices();
                        $new->rat_polygon_id = $rate->id;
                        $new->time_from = $value;
                        $new->day = 'wed';
                        $new->time_to = $request->prices['wed']['time_to'][$key];
                        $new->price = $request->prices['wed']['charge'][$key];
                        $new->save();
                        
                    }
                }
                if(isset($request->prices['thu']['time_from'])){
                    foreach($request->prices['thu']['time_from'] as $key => $value){
                        $new = new RatPolygonPrices();
                        $new->rat_polygon_id = $rate->id;
                        $new->time_from = $value;
                        $new->day = 'thu';
                        $new->time_to = $request->prices['thu']['time_to'][$key];
                        $new->price = $request->prices['thu']['charge'][$key];
                        $new->save();
                        
                    }
                }
                if(isset($request->prices['fri']['time_from'])){
                    foreach($request->prices['fri']['time_from'] as $key => $value){
                        $new = new RatPolygonPrices();
                        $new->rat_polygon_id = $rate->id;
                        $new->day = 'fri';
                        $new->time_from = $value;
                        $new->time_to = $request->prices['fri']['time_to'][$key];
                        $new->price = $request->prices['fri']['charge'][$key];
                        $new->save();
                        
                    }
                }
                if(isset($request->prices['sat']['time_from'])){
                    foreach($request->prices['sat']['time_from'] as $key => $value){
                        $new = new RatPolygonPrices();
                        $new->rat_polygon_id = $rate->id;
                        $new->time_from = $value;
                        $new->day = 'sat';
                        $new->time_to = $request->prices['sat']['time_to'][$key];
                        $new->price = $request->prices['sat']['charge'][$key];
                        $new->save();
                        
                    }
                }
            }
            $message = "New  Data created successfully.";
            if(!empty($rateID)){
                $message = "Data updated successfully.";
            }
            return response()->json(['status' => "success", "message" => $message], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => "error", "message" => "Something went wrong. Please try again later.".$e->getMessage()], 500);
        }

    }

    public function list(Request $request){
        $query = RtaPolygonModel::query();
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('title', 'LIKE', "%$search%");
        }
        $query->orderBy('id','desc');
        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('status_html', function($row) {
                return '<div class="form-check form-switch">
                                            <input class="form-check-input rates-status" data-id="'.$row->id.'" type="checkbox" role="switch" id="SwitchCheck1" '.($row->status?'checked':'').'>
                                            <label class="form-check-label" for="SwitchCheck1">Active</label>
                                        </div>';
            })
            ->editColumn('type',function($row){
                return ($row->type=='salik')?'Toll':$row->type;
            })
            ->addColumn('action', function($row) {
                $delete_button = "<li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('admin.rta_polygon_map.destroy', $row->id)."' data-id='" . $row->id . "'>
                            <i class='ri-delete-bin-5-fill fs-16'></i>
                        </a>
                    </li>";
                if($row->id==45){
                    $delete_button = '';
                }
                return "
                <ul class='list-inline hstack gap-2 mb-0'>

                    <li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                        <a href='" . route('admin.rta_polygon_map.edit', $row->id) . "' class='text-primary d-inline-block'>
                            <i class='ri-pencil-fill fs-16'></i>
                        </a>
                    </li>
                    $delete_button
                </ul>
            ";
            })
            ->rawColumns(['status_html', 'action']) // Allow HTML in these columns
            ->toJson();
    }

    public function destroy($id){
        $response['status']  = "error";
        $response['message'] = "Something went wrong. Please try again.";
        try {
            $rate = RtaPolygonModel::find($id);
            $rate->delete();
            $response['status'] = "success";
            $response['message'] = "Data  deleted successfully.";
            return response()->json($response, 200);

        }catch(Exception $e){
            $response['message'] = $e->getMessage();
            return response()->json($response, 200);
        }
    }

    public function changeStatus(Request $request){
        $response['status']  = "error";
        $response['message'] = "Something went wrong. Please try again.";
        try {
            $rate          = RtaPolygonModel::find($request->id);
            $rate->status  = (integer)$request->status;
            $rate->save();
            $response['status']   = "success";
            $response['message']  = "status Changed successfully.";
            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Data not found'], 404);
        }catch(Exception $e){
            $response['message']  = $e->getMessage();
            return response()->json($response, $e->getCode());
        }
    }
}
