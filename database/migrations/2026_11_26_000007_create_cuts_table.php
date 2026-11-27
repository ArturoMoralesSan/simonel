<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateCutsTable extends Migration
{
    public function up()
    {
        Schema::create('cuts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->string('key_name', 255);
            $table->string('cost', 20)->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->string('measure', 50)->nullable();
            $table->unique('key_name', 'cuts_key_name_unique');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb3';
            $table->collation = 'utf8mb3_unicode_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('cuts');
    }
}
