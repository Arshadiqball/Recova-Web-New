<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TintingBrand;
use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;

class TintingBrandController extends Controller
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
        $page_heading = "Tinting";
        $datamain = TintingBrand::where(['tinting_brands.deleted' => 0])
        // ->orderBy('services.created_at', 'asc')
        ->orderBy('id', 'asc')
        ->get();

        return view('admin.tintingbrand.list', compact('page_heading', 'datamain'));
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
        $page_heading = "Tinting";
        $mode = "create";
        $id = "";
        $sort_order = "";
        $category_id = "";
        $categories = Categories::where(['deleted' => 0])->orderBy('sort_order', 'asc')->get();
        return view("admin.tintingbrand.create", compact('page_heading', 'mode', 'id','sort_order','categories','category_id'));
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
            'name' => 'required',
            
        ];
        

        $validator = Validator::make(
            $request->all(),
            $rules,
            [
                'name.required' => 'Name is required',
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

            
            $ins = [
                'name' => $request->name,
                'sort_order' => $request->sort_order,
                'price' => $request->price,
                'front_glass' => $request->front_glass,
                'removal_charge' => $request->removal_charge,
                //'category_id' => $request->category_id,
                'updated_at' => gmdate('Y-m-d H:i:s'),
                'active' => $request->active,
            ];

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $dir = config('global.upload_path') . "/" . config('global.user_image_upload_dir');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->move($dir, $file_name);
                $ins['image'] = $file_name;
            }
            
            if ($request->hasFile('background_image')) {
                $file = $request->file('background_image');
                $dir = config('global.upload_path') . "/" . config('global.user_image_upload_dir');
                $file_name = time() . uniqid() . "_background_." . $file->getClientOriginalExtension();
                $file->move($dir, $file_name);
                $ins['background_image'] = $file_name;
            }
            

            
            if ($request->id != "") {
                $services = TintingBrand::find($request->id);
                //$ins['slug'] = Str::slug($request->name);

                $services->update($ins);
                $status = "1";
                $message = "Tinting Brand updated succesfully";
            } else {
                $ins['created_at'] = gmdate('Y-m-d H:i:s');
                //$ins['slug'] = Str::slug($request->name);
                TintingBrand::create($ins);
                $status = "1";
                $message = "Tinting Brand added successfully";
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
        $datamain = TintingBrand::find($id);
        if ($datamain) {
            $page_heading = "Services ";
            $mode = "edit";
            $id = $datamain->id;
            $sort_order = $datamain->sort_order;
            $category_id = $datamain->category_id;
            $price = $datamain->price;
            
            $image = asset($datamain->image);
            $background_image = asset($datamain->background_image);
            $categories = Categories::where(['deleted' => 0])->orderBy('sort_order', 'asc')->get();
            return view("admin.tintingbrand.create", compact('page_heading','price','categories','category_id', 'datamain','sort_order', 'mode', 'id','image','background_image'));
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
        $category = TintingBrand::find($id);
        if ($category) {
            $category->deleted = 1;
            $category->active = 0;
            $category->updated_at = gmdate('Y-m-d H:i:s');
            $category->save();
            $status = "1";
            $message = "Tinting Brand removed successfully";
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
