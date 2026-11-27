<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreatePaymentSaleTable extends Migration
{
    public function up()
    {
        Schema::create('payment_sale', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('payment_id');
            $table->unsignedBigInteger('sale_id');
            $table->double('cost', 8, 2);
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb3';
            $table->collation = 'utf8mb3_unicode_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_sale');
    }
}
