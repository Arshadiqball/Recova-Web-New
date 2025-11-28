<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMembershipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('memberships', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->integer('sort_order')->nullable();
        $table->decimal('price', 8, 2)->nullable();
        $table->string('image')->nullable();
        $table->boolean('active')->default(true);
        $table->boolean('deleted')->default(false);
        $table->integer('body_wash_times')->default(0);
        $table->integer('super_cleanline_shine_times')->default(0);
        $table->integer('interior_cleaning_times')->default(0);
        $table->text('vip_member')->nullable();
        $table->text('preferred_ninja_id')->nullable();
        $table->text('recuring_schedule')->nullable();
        $table->text('additional_benefits')->nullable();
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
        Schema::dropIfExists('memberships');
    }
}
