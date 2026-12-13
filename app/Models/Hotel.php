<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    public const STATUS_ACTIF = 'Actif';
    public const STATUS_INACTIF = 'Inactif';
    public const STATUS_POTENTIEL = 'Potentiel';

    public const STATUSES = [
        self::STATUS_ACTIF,
        self::STATUS_INACTIF,
        self::STATUS_POTENTIEL,
    ];

    protected $fillable = [
        'name',
        'city',
        'address',
        'category',
        'contact_name',
        'phone',
        'email',
        'assigned_agent_id',
        'status',
        'notes',
    ];

    public function assignedAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_agent_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(HotelPurchase::class)->orderByDesc('purchased_at')->orderByDesc('id');
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(HotelReminder::class)->orderBy('remind_at');
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIF;
    }
}
