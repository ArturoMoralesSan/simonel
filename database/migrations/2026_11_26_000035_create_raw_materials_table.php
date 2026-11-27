<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateRawMaterialsTable extends Migration
{
    public function up()
    {
        Schema::create('raw_materials', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->enum('raw_material_type', ['Carne', 'Ingrediente', 'condimento', 'Envase', 'Suministros'])->default('Ingrediente');
            $table->string('unit', 50)->default('kg');
            $table->decimal('cost', 12, 2)->nullable()->default('0.00');
            $table->decimal('minimum_stock', 12, 3)->default('0.000');
            $table->boolean('track_lot')->default(1);
            $table->integer('expiration_days')->nullable();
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
        Schema::dropIfExists('raw_materials');
    }
}
