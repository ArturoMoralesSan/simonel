<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateSaleProductLotsTable extends Migration
{
    public function up()
    {
        Schema::create('sale_product_lots', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('sale_product_id');
            $table->unsignedBigInteger('product_lot_id');
            $table->decimal('quantity', 15, 4);
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->index('product_lot_id', 'idx_product_lot');
            $table->index('sale_product_id', 'idx_sale_product');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('sale_product_lots');
    }
}
