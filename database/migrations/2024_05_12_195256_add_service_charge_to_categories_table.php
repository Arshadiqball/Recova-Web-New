<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddServiceChargeToCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       
        if (Schema::hasTable('category')) {
            Schema::table('category', function (Blueprint $table) {
                $table->decimal('service_charge', 10, 2)->nullable();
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
        if (Schema::hasTable('category')) {
            Schema::table('category', function (Blueprint $table) {
                $table->dropColumn('service_charge');
            });
        }
    }
}
