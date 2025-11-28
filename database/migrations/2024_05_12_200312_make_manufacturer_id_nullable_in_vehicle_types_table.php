<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeManufacturerIdNullableInVehicleTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('vehicle_types')) {
            Schema::table('vehicle_types', function (Blueprint $table) {
                $table->unsignedBigInteger('manufacturer_id')->nullable()->change();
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
        if (Schema::hasTable('vehicle_types')) {
            Schema::table('vehicle_types', function (Blueprint $table) {
                $table->unsignedBigInteger('manufacturer_id')->nullable(false)->change();
            });
        }
    }
}
