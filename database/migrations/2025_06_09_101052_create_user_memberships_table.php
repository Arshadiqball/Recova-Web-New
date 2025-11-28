<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserMembershipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_memberships', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('duration');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('plan_id');
            $table->unsignedBigInteger('user_id');
            $table->string('payment_method');
            $table->decimal('total_price', 10, 2);
            $table->string('currency', 10);
            $table->decimal('discount', 10, 2)->nullable();
            $table->string('promo_code')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('payment_id')->nullable();
            $table->date('expiry_date');
            $table->integer('status')->default(0); // 0: pending, 1: active, 2: expired, 3: cancelled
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
        Schema::dropIfExists('user_memberships');
    }
}
