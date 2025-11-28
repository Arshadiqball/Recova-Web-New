<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;
use App\Models\Notifications;
use App\Models\User;

class AdminNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:admin_notification {not_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected $firebaseService;
    protected $notificationService;
    protected $database;

    public function __construct(FirebaseService $firebaseService,FirebasePushNotificationService $notificationService)
     {
         parent::__construct();
 
         $this->database = $firebaseService->getDatabase();
         $this->notificationService = $notificationService;
         
        
     }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $not_id   = $this->argument("not_id");
        $datarequest = Notifications::find($not_id);

       

        $list = User::get();
        
        foreach($list as $order){
            $notification_id = time();
            $ntype = 'public-notification';
            $title = $datarequest->title;
            $description = $datarequest->description;
           
            $customer = $order;
               
         
            
            try{
            if (!empty($customer->firebase_user_key)) {
                $notification_data["Nottifications/" . $customer->firebase_user_key . "/" . $notification_id] = [
                    "title" => $title,
                    "description" => $description,
                    "notificationType" => $ntype,
                    "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                    "order_id" => (string) $datarequest->id,
                    "url" => "",
                    "imageURL" => $datarequest->image,
                    "read" => "0",
                    "seen" => "0",
                ];
                $this->database->getReference()->update($notification_data);
            }
            $result = [];
            if (!empty($customer->user_device_token)) {
                 $result = $this->notificationService->sendNotification($customer->user_device_token,
                    [
                        "title" => $title,
                        "body" => $description,
                    ],
                    [
                        "type" => $ntype,
                        "notificationID" => (string)$notification_id,
                        "order_id" => (string) $datarequest->id,
                        "imageURL" => $datarequest->image,
                        "click_action" => "EcomNotification"
                    ]);
                //printr($result);
            }

         }catch(Exception $e){

         }
        }

    
    }
}
