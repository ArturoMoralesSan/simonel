<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateProductionOrderItemsTable extends Migration
{
    public function up()
    {
        Schema::create('production_order_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('production_order_id');
            $table->unsignedBigInteger('raw_material_id');
            $table->decimal('quantity', 12, 3);
            $table->string('unit', 20);
            $table->decimal('estimated_cost', 12, 2)->default('0.00');
            $table->timestamp('created_at', 0)->nullable()->useCurrent();
            $table->timestamp('updated_at', 0)->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->index('production_order_id', 'production_order_id');
            $table->index('raw_material_id', 'raw_material_id');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('production_order_items');
    }
}
