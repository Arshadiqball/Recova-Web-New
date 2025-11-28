<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLocationColumnsToBookingTable extends Migration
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
                $table->string('location1')->nullable();
                $table->decimal('latitude1', 10, 8)->nullable();
                $table->decimal('longitude1', 11, 8)->nullable();
                $table->unsignedBigInteger('vehicle_id')->nullable();
             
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
                $table->dropColumn('location1');
                $table->dropColumn('latitude1');
                $table->dropColumn('longitude1');
                $table->dropColumn('vehicle_id');
            });
        }
    }
}
