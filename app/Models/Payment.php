<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'gateway',
        'payment_id',
        'status',
        'amount',
        'amount_paid',
        'status_updated_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function updateStatus(int $id, string $gateway, string $status, int $timestamp): bool
    {
        return self::where('payment_id', $id)
            ->where('gateway', $gateway)
            ->update([
                'status' => $status,
                'status_updated_at' => date("Y-m-d H:i:s", $timestamp),
            ]);
    }
}
