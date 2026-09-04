<?php

declare(strict_types=1);

namespace Modules\HrManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\HrManagement\Database\Factories\HrLeaveRequestFactory;
use Modules\HrManagement\Enums\HrLeaveDayType;
use Modules\HrManagement\Enums\HrLeaveRequestStatus;

final class HrLeaveRequest extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected $table = 'hr_leave_requests';

    protected $fillable = [
        'hr_person_id',
        'hr_leave_type_id',
        'starts_on',
        'ends_on',
        'day_type',
        'requested_days',
        'reason',
        'status',
        'requested_by',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(HrPerson::class, 'hr_person_id');
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(HrLeaveType::class, 'hr_leave_type_id');
    }

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'day_type' => HrLeaveDayType::class,
            'requested_days' => 'decimal:2',
            'status' => HrLeaveRequestStatus::class,
            'requested_by' => 'integer',
            'reviewed_by' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function newFactory(): HrLeaveRequestFactory
    {
        return HrLeaveRequestFactory::new();
    }
}
