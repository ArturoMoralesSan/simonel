<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateInventoryMovementsTable extends Migration
{
    public function up()
    {
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('date')->nullable();
            $table->string('name', 120)->nullable();
            $table->unsignedBigInteger('inventory_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('sale_id')->nullable();
            $table->enum('type', ['entrada', 'salida', 'merma']);
            $table->decimal('quantity', 12, 2);
            $table->decimal('previous_stock', 10, 2)->nullable()->default('0.00');
            $table->decimal('new_stock', 10, 2)->nullable()->default('0.00');
            $table->decimal('base_price', 12, 2)->default('0.00');
            $table->text('notes')->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb3';
            $table->collation = 'utf8mb3_unicode_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('inventory_movements');
    }
}
