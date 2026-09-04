<?php

declare(strict_types=1);

namespace Modules\HrManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\HrManagement\Enums\HrAttendanceStatus;
use Modules\HrManagement\Models\HrAttendanceLog;
use Modules\HrManagement\Models\HrPerson;

final class HrAttendanceLogFactory extends Factory
{
    protected $model = HrAttendanceLog::class;

    public function definition(): array
    {
        return [
            'hr_person_id' => HrPerson::factory(),
            'attendance_date' => fake()->unique()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'started_at' => '08:00:00',
            'ended_at' => '17:00:00',
            'recorded_minutes' => 480,
            'status' => HrAttendanceStatus::Present,
            'source' => 'manual',
            'notes' => null,
            'recorded_by' => null,
        ];
    }
}
