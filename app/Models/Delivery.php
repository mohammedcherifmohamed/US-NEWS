<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Delivery extends Model
{
    public const STATUS_EN_ATTENTE = 'En attente';
    public const STATUS_ASSIGNEE = 'Assignée';
    public const STATUS_EN_COURS = 'En cours';
    public const STATUS_LIVREE = 'Livrée';
    public const STATUS_ECHEC = 'Échec';
    public const STATUS_REPORTEE = 'Reportée';

    public const STATUSES = [
        self::STATUS_EN_ATTENTE,
        self::STATUS_ASSIGNEE,
        self::STATUS_EN_COURS,
        self::STATUS_LIVREE,
        self::STATUS_ECHEC,
        self::STATUS_REPORTEE,
    ];

    public const ALLOWED_TRANSITIONS = [
        self::STATUS_EN_ATTENTE => [self::STATUS_ASSIGNEE, self::STATUS_EN_COURS, self::STATUS_REPORTEE, self::STATUS_ECHEC],
        self::STATUS_ASSIGNEE => [self::STATUS_EN_COURS, self::STATUS_LIVREE, self::STATUS_ECHEC, self::STATUS_REPORTEE, self::STATUS_EN_ATTENTE],
        self::STATUS_EN_COURS => [self::STATUS_LIVREE, self::STATUS_ECHEC, self::STATUS_REPORTEE],
        self::STATUS_REPORTEE => [self::STATUS_ASSIGNEE, self::STATUS_EN_COURS, self::STATUS_LIVREE, self::STATUS_ECHEC],
        self::STATUS_ECHEC => [self::STATUS_ASSIGNEE, self::STATUS_EN_COURS, self::STATUS_REPORTEE],
        self::STATUS_LIVREE => [],
    ];

    protected $fillable = [
        'number',
        'hotel_id',
        'product_id',
        'quantity',
        'planned_date',
        'assigned_employee_id',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'planned_date' => 'date',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function assignedEmployee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_employee_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(DeliveryHistory::class)->orderByDesc('created_at')->orderByDesc('id');
    }

    public function proofs(): HasMany
    {
        return $this->hasMany(DeliveryProof::class)->orderByDesc('created_at');
    }

    public function canTransitionTo(string $newStatus): bool
    {
        if ($newStatus === $this->status) {
            return true;
        }

        $allowed = self::ALLOWED_TRANSITIONS[$this->status] ?? [];

        return in_array($newStatus, $allowed, true);
    }

    public static function generateNumber(): string
    {
        $nextId = (int) self::max('id') + 1;

        return 'DEL-' . str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);
    }
}
