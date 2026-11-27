<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateRawMaterialLotsTable extends Migration
{
    public function up()
    {
        Schema::create('raw_material_lots', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('raw_material_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('purchase_id')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->string('supplier_lot', 50)->nullable();
            $table->string('lot_number', 100);
            $table->date('entry_date');
            $table->date('expiration_date')->nullable();
            $table->decimal('initial_quantity', 12, 3);
            $table->decimal('available_quantity', 12, 3);
            $table->decimal('cost', 12, 2)->default('0.00');
            $table->enum('status', ['Disponible', 'Reservado', 'Consumido', 'Expirado'])->default('Disponible');
            $table->timestamp('created_at', 0)->nullable()->useCurrent();
            $table->timestamp('updated_at', 0)->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('raw_material_lots');
    }
}
