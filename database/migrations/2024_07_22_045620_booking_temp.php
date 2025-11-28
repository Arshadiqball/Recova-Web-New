<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BookingTemp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('booking_temp', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id')->unsigned()->nullable(false);
            $table->bigInteger('service_id')->unsigned()->nullable(false);
            $table->decimal('price', 10, 2)->unsigned()->nullable(false);
            $table->date('booking_date')->nullable(false);
            $table->string('time_slot', 255)->nullable(false);
            $table->bigInteger('ninja_id')->unsigned()->nullable();
            $table->bigInteger('model_id')->unsigned()->nullable();
            $table->bigInteger('service_category_id')->unsigned()->nullable();
            $table->string('location', 255)->nullable();
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->string('location1', 255)->nullable();
            $table->decimal('latitude1', 10, 8)->nullable();
            $table->decimal('longitude1', 11, 8)->nullable();
            $table->bigInteger('vehicle_id')->unsigned()->nullable();
            $table->string('booking_id', 600)->nullable();
            $table->double('service_price')->default(0);
            $table->double('tax')->default(0);
            $table->double('grand_total')->default(0);
            $table->bigInteger('brand')->unsigned()->default(0);
            $table->string('sidebar', 255)->default('');
            $table->string('front_glass', 255)->default('');
            $table->string('already_tinted', 255)->default('');
            $table->integer('tinting_level')->default(0);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('booking_temp');
    }
}
