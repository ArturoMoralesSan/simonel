<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Generada desde la base existente (ver SchemaBaseline).
 */
class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('username', 255)->nullable();
            $table->string('name', 255)->nullable();
            $table->string('last_name', 255)->nullable();
            $table->string('avatar', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->timestamp('email_verified_at', 0)->nullable();
            $table->string('password', 255)->nullable();
            $table->string('provider', 255)->nullable();
            $table->string('provider_id', 255)->nullable();
            $table->unsignedInteger('role_id')->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->timestamp('deleted_at', 0)->nullable();
            $table->unique('email', 'users_email_unique');
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb3';
            $table->collation = 'utf8mb3_unicode_ci';
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}
