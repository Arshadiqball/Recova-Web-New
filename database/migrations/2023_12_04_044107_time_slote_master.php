<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TimeSloteMaster extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('time_slote_master', function (Blueprint $table) {
            $table->id();
            $table->string('time_slote',600)->nullable();
        });
        DB::table('time_slote_master')->insert(
            [
              [
                'time_slote' => '12:00 AM - 01:00 AM',
              ],
              [
                'time_slote' => '01:00 AM - 02:00 AM',
              ],
              [
                'time_slote' => '02:00 AM - 03:00 AM',
              ],
              [
                'time_slote' => '03:00 AM - 04:00 AM',
              ],
              [
                'time_slote' => '04:00 AM - 05:00 AM',
              ],
              [
                'time_slote' => '05:00 AM - 06:00 AM',
              ],
              [
                'time_slote' => '06:00 AM - 07:00 AM',
              ],
              [
                'time_slote' => '07:00 AM - 08:00 AM',
              ],
              [
                'time_slote' => '08:00 AM - 09:00 AM',
              ],
              [
                'time_slote' => '09:00 AM - 10:00 AM',
              ],
              [
                'time_slote' => '10:00 AM - 11:00 AM',
              ],
              [
                'time_slote' => '11:00 AM - 12:00 PM',
              ],
              [
                'time_slote' => '12:00 PM - 01:00 PM',
              ],
              [
                'time_slote' => '01:00 PM - 02:00 PM',
              ],
              [
                'time_slote' => '02:00 PM - 03:00 PM',
              ],
              [
                'time_slote' => '03:00 PM - 04:00 PM',
              ],
              [
                'time_slote' => '04:00 PM - 05:00 PM',
              ],
              [
                'time_slote' => '05:00 PM - 06:00 PM',
              ],
              [
                'time_slote' => '06:00 PM - 07:00 PM',
              ],
              [
                'time_slote' => '07:00 PM - 08:00 PM',
              ],
              [
                'time_slote' => '08:00 PM - 09:00 PM',
              ],
              [
                'time_slote' => '09:00 PM - 10:00 PM',
              ],
              [
                'time_slote' => '10:00 PM - 11:00 PM',
              ],
              [
                'time_slote' => '11:00 PM - 12:00 AM',
              ],
              
            ]
           );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('time_slote_master');
    }
}
