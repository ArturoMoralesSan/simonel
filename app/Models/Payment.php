<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    /**
     * key_name del método de pago a crédito (genera cuenta por cobrar).
     */
    const CREDIT_KEY = 'credito-simonel';

    protected static $creditIdCache = null;

    public static function isCredit($paymentId): bool
    {
        if (static::$creditIdCache === null) {
            static::$creditIdCache = (int) static::where('key_name', self::CREDIT_KEY)->value('id');
        }

        return static::$creditIdCache > 0
            && (int) $paymentId === static::$creditIdCache;
    }

    /**
     * A permission can be applied to many studies.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function sales()
    {
        return $this->belongsToMany(Sale::class, 'payment_sale')
        ->withPivot('cost')
        ->withTimestamps();
    }
}
