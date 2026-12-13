<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public const STATUS_ACTIF = 'Actif';
    public const STATUS_INACTIF = 'Inactif';

    public const STATUSES = [
        self::STATUS_ACTIF,
        self::STATUS_INACTIF,
    ];

    protected $fillable = [
        'name',
        'reference',
        'description',
        'available_quantity',
        'warranty_info',
        'maintenance_info',
        'status',
    ];

    public function purchases(): HasMany
    {
        return $this->hasMany(HotelPurchase::class);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIF;
    }
}
