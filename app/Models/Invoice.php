<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    public const STATUS_NON_REGLEE = 'Non réglée';
    public const STATUS_REGLEE = 'Réglée';

    public const STATUSES = [
        self::STATUS_NON_REGLEE,
        self::STATUS_REGLEE,
    ];

    protected $fillable = [
        'code',
        'status',
        'hotel_id',
        'attachment_path',
        'attachment_name',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_REGLEE;
    }
}
