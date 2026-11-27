<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateSalesTable extends Migration
{
    public function up()
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->integer('seller_id');
            $table->boolean('is_paid')->default(0);
            $table->string('factura', 30)->nullable();
            $table->enum('status', ['quoted', 'ordered', 'accepted', 'paid', 'assortment', 'credit'])->default('quoted');
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->date('finish_date')->nullable();
            $table->decimal('gross_amount', 10, 4)->nullable();
            $table->decimal('total_sale_price', 10, 4)->nullable();
            $table->decimal('discount', 10, 4)->nullable();
            $table->decimal('iva', 10, 4)->nullable();
            $table->decimal('total_with_iva', 10, 4)->nullable();
            $table->string('letter', 100)->nullable();
            $table->text('comment')->nullable();
            $table->timestamp('deleted_at', 0)->nullable();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb3';
            $table->collation = 'utf8mb3_unicode_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales');
    }
}
