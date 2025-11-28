<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRegistrationDiscountFieldsToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
             if (!Schema::hasColumn('settings', 'registration_discount_title')) {
                $table->string('registration_discount_title')->nullable()->after('registration_discount_value');
            }
            if (!Schema::hasColumn('settings', 'registration_discount_message')) {
                $table->text('registration_discount_message')->nullable()->after('registration_discount_title');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['registration_discount_title', 'registration_discount_message']);
        });
    }
}
