<?php

declare(strict_types=1);

namespace Modules\HrManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\HrManagement\Database\Factories\HrPersonFactory;
use Modules\HrManagement\Enums\HrPersonStatus;
use Modules\HrManagement\Enums\HrPersonType;

final class HrPerson extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected $table = 'hr_people';

    protected $fillable = [
        'user_id',
        'student_id',
        'supervisor_hr_person_id',
        'person_type',
        'status',
        'email',
        'first_name',
        'middle_name',
        'last_name',
        'name_suffix',
        'preferred_name',
        'school_name',
        'department_name',
        'program_name',
        'year_level',
        'ojt_school_name',
        'ojt_program_name',
        'ojt_coordinator_name',
        'ojt_coordinator_email',
        'ojt_started_on',
        'ojt_ended_on',
        'ojt_required_minutes',
        'employee_code',
        'job_title',
        'employment_type',
        'employment_started_on',
        'employment_ended_on',
        'work_email',
        'work_location',
    ];

    protected $attributes = [
        'person_type' => 'employee',
        'status' => 'active',
    ];

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(self::class, 'supervisor_hr_person_id');
    }

    public function directReports(): HasMany
    {
        return $this->hasMany(self::class, 'supervisor_hr_person_id');
    }

    public function attendanceLogs(): HasMany
    {
        return $this->hasMany(HrAttendanceLog::class);
    }

    public function attendanceCorrections(): HasMany
    {
        return $this->hasMany(HrAttendanceCorrection::class);
    }

    public function leaveBalances(): HasMany
    {
        return $this->hasMany(HrLeaveBalance::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(HrLeaveRequest::class);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(HrEvaluation::class);
    }

    protected function casts(): array
    {
        return [
            'person_type' => HrPersonType::class,
            'status' => HrPersonStatus::class,
            'user_id' => 'integer',
            'student_id' => 'integer',
            'ojt_started_on' => 'date',
            'ojt_ended_on' => 'date',
            'ojt_required_minutes' => 'integer',
            'employment_started_on' => 'date',
            'employment_ended_on' => 'date',
        ];
    }

    protected static function newFactory(): HrPersonFactory
    {
        return HrPersonFactory::new();
    }
}
