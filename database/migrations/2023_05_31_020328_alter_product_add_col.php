<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProductAddCol extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if the table exists
        if (Schema::hasTable('product')) {
            Schema::table('product', function (Blueprint $table) {
                // Check if the column exists before adding it
                if (!Schema::hasColumn('product', 'is_featured')) {
                    $table->integer('is_featured')->nullable()->default(0);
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
        if (Schema::hasTable('product')) {
            Schema::table('product', function (Blueprint $table) {
                // Check if the column exists before dropping it
                if (Schema::hasColumn('product', 'is_featured')) {
                    $table->dropColumn('is_featured');
                }
            });
        }
    }
}
