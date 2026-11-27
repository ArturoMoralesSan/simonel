<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateProductionOrderYieldsTable extends Migration
{
    public function up()
    {
        Schema::create('production_order_yields', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('production_order_id');
            $table->enum('type', ['carne', 'grasa', 'hueso', 'cuero', 'desjugue', 'merma']);
            $table->decimal('quantity', 12, 4)->default('0.0000');
            $table->enum('unit', ['kg', '%', 'pza', 'lt'])->default('kg');
            $table->text('notes')->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->timestamp('deleted_at', 0)->nullable();
            $table->index('production_order_id', 'production_order_id');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('production_order_yields');
    }
}
