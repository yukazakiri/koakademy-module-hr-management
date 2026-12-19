<?php

declare(strict_types=1);

namespace Modules\HrManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\HrManagement\Enums\HrLeaveDayType;
use Modules\HrManagement\Enums\HrLeaveRequestStatus;
use Modules\HrManagement\Models\HrLeaveRequest;
use Modules\HrManagement\Models\HrLeaveType;
use Modules\HrManagement\Models\HrPerson;

final class HrLeaveRequestFactory extends Factory
{
    protected $model = HrLeaveRequest::class;

    public function definition(): array
    {
        $startsOn = now()->addDays(7)->toDateString();

        return [
            'hr_person_id' => HrPerson::factory(),
            'hr_leave_type_id' => HrLeaveType::factory(),
            'starts_on' => $startsOn,
            'ends_on' => $startsOn,
            'day_type' => HrLeaveDayType::FullDay,
            'requested_days' => 1,
            'reason' => fake()->sentence(),
            'status' => HrLeaveRequestStatus::Pending,
            'requested_by' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'review_notes' => null,
        ];
    }
}
