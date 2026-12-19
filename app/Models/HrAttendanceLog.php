<?php

declare(strict_types=1);

namespace Modules\HrManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\HrManagement\Database\Factories\HrAttendanceLogFactory;
use Modules\HrManagement\Enums\HrAttendanceStatus;

final class HrAttendanceLog extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected $table = 'hr_attendance_logs';

    protected $fillable = [
        'hr_person_id',
        'attendance_date',
        'started_at',
        'ended_at',
        'recorded_minutes',
        'status',
        'source',
        'notes',
        'recorded_by',
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(HrPerson::class, 'hr_person_id');
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(HrAttendanceCorrection::class);
    }

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'recorded_minutes' => 'integer',
            'recorded_by' => 'integer',
            'status' => HrAttendanceStatus::class,
        ];
    }

    protected static function newFactory(): HrAttendanceLogFactory
    {
        return HrAttendanceLogFactory::new();
    }
}
