<?php

declare(strict_types=1);

namespace Modules\HrManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\HrManagement\Models\HrLeaveBalance;
use Modules\HrManagement\Models\HrLeaveType;
use Modules\HrManagement\Models\HrPerson;

final class HrLeaveBalanceFactory extends Factory
{
    protected $model = HrLeaveBalance::class;

    public function definition(): array
    {
        return [
            'hr_person_id' => HrPerson::factory(),
            'hr_leave_type_id' => HrLeaveType::factory(),
            'period_year' => (int) now()->format('Y'),
            'available_days' => 5,
            'used_days' => 0,
            'remaining_days' => 5,
        ];
    }
}
