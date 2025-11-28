<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQuotationPrice extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inspection_request',function(Blueprint $table){
            $table->integer('quotation_price')->nullable();
            $table->string('quotation_file')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inspection_request',function(Blueprint $table){
            $table->dropColumn('quotation_price');
            $table->dropColumn('quotation_file');
        });
    }
}
