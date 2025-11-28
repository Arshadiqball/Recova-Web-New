<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PaymentTemp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if the table doesn't exist
        if (!Schema::hasTable('payment_temp')) {
            Schema::create('payment_temp', function (Blueprint $table) {
                $table->id();
                $table->double('amount', 15, 2)->default(0);
                $table->string('payment_ref', 600)->nullable();
                $table->string('payment_id', 600)->nullable();
                $table->integer('details_id')->default(0);
                $table->integer('user_id')->default(0);
                $table->timestamps();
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
        Schema::dropIfExists('payment_temp');
    }
}
