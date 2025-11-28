<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddResidenceNo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'residence_no')) {
                    $table->string('residence_no', 600)->nullable();
                }
                if (!Schema::hasColumn('users', 'nationality')) {
                    $table->string('nationality', 600)->nullable();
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
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'residence_no')) {
                    $table->dropColumn('residence_no');
                }
                if (Schema::hasColumn('users', 'nationality')) {
                    $table->dropColumn('nationality');
                }
            });
        }
    }
}
