<?php

namespace App\Console\Commands;

use App\Models\OrderModel;
use Illuminate\Console\Command;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;
use App\Models\Booking;
use App\Models\NinjaCategorySelected;
use App\Models\User;

class BookingConfirmNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:confirmbooking {request_id}';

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
        $order_id   = $this->argument("request_id");
        $order = OrderModel::find($order_id);
        
        $to =  $order->customer->email;
         $name =  $order->customer->name;
        $subject= "Order Placed! Your AutoSplash Service & Products Are on the Way!";
        $mailbody = view('emai_templates.order_placed', compact('order','name'));
        
        send_email($to, $subject, $mailbody);
        


    }
}
