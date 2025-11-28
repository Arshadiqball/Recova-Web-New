<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Materials extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if the table exists
        if (Schema::hasTable('product_selected_attribute_list')) {
            Schema::table('product_selected_attribute_list', function (Blueprint $table) {
                // Check if the columns exist before adding them
                if (!Schema::hasColumn('product_selected_attribute_list', 'material')) {
                    $table->longText('material')->nullable();
                }
                if (!Schema::hasColumn('product_selected_attribute_list', 'product_details')) {
                    $table->longText('product_details')->nullable();
                }
                if (!Schema::hasColumn('product_selected_attribute_list', 'needtoknow')) {
                    $table->longText('needtoknow')->nullable();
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
        if (Schema::hasTable('product_selected_attribute_list')) {
            Schema::table('product_selected_attribute_list', function (Blueprint $table) {
                // Check if the columns exist before dropping them
                if (Schema::hasColumn('product_selected_attribute_list', 'material')) {
                    $table->dropColumn('material');
                }
                if (Schema::hasColumn('product_selected_attribute_list', 'product_details')) {
                    $table->dropColumn('product_details');
                }
                if (Schema::hasColumn('product_selected_attribute_list', 'needtoknow')) {
                    $table->dropColumn('needtoknow');
                }
            });
        }
    }
}
