<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_PREPARING = 'preparing';

    public const STATUS_READY = 'ready';

    public const STATUS_SERVED = 'served';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'branch_id',
        'table_session_id',
        'dining_table_id',
        'customer_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'order_no',
        'tracking_token',
        'idempotency_key',
        'source',
        'placed_by',
        'status',
        'note',
        'subtotal',
        'placed_at',
        'accepted_at',
        'preparing_at',
        'ready_at',
        'served_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'placed_at' => 'datetime',
            'accepted_at' => 'datetime',
            'preparing_at' => 'datetime',
            'ready_at' => 'datetime',
            'served_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function diningTable(): BelongsTo
    {
        return $this->belongsTo(DiningTable::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function nextStatus(): ?string
    {
        return match ($this->getAttribute('status')) {
            self::STATUS_PENDING, self::STATUS_ACCEPTED => self::STATUS_PREPARING,
            self::STATUS_PREPARING => self::STATUS_READY,
            self::STATUS_READY, self::STATUS_SERVED => self::STATUS_COMPLETED,
            default => null,
        };
    }

    public function totalAmount(): string
    {
        return number_format((float) $this->items()->sum('line_total'), 2, '.', '');
    }
}
