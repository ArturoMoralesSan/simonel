<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateProductLotsTable extends Migration
{
    public function up()
    {
        Schema::create('product_lots', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('production_order_id')->nullable();
            $table->unsignedBigInteger('warehouse_id');
            $table->string('lot_number', 100);
            $table->string('barcode', 255)->nullable();
            $table->string('qr_code', 255)->nullable();
            $table->date('production_date');
            $table->date('expiration_date')->nullable();
            $table->decimal('initial_quantity', 12, 3);
            $table->decimal('available_quantity', 12, 3);
            $table->decimal('cost_per_unit', 12, 2)->default('0.00');
            $table->decimal('total_cost', 12, 2)->default('0.00');
            $table->boolean('label_printed')->default(0);
            $table->enum('status', ['Disponible', 'Agotado', 'Caducado'])->default('Disponible');
            $table->boolean('active')->default(1);
            $table->timestamp('created_at', 0)->nullable()->useCurrent();
            $table->timestamp('updated_at', 0)->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('deleted_at', 0)->nullable();
            $table->index('warehouse_id', 'idx_product_lots_warehouse_id');
            $table->unique('lot_number', 'lot_number');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_lots');
    }
}
