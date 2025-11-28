<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PaymentInit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if the table doesn't exist
        if (!Schema::hasTable('payment_init')) {
            Schema::create('payment_init', function (Blueprint $table) {
                $table->id();
                $table->double('total_amount', 15, 2)->default(0);
                $table->string('transaction_id', 600)->nullable();
                $table->string('invoice_id', 600)->nullable();
                $table->longText('transaction_details')->nullable();
                $table->integer('payment_status')->default(0);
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
        // Drop the table if it exists
        Schema::dropIfExists('payment_init');
    }
}
