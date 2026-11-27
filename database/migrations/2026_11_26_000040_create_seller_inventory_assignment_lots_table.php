<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateSellerInventoryAssignmentLotsTable extends Migration
{
    public function up()
    {
        Schema::create('seller_inventory_assignment_lots', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('assignment_id');
            $table->unsignedBigInteger('product_lot_id');
            $table->decimal('quantity', 15, 4);
            $table->decimal('available_quantity', 15, 4);
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->index('assignment_id', 'idx_assignment_lot_assignment');
            $table->index('product_lot_id', 'idx_assignment_lot_product_lot');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('seller_inventory_assignment_lots');
    }
}
