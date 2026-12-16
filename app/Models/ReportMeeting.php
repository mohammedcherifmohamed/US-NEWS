<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportMeeting extends Model
{
    protected $fillable = [
        'field_report_id',
        'client_id',
        'meeting_at',
        'details',
        'notes',
        'total_income',
    ];

    protected function casts(): array
    {
        return [
            'meeting_at' => 'datetime',
            'total_income' => 'decimal:2',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(FieldReport::class, 'field_report_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReportMeetingAttachment::class);
    }

    public function proformas(): HasMany
    {
        return $this->hasMany(ReportMeetingAttachment::class)->where('type', 'proforma');
    }

    public function factures(): HasMany
    {
        return $this->hasMany(ReportMeetingAttachment::class)->where('type', 'facture');
    }
}
