<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_id',
        'field_member_id',
        'area_id',
        'assigned_delivery_id',
        'status',
        'subtotal',
        'total_coins',
        'delivery_address',
        'delivery_confirmed_at',
        'delivery_verification_method',
        'delivery_otp',
        'otp_expires_at',
        'notes',
        'order_date',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'total_coins' => 'decimal:2',
        'order_date' => 'date',
        'delivery_confirmed_at' => 'datetime',
        'otp_expires_at' => 'datetime',
    ];

    public const STATUSES = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'preparing' => 'Preparing',
        'ready' => 'Ready',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function fieldMember(): BelongsTo
    {
        return $this->belongsTo(User::class, 'field_member_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function deliveryStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_delivery_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD-' . date('Ymd');
        $last = static::whereDate('created_at', today())->orderBy('id', 'desc')->first();
        $seq = $last ? (int) substr($last->order_number, -4) + 1 : 1;
        return $prefix . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    public function generateDeliveryOtp(): string
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->update([
            'delivery_otp' => $otp,
            'otp_expires_at' => now()->addMinutes(15),
        ]);
        return $otp;
    }

    public function verifyOtp(string $otp): bool
    {
        if ($this->delivery_otp !== $otp || $this->otp_expires_at?->isPast()) {
            return false;
        }
        $this->update([
            'status' => 'delivered',
            'delivery_confirmed_at' => now(),
            'delivery_verification_method' => 'otp',
            'delivery_otp' => null,
            'otp_expires_at' => null,
        ]);
        return true;
    }
}
