<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBookingIdToBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('booking')) {
            Schema::table('booking', function (Blueprint $table) {
                // Add the booking_id column to the bookings table
                $table->string('booking_id', 4)->nullable()->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('booking')) {
            Schema::table('booking', function (Blueprint $table) {
                // Drop the booking_id column from the bookings table if it exists
                $table->dropColumn('booking_id');
            });
        }
    }
}
