<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateCustomersTable extends Migration
{
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('user_id');
            $table->string('business_name', 255)->nullable();
            $table->string('rfc', 255)->nullable();
            $table->string('trade_name', 255)->nullable();
            $table->string('tax_regime', 255)->nullable();
            $table->string('contact', 255)->nullable();
            $table->string('phone', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('street', 255)->nullable();
            $table->string('ext_number', 255)->nullable();
            $table->string('int_number', 255)->nullable();
            $table->string('between_streets', 255)->nullable();
            $table->string('and_street', 255)->nullable();
            $table->string('country', 255)->nullable()->default('MEX. México');
            $table->string('state', 255)->nullable();
            $table->string('municipality', 255)->nullable();
            $table->string('population', 255)->nullable();
            $table->string('colony', 255)->nullable();
            $table->string('postal_code', 255)->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->enum('customer_type', ['mayorista', 'minorista'])->default('minorista');
            $table->timestamp('deleted_at', 0)->nullable();
            $table->integer('seller_id')->nullable();
            $table->unique('user_id', 'customers_user_id_unique');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb3';
            $table->collation = 'utf8mb3_unicode_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('customers');
    }
}
