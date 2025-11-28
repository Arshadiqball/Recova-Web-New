<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use Validator;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
//use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Notifications;
use Kreait\Firebase\Contract\Database;
use Illuminate\Support\Facades\DB;


class NotificationController extends Controller
{
    //
    public function __construct(Database $database)
    {
        $this->database = $database;
    }
        public function index(){
            $page_heading = "Notifications";
            $mode="List";
            return view('admin.notificaiton.list',compact('mode', 'page_heading'));
        }
        

public function getNotiList(Request $request)
{
    $sqlBuilder = Notifications::select([
            DB::raw('MIN(notifications.id) as id'),
            'notifications.title',
            'notifications.description as customer_desc',
            'notifications.status',
            DB::raw('MAX(notifications.created_at) as created_at'),
            DB::raw("string_agg(DISTINCT users.name, ', ') as user_names")
        ])
        ->join('users', 'notifications.user_id', '=', 'users.id')
        ->groupBy(
            'notifications.title',
            'notifications.description',
            'notifications.status'
        )
        ->orderBy(DB::raw('MAX(notifications.id)'), 'DESC');

    return DataTables::of($sqlBuilder)
        ->editColumn('created_at', function ($data) {
            return (new Carbon($data->created_at))->format('d/m/y H:i A');
        })
        ->editColumn('status_text', function ($data) {
            return $data->status == '1'
                ? '<div class="ticket active"><i class="fas fa-check-circle text-success"></i> Sent</div>'
                : '<div class="ticket disabled"><i class="fas fa-times-circle text-danger"></i> Disabled</div>';
        })
        ->editColumn('customer_desc', function ($data) {
            return substr($data->customer_desc, 0, 50) . '...!';
        })
        ->addColumn('action', function ($data) {
            $html = '<div class="dropdown custom-dropdown">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                            <i class="flaticon-dot-three"></i>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">';
            if(auth()->user()->can('notification-edit')){
                $html .= '<a class="dropdown-item "
                        href="' . route('admin.notification.edit', ['id' => encrypt($data->id)]) . '">
                        <i class="flaticon-pencil-1"></i> View</a>';
            }
            
            $html .= '<a class="dropdown-item d-none"
                        href="' . route('admin.notification.delete', ['id' => encrypt($data->id)]) . '">
                        <i class="flaticon-pencil-1"></i> View</a>';
                if(auth()->user()->can('notification-delete')){
                        $html .= ' <a class="dropdown-item d-none" data-role="unlink" data-message="Do you want to remove this notification?"  href="' . route('admin.notification.delete', ['id' => encrypt($data->id)]) . '"><i class="flaticon-delete-1"></i></a>';
                    }
            $html .= '</div></div>';
            return $html;
        })
        ->rawColumns(['status_text', 'action', 'created_at', 'status'])
        ->make(true);
}



        public function getNotiList_bk(Request $request)
{
    $sqlBuilder = Notifications::select([
            'notifications.title',
            'notifications.description as customer_desc',
            'notifications.status',
            'notifications.created_at',
            'notifications.id',
            'users.name as user_name'
        ])
        ->join('users', 'notifications.user_id', '=', 'users.id')
        ->orderBy('notifications.id', 'DESC');

    return DataTables::of($sqlBuilder)
        ->editColumn('created_at', function ($data) {
            return (new Carbon($data->created_at))->format('d/m/y H:i A');
        })
        ->editColumn('status_text', function ($data) {
            if ($data->status == '1') {
                return '<div class="ticket active">
                            <i class="fas fa-check-circle text-success"></i>Sent
                        </div>';
            } else {
                return '<div class="ticket disabled">
                            <i class="fas fa-times-circle text-danger"></i> Disabled
                        </div>';
            }
        })
        ->filterColumn('customer_desc', function ($query, $keyword) {
            $query->orWhere('notifications.description', 'ilike', "%{$keyword}%");
        })
        ->filterColumn('user_name', function ($query, $keyword) {
            $query->orWhere('users.name', 'ilike', "%{$keyword}%");
        })
        ->filterColumn('status_text', function ($query, $keyword) {
            $query->orWhere('notifications.status', 'ilike', "%{$keyword}%");
        })
        ->editColumn('status', function ($data) {
            
                $statusText = ($data->status == '1') ? "Active" : "Inactive";
                $class = ($data->status == '1') ? "badge-success" : "badge-danger";
                return '<span class="badge ' . $class . '">' . $statusText . '</span>';
            
        })
        ->editColumn('customer_desc', function ($data) {
            return substr($data->customer_desc, 0, 50) . '...!';
        })
        ->addColumn('action', function ($data) {
            $html = '<div class="dropdown custom-dropdown">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                            <i class="flaticon-dot-three"></i>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">';
            
                $html .= '<a class="dropdown-item"
                            href="' . route('admin.notification.edit', ['id' => encrypt($data->id)]) . '"><i
                                class="flaticon-pencil-1"></i> View</a>';
            
            // if (get_user_permission('notifications', 'd')) {
            //     $html .= '<a class="dropdown-item" data-role="unlink"
            //                 data-message="Do you want to remove this category?"
            //                 href="' . route('notification.delete', ['id' => encrypt($data->id)]) . '"><i
            //                     class="flaticon-delete-1"></i> Delete</a>';
            // }
            $html .= '</div>
                    </div>';
            return $html;
        })
        ->rawColumns(['status_text', 'action', 'created_at', 'status'])
        ->make(true);
}


        public function create($id=''){
            $page_heading = 'Notification Create';
            $mode = "Create";
            $site_modules = config('crud.site_modules');
            $operations   = config('crud.operations');

            
            $users = User::where('phone_verified', 1)
             ->where([
                'role'          => 2,
                'users.deleted' => 0,
            ])->whereNotNull('email')->get();
            $route_back = route('admin.notification.list');
            

            return view('admin.notificaiton.create',compact('mode', 'page_heading','operations','site_modules','users','route_back'));
    
        }


       public function edit($id)
{
    $id = decrypt($id);

    $noti = Notifications::findOrFail($id);

    // Get all user names for notifications with the same title
    $userNames = Notifications::join('users', 'notifications.user_id', '=', 'users.id')
        ->where('notifications.title', $noti->title)
        ->pluck('users.name')
        ->unique()
        ->implode(', ');

    $id = $noti->id;
    $title = $noti->title;
    $desc = $noti->description;
    $image = $noti->image;
    $status = $noti->status;

    $page_heading = 'Notification Edit';
    $mode = "Detail";
    $site_modules = config('crud.site_modules');
    $operations   = config('crud.operations');
    $route_back = route('admin.notification.list');

    return view('admin.notificaiton.edit', compact(
        'id',
        'mode',
        'page_heading',
        'operations',
        'site_modules',
        'title',
        'desc',
        'image',
        'status',
        'route_back',
        'userNames' // <-- Send to view
    ));
}




        public function submit(REQUEST $request){
        
            $status     = "0";
            $message    = "";
            $o_data     = [];
            $errors     = [];
            $o_data['redirect'] = route('admin.notification.list');
            $rules = [
                'title' => 'required',
                'desc' => 'required',
                'image' => 'required',
                'status' => 'required',
                
            ];
    
            $validator = Validator::make($request->all(),$rules);
    
            if ($validator->fails()) {
                $status = "0";
                $message = "Validation error occured";
                $errors = $validator->messages();
            }
            else {
           
        foreach($request->options as $user_id){
                        $noti = new Notifications();
                        $noti->user_id = $user_id;
                        $noti->title = $request->title;
                        $noti->status = 1;
                        $noti->description = $request->desc;

                        $response = image_upload($request,'notificaiton','image');
                                
                        if($response['status']){
                            $noti->image= $response['link'];
                        }
                        
                        $noti->save();

                        $order_no=$request->title;
                        $title = $request->title;
                        $status = '1';
                        
                        $description = $request->desc;
                        $notification_id = time();
                        $ntype = 'public_notification';
                        $order_id=$noti->id;
                        $user=User::find($user_id); 
                        $image=  $noti->image;
                    
                        if (!empty($user->firebase_user_key)) {

                            $notification_data["Notifications/" . $user->firebase_user_key . "/" . $notification_id] = [
                                "title" => $title,
                                "description" => $description,
                                "notificationType" => $ntype,
                                "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                                "orderId" => "",
                                "status" => (string)$status,
                                "url" => "",
                                "imageURL" => $image,
                                "read" => "0",
                                "seen" => "0",
                            ];
                            $this->database->getReference()->update($notification_data);
                        }
           //  dd($user->user_device_token);
                            
                            if (!empty($user->user_device_token)) {
                       
                        $res = send_single_notification(
                            $user->user_device_token,
                            [
                                "title" => $title,
                                "body" => $description,
                                "icon" => 'myicon',
                                "sound" => 'default',
                                "click_action" => "EcomNotification"
                            ],
                            [
                                "type" => $ntype,
                                "notificationID" => $notification_id,
                                "orderId" => "",
                                "status" => (string) $status,
                                "imageURL" => $image,
                            ]
                        );
                            }
                        
                    };

                $status = "1";
                $message = "Notification Sent Successfully";
    
        }
            echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);
    }

    public function getListUser(Request $request){
        $option = $request->option;
        if($option == 0){

            $output  = "";
            $datas = User::where('phone_verified', 1)
            ->whereIn('role', [2, 4])->whereNotNull('email')->get();
    
            foreach($datas as $data){

                $output .= 
                    "<tr>
                        <td> " .
                            "<span class='custom-checkbox'>"
                                . "<input type='checkbox' id='checkbox1' class='select-customers' name='options[]' value='$data->id'> 
                            </span> 
                        </td>



                        <td> " . $data->name . "</td>
                        <td> " . $data->email . "</td>
                    </tr>";
            }
        }else{

            $output  = "";
            $datas = User::where('phone_verified', 1)
            ->whereIn('role', [$option])->whereNotNull('email')->get();
    
            foreach($datas as $data){
                $output .= 
                    "<tr>
                        <td> " .
                            "<span class='custom-checkbox'>"
                                . "<input type='checkbox' id='checkbox1' class='select-customers' name='options[]' value=' $data->id '> 
                            </span> 
                        </td>

                        <td> " . $data->name . "</td>
                        <td> " . $data->email . "</td>
                    </tr>";
            }
        }
        
        return response($output);
        
    }

    public function getSearchUser(Request $request){
        $option = $request->option; 
        $search = $request->search;
        if($option == 0){

            $output  = "";
            $datas = User::where('name', 'like', '%'.$search.'%')->get();
    
            foreach($datas as $data){

                $output .= 
                    "<tr>
                        <td> " .
                            "<span class='custom-checkbox'>"
                                . "<input type='checkbox' id='checkbox1' name='options[]' value='$data->id'> 
                            </span> 
                        </td>



                        <td> " . $data->name . "</td>
                        <td> " . $data->email . "</td>
                    </tr>";
            }
        }else{

            $output  = "";
            $datas = User::where('name', 'like', '%'.$search.'%')->where('role_id' , $request->option)->get();
    
            foreach($datas as $data){
                $output .= 
                    "<tr>
                        <td> " .
                            "<span class='custom-checkbox'>"
                                . "<input type='checkbox' id='checkbox1' name='options[]' value=' $data->id '> 
                            </span> 
                        </td>

                        <td> " . $data->name . "</td>
                        <td> " . $data->email . "</td>
                    </tr>";
            }
        }
        
        return response($output);
        
    }


    public function update(REQUEST $request){
        
        $status     = "0";
        $message    = "";
        $o_data     = [];
        $errors     = [];
        $o_data['redirect'] = route('admin.notification.list');
       
            $title  = $request->title;
            $desc= $request->desc;
            $id         = $request->id;
            $status         = $request->status;
            $image         = $request->image;
           
                if($id){

                    $rules = [
                        'title' => 'required',
                        'desc' => 'required',
                        'status' => 'required',
                    ];
            
                    $validator = Validator::make($request->all(),$rules);
            
                    if ($validator->fails()) {
                        $status = "0";
                        $message = "Validation error occured";
                        $errors = $validator->messages();
                    }
                    else {

                        if($request->file("image") != null ){
                            $noti   = Notifications::find($id);
                            $noti->title    = $title;
                            $noti->description  = $desc;
                            $noti->status  = $status;

                                $response = image_upload($request,'notificaiton','image');
                                
                                if($response['status']){
                                    $noti->image= $response['link'];
                                }
                                
                                $noti->save();
                        }
                        else{
                            $noti   = Notifications::find($id);
                            $noti->title    = $title;
                            $noti->description  = $desc;
                            $noti->status  = $status;
                            $noti->save();
                        }

                        


                        $status = "1";
                        $message = "Notification Updated Successfully";
                    }
                }
        

        echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);
    }
    
    
    public function change_status(REQUEST $request,$id){
        $status = "0";
        $message = "";
        $o_data  = [];
        $errors = [];

        $id = decrypt($id);

        $item = Notifications::where(['id'=>$id])->get();
 
        if($item->count() > 0){

            Notifications::where('id','=',$id)->update(['status'=>$request->status == '1'?'active':'inactive']);
            $status = "1";
            $message= "Status changed successfully";
        }else{
            $message = "Faild to change status";
        }

        echo json_encode(['status' => $status, 'errors' => $errors, 'message' => $message, 'oData' => $o_data]);

    }

    public function delete(REQUEST $request,$id) {
        $status = "0";
        $message = "";

        $id = decrypt( $id );

        $noti = Notifications::where(['id' => $id])->first();

        if( $noti ) {
            Notifications::where(['title' =>  $noti->title])->delete();
            $message = "Notification deleted successfully";
            $status = "1";
        }
        else {
            $message = "Invalid Notification data";
        }

        echo json_encode([
            'status' => $status , 'message' => $message
        ]);
    }
}
