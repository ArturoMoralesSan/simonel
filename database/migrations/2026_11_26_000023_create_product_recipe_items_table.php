<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateProductRecipeItemsTable extends Migration
{
    public function up()
    {
        Schema::create('product_recipe_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('product_recipe_id');
            $table->unsignedBigInteger('raw_material_id');
            $table->decimal('quantity', 12, 3);
            $table->string('unit', 50)->default('kg');
            $table->decimal('waste_percent', 5, 2)->default('0.00');
            $table->timestamp('created_at', 0)->nullable()->useCurrent();
            $table->timestamp('updated_at', 0)->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_recipe_items');
    }
}
