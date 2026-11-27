<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreatePurchaseBoningTable extends Migration
{
    public function up()
    {
        Schema::create('purchase_boning', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('purchase_id');
            $table->decimal('pierna', 5, 2)->nullable();
            $table->decimal('pulpa', 5, 2)->nullable();
            $table->decimal('hueso', 5, 2)->nullable();
            $table->decimal('lonja', 5, 2)->nullable();
            $table->decimal('cuero_planchar', 5, 2)->nullable();
            $table->decimal('chamorro', 5, 2)->nullable();
            $table->decimal('costilla', 5, 2)->nullable();
            $table->decimal('piernas', 5, 2)->nullable();
            $table->decimal('paleta', 5, 2)->nullable();
            $table->decimal('lomo', 5, 2)->nullable();
            $table->decimal('espinazo', 5, 2)->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->unique('purchase_id', 'purchase_boning_purchase_id_unique');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('purchase_boning');
    }
}
