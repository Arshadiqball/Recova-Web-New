<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Fullname extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if the table exists
        if (Schema::hasTable('user_address')) {
            Schema::table('user_address', function (Blueprint $table) {
                // Check if the columns exist before adding them
                if (!Schema::hasColumn('user_address', 'full_name')) {
                    $table->string('full_name', 600)->nullable();
                }
                if (!Schema::hasColumn('user_address', 'dial_code')) {
                    $table->string('dial_code', 600)->nullable();
                }
                if (!Schema::hasColumn('user_address', 'phone')) {
                    $table->string('phone', 600)->nullable();
                }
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
        // Check if the table exists
        if (Schema::hasTable('user_address')) {
            Schema::table('user_address', function (Blueprint $table) {
                // Check if the columns exist before dropping them
                if (Schema::hasColumn('user_address', 'full_name')) {
                    $table->dropColumn('full_name');
                }
                if (Schema::hasColumn('user_address', 'dial_code')) {
                    $table->dropColumn('dial_code');
                }
                if (Schema::hasColumn('user_address', 'phone')) {
                    $table->dropColumn('phone');
                }
            });
        }
    }
}
