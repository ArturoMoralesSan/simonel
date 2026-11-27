<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateProductionOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('production_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('order_number', 50)->nullable();
            $table->date('issue_date');
            $table->date('delivery_date')->nullable();
            $table->unsignedBigInteger('authorized_by')->nullable();
            $table->decimal('estimated_cost', 12, 2)->default('0.00');
            $table->decimal('combo_weight', 12, 4)->nullable();
            $table->enum('status', ['Creada', 'Autorizada', 'Producción', 'Finalizada', 'Cancelada'])->default('Creada');
            $table->text('notes')->nullable();
            $table->boolean('active')->default(1);
            $table->timestamp('created_at', 0)->nullable()->useCurrent();
            $table->timestamp('updated_at', 0)->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('deleted_at', 0)->nullable();
            $table->unique('order_number', 'order_number');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('production_orders');
    }
}
