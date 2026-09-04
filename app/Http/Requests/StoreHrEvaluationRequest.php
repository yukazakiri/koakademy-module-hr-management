<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HrManagement\Models\HrPerson;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class StoreHrEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $personId = $this->input('hr_person_id');
        $person = $personId ? HrPerson::find($personId) : null;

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
            'hr_person_id' => ['required', 'string', 'exists:hr_people,id'],
            'hr_evaluation_template_id' => ['required', 'string', 'exists:hr_evaluation_templates,id'],
            'evaluation_date' => ['required', 'date'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'responses' => ['nullable', 'array'],
        ];
    }
}
