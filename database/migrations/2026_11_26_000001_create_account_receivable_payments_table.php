<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateAccountReceivablePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('account_receivable_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('account_receivable_id');
            $table->unsignedInteger('payment_id')->nullable();
            $table->dateTime('payment_date', 0);
            $table->decimal('amount', 12, 2);
            $table->string('reference', 150)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('received_by')->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('account_receivable_payments');
    }
}
