<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Maidpricing;
use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;

class MaidPricingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!check_permission('services', 'View')) {
            abort(404);
        }
        $page_heading = "Maid Pricing";
        $datamain = Maidpricing::
        orderBy('hour', 'asc')
        ->get();
        

        return view('admin.maid_pricing.list', compact('page_heading', 'datamain'));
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
        $page_heading = "Maid Pricing";
        $mode = "create";
        $id = "";
        $sort_order = "";
        $category_id = "";
        $categories = Categories::where(['deleted' => 0])->orderBy('sort_order', 'asc')->get();
        return view("admin.maid_pricing.create", compact('page_heading', 'mode', 'id','sort_order','categories','category_id'));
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
            'price' => 'required',
            
        ];
        

        $validator = Validator::make(
            $request->all(),
            $rules,
            [
                'price.required' => 'Price is required',
            ]
        );
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            foreach ($validator->messages()->toArray() as $key => $row) {
                $errors[0][$key] = $row[0];
            }
        }  else {

            $check = Maidpricing::where('hour',$request->hour)->where('id','!=',$request->id)->get()->count();
            if($check == 0)
            {
            $input = $request->all();

            
            $ins = [
                'hour' => $request->hour,
                'price' => $request->price,
                'updated_at' => gmdate('Y-m-d H:i:s'),
            ];

            

            
            if ($request->id != "") {
                $services = Maidpricing::find($request->id);
                //$ins['slug'] = Str::slug($request->name);

                $services->update($ins);
                $status = "1";
                $message = "Maid Pricing updated succesfully";
            } else {
                $ins['created_at'] = gmdate('Y-m-d H:i:s');
                Maidpricing::create($ins);
                $status = "1";
                $message = "Maid Pricing added successfully";
            }
        }
        else
        {
            $status = 0;
            $message = "Already added";
            $errors[0]['hour'] = "Already added";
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
        if (!check_permission('services', 'Edit')) {
            abort(404);
        }
        $datamain = Maidpricing::find($id);
        if ($datamain) {
            $page_heading = "Maid ";
            $mode = "edit";
         
            return view("admin.maid_pricing.create", compact('page_heading','id','datamain'));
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
        $category = Maidpricing::find($id);
        if ($category) {
             Maidpricing::find($id)->delete();
            $status = "1";
            $message = "Maid Hourly rate removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);

    }
    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";
        if (TintingBrand::where('id', $request->id)->update(['active' => $request->status])) {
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
    
}
