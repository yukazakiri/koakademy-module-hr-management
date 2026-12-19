<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class StoreHrEvaluationTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(HrManagementAuthorization::class)->allows($this->user(), HrManagementAuthorization::EVALUATIONS_TEMPLATES_MANAGE);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:50', Rule::unique('hr_evaluation_templates', 'code')->whereNull('deleted_at')],
            'person_type' => ['nullable', 'string'],
            'criteria' => ['required', 'array', 'min:1'],
            'criteria.*.key' => ['required', 'string'],
            'criteria.*.label' => ['required', 'string'],
            'criteria.*.scale_min' => ['nullable', 'integer'],
            'criteria.*.scale_max' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ];
    }
}
