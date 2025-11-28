<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNinjaIdToBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('booking')) {
            Schema::table('booking', function (Blueprint $table) {
                $table->unsignedBigInteger('ninja_id')->nullable(); // Define the new column
                $table->foreign('ninja_id')->references('id')->on('users'); // Add foreign key constraint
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
        Schema::table('booking', function (Blueprint $table) {
            $table->dropForeign(['ninja_id']); // Drop foreign key constraint
            $table->dropColumn('ninja_id'); // Drop the column
        });
    }
}
