<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTempOrderProductsAddCols extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if the table exists
        if (Schema::hasTable('temp_order_products')) {
            Schema::table('temp_order_products', function (Blueprint $table) {
                // Check if columns exist before adding them
                if (!Schema::hasColumn('temp_order_products', 'grand_total')) {
                    $table->double('grand_total', 15, 2)->nullable();
                }
                if (!Schema::hasColumn('temp_order_products', 'admin_commission_percentage')) {
                    $table->double('admin_commission_percentage', 15, 2)->nullable();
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
        if (Schema::hasTable('temp_order_products')) {
            Schema::table('temp_order_products', function (Blueprint $table) {
                // Check if columns exist before dropping them
                if (Schema::hasColumn('temp_order_products', 'grand_total')) {
                    $table->dropColumn('grand_total');
                }
                if (Schema::hasColumn('temp_order_products', 'admin_commission_percentage')) {
                    $table->dropColumn('admin_commission_percentage');
                }
            });
        }
    }
}
