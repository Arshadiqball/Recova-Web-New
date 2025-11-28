<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RatingsUpdate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::table('orders', function (Blueprint $table) {
            $table->text('is_rated')->default(0)->nullable();
        });
        Schema::table('order_products', function (Blueprint $table) {
            $table->text('is_rated')->default(0)->nullable();
        });

        

        Schema::table('product', function (Blueprint $table) {
            $table->text('rating')->default(0)->nullable();
            $table->text('rating_count')->default(0)->nullable();
        });
 

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('is_rated');
        });
        Schema::table('order_products', function (Blueprint $table) {
            $table->dropColumn('is_rated');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->text('rating')->default(0)->nullable();
            $table->text('rating_count')->default(0)->nullable();

        });
    }
}
