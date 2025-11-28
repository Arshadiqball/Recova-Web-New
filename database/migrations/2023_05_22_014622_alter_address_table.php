<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAddressTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if table exists
        if (Schema::hasTable('user_address')) {
            Schema::table('user_address', function (Blueprint $table) {
                // Check if columns exist before dropping
                if (Schema::hasColumn('user_address', 'dial_code')) {
                    $table->dropColumn('dial_code');
                }
                if (Schema::hasColumn('user_address', 'phone')) {
                    $table->dropColumn('phone');
                }

                // Check if column exists before renaming
                if (!Schema::hasColumn('user_address', 'street') && Schema::hasColumn('user_address', 'full_name')) {
                    $table->renameColumn('full_name', 'street');
                }

                // Check if columns exist before renaming
                if (Schema::hasColumn('user_address', 'flat_no')) {
                    $table->renameColumn('flat_no', 'apartment');
                }
                if (Schema::hasColumn('user_address', 'address')) {
                    $table->renameColumn('address', 'location');
                }

                // Check if column exists before dropping
                if (Schema::hasColumn('user_address', 'postcode')) {
                    $table->dropColumn('postcode');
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
        // Check if table exists
        if (Schema::hasTable('user_address')) {
            Schema::table('user_address', function (Blueprint $table) {
                // Check if columns exist before adding back
                if (!Schema::hasColumn('user_address', 'dial_code')) {
                    $table->string('dial_code')->nullable();
                }
                if (!Schema::hasColumn('user_address', 'phone')) {
                    $table->string('phone')->nullable();
                }

                // Check if columns exist before renaming back
                if (!Schema::hasColumn('user_address', 'full_name') && Schema::hasColumn('user_address', 'street')) {
                    $table->renameColumn('street', 'full_name');
                }
                if (!Schema::hasColumn('user_address', 'flat_no')) {
                    $table->renameColumn('apartment', 'flat_no');
                }
                if (!Schema::hasColumn('user_address', 'location')) {
                    $table->renameColumn('location', 'address');
                }

                // Check if column exists before adding back
                if (!Schema::hasColumn('user_address', 'postcode')) {
                    $table->string('postcode')->nullable();
                }
            });
        }
    }
}
