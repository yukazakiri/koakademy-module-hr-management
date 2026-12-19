<?php

declare(strict_types=1);

namespace Modules\HrManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\HrManagement\Enums\HrEvaluationStatus;
use Modules\HrManagement\Models\HrEvaluation;
use Modules\HrManagement\Models\HrEvaluationTemplate;
use Modules\HrManagement\Models\HrPerson;

final class HrEvaluationFactory extends Factory
{
    protected $model = HrEvaluation::class;

    public function definition(): array
    {
        return [
            'hr_person_id' => HrPerson::factory(),
            'hr_evaluation_template_id' => HrEvaluationTemplate::factory(),
            'evaluator_id' => null,
            'evaluation_date' => now()->toDateString(),
            'status' => HrEvaluationStatus::Draft,
            'score' => null,
            'responses' => [],
            'summary' => null,
            'submitted_at' => null,
            'reviewed_at' => null,
        ];
    }
}
