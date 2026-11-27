<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    // "read" queda por compatibilidad; la lectura real es por usuario
    // en la tabla notification_user.
    protected $fillable = ['message', 'read'];

    public function readers()
    {
        return $this->belongsToMany(User::class, 'notification_user')
            ->withPivot('read_at');
    }

    public function scopeUnreadBy($query, $userId)
    {
        return $query->whereDoesntHave('readers', function ($q) use ($userId) {
            $q->where('users.id', $userId);
        });
    }
}
