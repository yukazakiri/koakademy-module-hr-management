<?php

declare(strict_types=1);

namespace Modules\HrManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\HrManagement\Database\Factories\HrAttendanceCorrectionFactory;
use Modules\HrManagement\Enums\HrCorrectionStatus;

final class HrAttendanceCorrection extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected $table = 'hr_attendance_corrections';

    protected $fillable = [
        'hr_attendance_log_id',
        'hr_person_id',
        'attendance_date',
        'requested_started_at',
        'requested_ended_at',
        'reason',
        'status',
        'requested_by',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
    ];

    public function attendanceLog(): BelongsTo
    {
        return $this->belongsTo(HrAttendanceLog::class, 'hr_attendance_log_id');
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(HrPerson::class, 'hr_person_id');
    }

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'requested_by' => 'integer',
            'reviewed_by' => 'integer',
            'reviewed_at' => 'datetime',
            'status' => HrCorrectionStatus::class,
        ];
    }

    protected static function newFactory(): HrAttendanceCorrectionFactory
    {
        return HrAttendanceCorrectionFactory::new();
    }
}
