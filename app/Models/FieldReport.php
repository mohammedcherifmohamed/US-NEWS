<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FieldReport extends Model
{
    public const STATUS_BROUILLON = 'Brouillon';
    public const STATUS_A_VALIDER = 'À valider';
    public const STATUS_A_CORRIGER = 'À corriger';
    public const STATUS_VALIDE = 'Validé';

    public const STATUSES = [
        self::STATUS_BROUILLON,
        self::STATUS_A_VALIDER,
        self::STATUS_A_CORRIGER,
        self::STATUS_VALIDE,
    ];

    protected $fillable = [
        'number',
        'delivery_id',
        'employee_id',
        'hotel_id',
        'report_date',
        'quantity',
        'client_feedback',
        'observations',
        'status',
        'commercial_comment',
        'correction_reason',
        'validated_by',
        'validated_at',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'validated_at' => 'datetime',
        ];
    }

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(Delivery::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(FieldReportAttachment::class);
    }

    public function isValidated(): bool
    {
        return $this->status === self::STATUS_VALIDE;
    }

    public function canBeEditedBy(User $user): bool
    {
        if ($this->isValidated()) {
            return false;
        }

        return $this->employee_id === $user->id
            && in_array($this->status, [self::STATUS_BROUILLON, self::STATUS_A_CORRIGER], true);
    }

    public static function generateNumber(): string
    {
        $nextId = (int) self::max('id') + 1;

        return 'RAP-' . str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);
    }
}
