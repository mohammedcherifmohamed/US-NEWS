<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelReminder extends Model
{
    protected $fillable = [
        'hotel_id',
        'user_id',
        'remind_at',
        'note',
        'is_done',
        'done_at',
    ];

    protected function casts(): array
    {
        return [
            'remind_at' => 'date',
            'is_done' => 'boolean',
            'done_at' => 'datetime',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
