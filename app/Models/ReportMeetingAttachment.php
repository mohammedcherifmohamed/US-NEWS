<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportMeetingAttachment extends Model
{
    public const TYPE_PROFORMA = 'proforma';
    public const TYPE_FACTURE = 'facture';
    public const TYPE_AUTRE = 'autre';

    protected $fillable = [
        'report_meeting_id',
        'type',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(ReportMeeting::class, 'report_meeting_id');
    }
}
