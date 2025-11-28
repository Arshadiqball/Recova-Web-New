<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewFieldsToBookingsTable extends Migration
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
                if (!Schema::hasColumn('booking', 'brand')) {
                    $table->unsignedBigInteger('brand')->default(0);
                }
                if (!Schema::hasColumn('booking', 'sidebar')) {
                    $table->string('sidebar')->default('');
                }
                if (!Schema::hasColumn('booking', 'front_glass')) {
                    $table->string('front_glass')->default('');
                }
                if (!Schema::hasColumn('booking', 'already_tinted')) {
                    $table->string('already_tinted')->default('');
                }
                if (!Schema::hasColumn('booking', 'tinting_level')) {
                    $table->unsignedInteger('tinting_level')->default(0);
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
        if (Schema::hasTable('booking')) {
            Schema::table('booking', function (Blueprint $table) {
                if (Schema::hasColumn('booking', 'brand')) {
                    $table->dropColumn('brand');
                }
                if (Schema::hasColumn('booking', 'sidebar')) {
                    $table->dropColumn('sidebar');
                }
                if (Schema::hasColumn('booking', 'front_glass')) {
                    $table->dropColumn('front_glass');
                }
                if (Schema::hasColumn('booking', 'already_tinted')) {
                    $table->dropColumn('already_tinted');
                }
                if (Schema::hasColumn('booking', 'tinting_level')) {
                    $table->dropColumn('tinting_level');
                }
            });
        }
    }
}
