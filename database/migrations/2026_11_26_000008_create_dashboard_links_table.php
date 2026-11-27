<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateDashboardLinksTable extends Migration
{
    public function up()
    {
        Schema::create('dashboard_links', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 60);
            $table->string('route', 255);
            $table->unsignedTinyInteger('order')->default(1);
            $table->unsignedInteger('submenu_id');
            $table->unsignedInteger('permission_id')->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->unique(['name', 'submenu_id'], 'dashboard_links_name_submenu_id_unique');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb3';
            $table->collation = 'utf8mb3_unicode_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('dashboard_links');
    }
}
