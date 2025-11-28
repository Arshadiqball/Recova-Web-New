<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropForeignKeysFromProductImagesTable extends Migration
{
    public function up()
    {
        Schema::table('product_images', function (Blueprint $table) {
            // Drop the foreign key constraint for product_id
            $table->dropForeign(['product_id']);

            // Optional: if there's a foreign key on product_attribute_id
          //  $table->dropForeign(['product_attribute_id']);
        });
    }

    public function down()
    {
        Schema::table('product_images', function (Blueprint $table) {
            // Add back the foreign key constraints (only if needed)
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

            // Optional rollback for attribute
            $table->foreign('product_attribute_id')->references('id')->on('product_attributes')->onDelete('cascade');
        });
    }
}
