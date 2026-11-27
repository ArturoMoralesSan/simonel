<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lectura de notificaciones por usuario: marcar como leídas ya no las
 * marca para todos.
 */
class CreateNotificationUserTable extends Migration
{
    public function up()
    {
        Schema::create('notification_user', function (Blueprint $table) {
            $table->unsignedBigInteger('notification_id');
            $table->unsignedInteger('user_id');
            $table->timestamp('read_at')->useCurrent();

            $table->primary(['notification_id', 'user_id']);

            $table->foreign('notification_id')
                ->references('id')->on('notifications')
                ->cascadeOnDelete();

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notification_user');
    }
}
