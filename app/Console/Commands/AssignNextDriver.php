<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\OrderModel;
use Kreait\Firebase\Contract\Database;

class AssignNextDriver extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'assign:next_driver {id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(Database $database)
    {
        parent::__construct();
        $this->database = $database;
    }
    

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $order_id = $this->argument("id");
        $order = OrderModel::find($order_id);
        if($order){
            $ninja = User::select(
                'users.*',
                'users.name as name',
                'users.active as active',
                'users.id as id',
                'users.updated_at as updated_at'
            )
            ->where([
                'role' => 4,
                'users.deleted' => 0
            ])
            ->withCount(['driver_orders as assigned_orders_count' => function ($query) {
                $query->whereNotNull('driver_id'); // if you want only assigned orders
            }])
            ->orderBy('assigned_orders_count', 'asc');
            
            // least assigned first
            // printr($ninja->get()->toArray());
            // exit;
            $ninja=$ninja->first();
            if($ninja){
                $order->driver_id = $ninja->id;
                $order->save();
                
                $user = User::find($ninja->id);

                send_notification_to_user(
                    $this->database,
                    $user,
                    [
                        'orderId' => $order_id
                    ],
                    'order_assigned',
                    time(),
                    'Service Assigned',
                    'You have assigned a new service.'
                );
            }
        }
        
        return 0;
    }
}
