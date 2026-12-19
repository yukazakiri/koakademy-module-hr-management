<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HrManagement\Models\HrEvaluation;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class UpdateHrEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var HrEvaluation $evaluation */
        $evaluation = $this->route('evaluation');
        $person = $evaluation ? $evaluation->person : null;

        return app(HrManagementAuthorization::class)->allows(
            $this->user(),
            HrManagementAuthorization::EVALUATIONS_SUBMIT,
            $person
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'responses' => ['required', 'array'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'score' => ['nullable', 'numeric', 'min:1', 'max:5'],
        ];
    }
}
