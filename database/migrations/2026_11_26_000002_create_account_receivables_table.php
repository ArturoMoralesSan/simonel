<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateAccountReceivablesTable extends Migration
{
    public function up()
    {
        Schema::create('account_receivables', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('sale_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedInteger('seller_id')->nullable();
            $table->date('issue_date');
            $table->date('due_date');
            $table->decimal('original_amount', 12, 2);
            $table->decimal('paid_amount', 12, 2)->default('0.00');
            $table->decimal('balance', 12, 2);
            $table->enum('status', ['Pendiente', 'Parcial', 'Pagada', 'Vencida', 'Cancelada'])->nullable()->default('Pendiente');
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('account_receivables');
    }
}
