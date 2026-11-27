<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    /**
     * Notificaciones que el usuario actual todavía no ha leído.
     */
    public function index()
    {
        return response()->json(
            Notification::unreadBy(Auth::id())
                ->latest()
                ->limit(100)
                ->get(['id', 'message', 'created_at'])
        );
    }

    /**
     * Marca como leídas solo para el usuario actual.
     */
    public function markAsRead()
    {
        $userId = Auth::id();
        $now = now();

        $rows = Notification::unreadBy($userId)
            ->pluck('id')
            ->map(fn ($id) => [
                'notification_id' => $id,
                'user_id' => $userId,
                'read_at' => $now,
            ])
            ->all();

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('notification_user')->insertOrIgnore($chunk);
        }

        return response()->json(['message' => 'Notificaciones marcadas como leídas']);
    }
}
