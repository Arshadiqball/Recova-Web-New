<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InspectionRequest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inspection_request', function (Blueprint $table) {
            $table->id();
            $table->string('request_id',600)->nullable();
            $table->integer('user_id')->default(0);
            $table->integer('time_slote_id')->default(0);
            $table->integer('technician_id')->default(0);
            $table->dateTime('slot_date')->nullable();
            $table->string('latitude',600)->nullable();
            $table->string('longitude',600)->nullable();
            $table->string('location',600)->nullable();
            $table->integer('status')->default(0);
            $table->double('visitation_fee', 15, 2)->default(0);
            $table->double('tax', 15, 2)->default(0);
            $table->double('grand_total', 15, 2)->default(0);
            $table->integer('payment_type')->default(0);
            $table->integer('payment_status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inspection_request');
    }
}
