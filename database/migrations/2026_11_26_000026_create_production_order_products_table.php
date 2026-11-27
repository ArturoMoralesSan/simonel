<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateProductionOrderProductsTable extends Migration
{
    public function up()
    {
        Schema::create('production_order_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('production_order_id');
            $table->unsignedBigInteger('manufactured_product_id');
            $table->unsignedBigInteger('product_recipe_id')->nullable();
            $table->decimal('quantity', 12, 3)->default('0.000');
            $table->decimal('estimated_cost', 12, 2)->default('0.00');
            $table->text('notes')->nullable();
            $table->boolean('active')->default(1);
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('production_order_products');
    }
}
