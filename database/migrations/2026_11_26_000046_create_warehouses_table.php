<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateWarehousesTable extends Migration
{
    public function up()
    {
        Schema::create('warehouses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->enum('warehouse_type', ['Materia prima', 'Producción', 'Refrigeración', 'Congelador', 'Zona de ventas', 'Productos terminados']);
            $table->decimal('temperature', 5, 2)->nullable();
            $table->boolean('active')->default(1);
            $table->timestamp('created_at', 0)->nullable()->useCurrent();
            $table->timestamp('updated_at', 0)->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('deleted_at', 0)->nullable();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('warehouses');
    }
}
