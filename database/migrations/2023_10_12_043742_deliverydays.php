<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Deliverydays extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if the table exists
        if (Schema::hasTable('vendor_details')) {
            Schema::table('vendor_details', function (Blueprint $table) {
                // Check if the column exists before adding it
                if (!Schema::hasColumn('vendor_details', 'deliverydays')) {
                    $table->integer('deliverydays')->default(0);
                }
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
        // Check if the table exists
        if (Schema::hasTable('vendor_details')) {
            Schema::table('vendor_details', function (Blueprint $table) {
                // Check if the column exists before dropping it
                if (Schema::hasColumn('vendor_details', 'deliverydays')) {
                    $table->dropColumn('deliverydays');
                }
            });
        }
    }
}
