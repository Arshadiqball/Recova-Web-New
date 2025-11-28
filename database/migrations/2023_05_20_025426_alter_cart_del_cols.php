<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterCartDelCols extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('order_products')) {
            Schema::table('order_products', function (Blueprint $table) {
                if (Schema::hasColumn('order_products', 'influencer_id')) {
                    $table->dropColumn('influencer_id');
                }
                if (Schema::hasColumn('order_products', 'influencer_qty')) {
                    $table->dropColumn('influencer_qty');
                }
            });
        }

        if (Schema::hasTable('cart')) {
            Schema::table('cart', function (Blueprint $table) {
                if (Schema::hasColumn('cart', 'influencer_id')) {
                    $table->dropColumn('influencer_id');
                }
                if (Schema::hasColumn('cart', 'influencer_qty')) {
                    $table->dropColumn('influencer_qty');
                }
            });
        }

        if (Schema::hasTable('temp_order_products')) {
            Schema::table('temp_order_products', function (Blueprint $table) {
                if (Schema::hasColumn('temp_order_products', 'influencer_id')) {
                    $table->dropColumn('influencer_id');
                }
                if (Schema::hasColumn('temp_order_products', 'influencer_qty')) {
                    $table->dropColumn('influencer_qty');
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
        if (Schema::hasTable('order_products')) {
            Schema::table('order_products', function (Blueprint $table) {
                if (!Schema::hasColumn('order_products', 'influencer_id')) {
                    $table->integer('influencer_id')->nullable();
                }
                if (!Schema::hasColumn('order_products', 'influencer_qty')) {
                    $table->integer('influencer_qty')->nullable();
                }
            });
        }

        if (Schema::hasTable('cart')) {
            Schema::table('cart', function (Blueprint $table) {
                if (!Schema::hasColumn('cart', 'influencer_id')) {
                    $table->integer('influencer_id')->nullable();
                }
                if (!Schema::hasColumn('cart', 'influencer_qty')) {
                    $table->integer('influencer_qty')->nullable();
                }
            });
        }

        if (Schema::hasTable('temp_order_products')) {
            Schema::table('temp_order_products', function (Blueprint $table) {
                if (!Schema::hasColumn('temp_order_products', 'influencer_id')) {
                    $table->integer('influencer_id')->nullable();
                }
                if (!Schema::hasColumn('temp_order_products', 'influencer_qty')) {
                    $table->integer('influencer_qty')->nullable();
                }
            });
        }
    }
}
