<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUsersAddAdminCommissionPerc extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'admin_commission_perc')) {
            Schema::table('users', function (Blueprint $table) {
                $table->double('admin_commission_perc', 15, 2)->default(0);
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
        if (Schema::hasColumn('users', 'admin_commission_perc')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('admin_commission_perc');
            });
        }
    }
}
