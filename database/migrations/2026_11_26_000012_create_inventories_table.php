<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateInventoriesTable extends Migration
{
    public function up()
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->decimal('quantity', 12, 6)->default('0.000000');
            $table->decimal('quantity_min', 12, 6)->default('0.000000');
            $table->decimal('total_value', 12, 6)->default('0.000000');
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->enum('tag', ['Etiqueta', 'Sin etiqueta'])->nullable()->default('Etiqueta');
            $table->enum('inventory_type', ['Interno', 'Externo'])->nullable()->default('Interno');
            $table->timestamp('deleted_at', 0)->nullable();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb3';
            $table->collation = 'utf8mb3_unicode_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('inventories');
    }
}
