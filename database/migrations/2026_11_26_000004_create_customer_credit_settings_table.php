<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateCustomerCreditSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('customer_credit_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('customer_id');
            $table->boolean('enabled')->nullable()->default(0);
            $table->decimal('credit_limit', 12, 2)->nullable()->default('0.00');
            $table->integer('credit_days')->nullable()->default(0);
            $table->boolean('block_on_debt')->nullable()->default(1);
            $table->boolean('allow_over_limit')->nullable()->default(0);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('authorized_by')->nullable();
            $table->dateTime('authorized_at', 0)->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->timestamp('deleted_at', 0)->nullable();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('customer_credit_settings');
    }
}
