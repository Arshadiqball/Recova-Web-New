<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPriceAndDescriptionToRecoveryTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('recovery_types')) {
            Schema::table('recovery_types', function (Blueprint $table) {
                if (!Schema::hasColumn('recovery_types', 'price')) {
                    $table->decimal('price', 8, 2)->nullable()->after('sort_order');
                }
                if (!Schema::hasColumn('recovery_types', 'description')) {
                    $table->text('description')->nullable()->after('price');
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
        if (Schema::hasTable('recovery_types')) {
            Schema::table('recovery_types', function (Blueprint $table) {
                $table->dropColumn('price');
                $table->dropColumn('description');
            });
        }
    }
}
