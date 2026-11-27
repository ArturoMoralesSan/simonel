<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateRawMaterialMovementsTable extends Migration
{
    public function up()
    {
        Schema::create('raw_material_movements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('raw_material_id');
            $table->unsignedBigInteger('raw_material_lot_id')->nullable();
            $table->enum('movement_type', ['entrada', 'consumo_produccion', 'ajuste', 'transferencia', 'devolucion']);
            $table->decimal('quantity', 12, 3);
            $table->string('reference_type', 50)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('created_at', 0)->nullable()->useCurrent();
            $table->timestamp('updated_at', 0)->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('raw_material_movements');
    }
}
