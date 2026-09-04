<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\HrManagement\Enums\HrPersonStatus;
use Modules\HrManagement\Enums\HrPersonType;
use Modules\HrManagement\Models\HrPerson;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class UpdateHrPersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        $person = $this->route('person');

        return app(HrManagementAuthorization::class)->allows($this->user(), HrManagementAuthorization::PEOPLE_UPDATE, $person);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var HrPerson|string $person */
        $person = $this->route('person');
        $personId = $person instanceof HrPerson ? $person->getKey() : $person;

        return [
            'first_name' => ['sometimes', 'required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['sometimes', 'required', 'string', 'max:100'],
            'name_suffix' => ['nullable', 'string', 'max:20'],
            'preferred_name' => ['nullable', 'string', 'max:100'],
            'email' => ['sometimes', 'required', 'email', 'max:255'],
            'person_type' => ['sometimes', 'required', Rule::enum(HrPersonType::class)],
            'status' => ['nullable', Rule::enum(HrPersonStatus::class)],
            'user_id' => [
                'nullable',
                'integer',
                Rule::unique('hr_people', 'user_id')->ignore($personId)->whereNull('deleted_at'),
            ],
            'student_id' => [
                'nullable',
                'integer',
                Rule::unique('hr_people', 'student_id')->ignore($personId)->whereNull('deleted_at'),
            ],
            'supervisor_hr_person_id' => ['nullable', 'string', 'exists:hr_people,id'],
            'school_name' => ['nullable', 'string', 'max:255'],
            'department_name' => ['nullable', 'string', 'max:255'],
            'program_name' => ['nullable', 'string', 'max:255'],
            'year_level' => ['nullable', 'string', 'max:50'],
            'ojt_school_name' => ['nullable', 'string', 'max:255'],
            'ojt_program_name' => ['nullable', 'string', 'max:255'],
            'ojt_coordinator_name' => ['nullable', 'string', 'max:255'],
            'ojt_coordinator_email' => ['nullable', 'email', 'max:255'],
            'ojt_started_on' => ['nullable', 'date'],
            'ojt_ended_on' => ['nullable', 'date', 'after_or_equal:ojt_started_on'],
            'ojt_required_minutes' => ['nullable', 'integer', 'min:0'],
            'employee_code' => ['nullable', 'string', 'max:50'],
            'job_title' => ['nullable', 'string', 'max:150'],
            'employment_type' => ['nullable', 'string', 'max:50'],
            'employment_started_on' => ['nullable', 'date'],
            'employment_ended_on' => ['nullable', 'date', 'after_or_equal:employment_started_on'],
            'work_email' => ['nullable', 'email', 'max:255'],
            'work_location' => ['nullable', 'string', 'max:100'],
        ];
    }
}
