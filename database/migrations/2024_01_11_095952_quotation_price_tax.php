<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class QuotationPriceTax extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inspection_request', function (Blueprint $table) {
            $table->double('quotation_price_tax', 15, 2)->default(0);
            $table->double('quotation_grand_total', 15, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inspection_request', function (Blueprint $table) {
            //
        });
    }
}
