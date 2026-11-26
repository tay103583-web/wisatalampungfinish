<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_PENDING = 'pending';

    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_PAID = 'paid';

    public const PAYMENT_FAILED = 'failed';

    public const METHOD_QRIS = 'qris';

    public const METHOD_CASH = 'cash';

    protected $fillable = [
        'code',
        'user_id',
        'wisata_id',
        'wisata_nama',
        'visit_date',
        'quantity',
        'unit_price',
        'total_price',
        'status',
        'payment_method',
        'payment_status',
        'payment_reference',
        'qr_code_url',
        'payment_url',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'total_price' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wisata(): BelongsTo
    {
        return $this->belongsTo(Wisata::class);
    }
}
