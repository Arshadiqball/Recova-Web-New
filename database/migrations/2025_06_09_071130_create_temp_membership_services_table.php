<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempMembershipServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_membership_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('temp_membership_id');
            $table->unsignedBigInteger('service_id');
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('service_unique_id')->nullable();
            $table->string('image')->nullable();
            $table->string('price');
            $table->string('slug');
            $table->integer('quantity')->default(1);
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
        Schema::dropIfExists('temp_membership_services');
    }
}
