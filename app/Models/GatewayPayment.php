<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GatewayPayment extends Model
{
    use HasFactory;

    const string STATUS_NEW = 'new';
    const string STATUS_PENDING = 'pending';
    const string STATUS_COMPLETED = 'completed';
    const string STATUS_EXPIRED = 'expired';
    const string STATUS_REJECTED = 'rejected';
    const string STATUS_CREATED = 'created';
    const string STATUS_INPROGRESS = 'inprogress';
    const string STATUS_PAID = 'paid';

    const STATUSES = [
        'gatewayOne' => [
            self::STATUS_NEW,
            self::STATUS_PENDING,
            self::STATUS_COMPLETED,
            self::STATUS_EXPIRED,
            self::STATUS_REJECTED
        ],
        'gatewayTwo' => [
            self::STATUS_CREATED,
            self::STATUS_INPROGRESS,
            self::STATUS_PAID,
            self::STATUS_EXPIRED,
            self::STATUS_REJECTED
        ]
    ];

    protected $fillable = [
        'gateway',
        'payment_id',
        'status',
        'amount',
        'amount_paid',
        'status_updated_at',
    ];

    // Для упрощения
    public static function getRandomPayment(string $gateway)
    {
        return self::where('gateway', $gateway)->inRandomOrder()->first();
    }

    public function changeStatus(): bool
    {
        $this->status = self::getRandomStatus($this->gateway);
        $this->status_updated_at = now();

        return $this->save();
    }

    public static function getTotalTodaySum(string $gateway): int
    {
        return self::select('amount_paid')
            ->where('gateway', $gateway)
            ->whereRaw('DATE(status_updated_at) = CURDATE()')
            ->sum('amount_paid');
    }

    private static function getRandomStatus(string $gateway): string
    {
        return self::STATUSES[$gateway][array_rand(self::STATUSES[$gateway])];
    }
}
