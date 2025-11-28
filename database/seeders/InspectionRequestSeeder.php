<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
class InspectionRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('inspection_request')->insert([
        [
            'request_id' => Str::random(10),
            'user_id' => 127,
            'time_slote_id' => rand(1,11),
            'technician_id' => rand(1,4),
            'slot_date' => Carbon::now(),
            'latitude' => rand(1,200),
            'longitude' => rand(1,200),
            'location' => 'Dubai',
            'status' => 0,
            'visitation_fee' => rand(1,500),
            'tax' => rand(1,20),
            'payment_type' => rand(1,3),
            'payment_status' => rand(0,1),
            'vehicle_id' => rand(0,6),
        ],
        [
            'request_id' => Str::random(10),
            'user_id' => 127,
            'time_slote_id' => rand(1,11),
            'technician_id' => rand(1,4),
            'slot_date' => Carbon::now(),
            'latitude' => rand(1,200),
            'longitude' => rand(1,200),
            'location' => 'Dubai',
            'status' => 0,
            'visitation_fee' => rand(1,500),
            'tax' => rand(1,20),
            'payment_type' => rand(1,3),
            'payment_status' => rand(0,1),
            'vehicle_id' => rand(0,6),
        ],[
            'request_id' => Str::random(10),
            'user_id' => 127,
            'time_slote_id' => rand(1,11),
            'technician_id' => rand(1,4),
            'slot_date' => Carbon::now(),
            'latitude' => rand(1,200),
            'longitude' => rand(1,200),
            'location' => 'Dubai',
            'status' => 0,
            'visitation_fee' => rand(1,500),
            'tax' => rand(1,20),
            'payment_type' => rand(1,3),
            'payment_status' => rand(0,1),
            'vehicle_id' => rand(0,6),
        ],[
            'request_id' => Str::random(10),
            'user_id' => 127,
            'time_slote_id' => rand(1,11),
            'technician_id' => rand(1,4),
            'slot_date' => Carbon::now(),
            'latitude' => rand(1,200),
            'longitude' => rand(1,200),
            'location' => 'Dubai',
            'status' => 0,
            'visitation_fee' => rand(1,500),
            'tax' => rand(1,20),
            'payment_type' => rand(1,3),
            'payment_status' => rand(0,1),
            'vehicle_id' => rand(0,6),
        ]]);
    }
}
