<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateDashboardSubmenusTable extends Migration
{
    public function up()
    {
        Schema::create('dashboard_submenus', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 50);
            $table->string('icon', 50);
            $table->unsignedTinyInteger('order')->default(1);
            $table->unsignedInteger('section_id');
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->unique(['name', 'section_id'], 'dashboard_submenus_name_section_id_unique');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb3';
            $table->collation = 'utf8mb3_unicode_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('dashboard_submenus');
    }
}
