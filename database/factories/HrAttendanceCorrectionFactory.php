<?php

declare(strict_types=1);

namespace Modules\HrManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\HrManagement\Enums\HrCorrectionStatus;
use Modules\HrManagement\Models\HrAttendanceCorrection;
use Modules\HrManagement\Models\HrAttendanceLog;
use Modules\HrManagement\Models\HrPerson;

final class HrAttendanceCorrectionFactory extends Factory
{
    protected $model = HrAttendanceCorrection::class;

    public function definition(): array
    {
        return [
            'hr_attendance_log_id' => HrAttendanceLog::factory(),
            'hr_person_id' => HrPerson::factory(),
            'attendance_date' => now()->toDateString(),
            'requested_started_at' => '08:00:00',
            'requested_ended_at' => '17:00:00',
            'reason' => fake()->sentence(),
            'status' => HrCorrectionStatus::Pending,
            'requested_by' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'review_notes' => null,
        ];
    }
}
