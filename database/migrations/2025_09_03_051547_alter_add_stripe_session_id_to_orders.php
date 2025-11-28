<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAddStripeSessionIdToOrders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            //
            $table->string("stripe_session_id")->nullable();
            $table->text("capture_response")->nullable();
            $table->integer("is_captured")->default(0);
        });
        Schema::table('temp_orders', function (Blueprint $table) {
            //
            $table->string("stripe_session_id")->nullable();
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
            //
            $table->dropColumn("stripe_session_id");
            $table->dropColumn("capture_response");
            $table->dropColumn("is_captured");
        });
        Schema::table('temp_orders', function (Blueprint $table) {
            //
            $table->dropColumn("stripe_session_id");
        });
    }
}
