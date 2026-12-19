<?php

declare(strict_types=1);

namespace Modules\HrManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\HrManagement\Enums\HrPersonType;
use Modules\HrManagement\Models\HrEvaluationTemplate;

final class HrEvaluationTemplateFactory extends Factory
{
    protected $model = HrEvaluationTemplate::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => $name,
            'code' => Str::upper(Str::slug($name, '_')).'_'.fake()->unique()->numberBetween(1, 99999),
            'person_type' => HrPersonType::Employee,
            'criteria' => [
                ['key' => 'quality', 'label' => 'Quality', 'weight' => 50],
                ['key' => 'reliability', 'label' => 'Reliability', 'weight' => 50],
            ],
            'is_active' => true,
        ];
    }
}
