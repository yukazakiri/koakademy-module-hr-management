<?php

declare(strict_types=1);

namespace Modules\HrManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\HrManagement\Models\HrLeaveType;

final class HrLeaveTypeFactory extends Factory
{
    protected $model = HrLeaveType::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'code' => Str::upper(Str::slug($name, '_')).'_'.fake()->unique()->numberBetween(1, 99999),
            'is_active' => true,
            'description' => fake()->optional()->sentence(),
        ];
    }
}
