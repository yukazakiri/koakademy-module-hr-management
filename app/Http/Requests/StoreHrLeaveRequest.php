<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\HrManagement\Enums\HrLeaveDayType;
use Modules\HrManagement\Models\HrPerson;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class StoreHrLeaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        $personId = $this->input('hr_person_id');
        $person = $personId ? HrPerson::find($personId) : null;

        return app(HrManagementAuthorization::class)->allows(
            $this->user(),
            HrManagementAuthorization::LEAVE_VIEW,
            $person,
            supportsSelfAccess: true
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'hr_person_id' => ['required', 'string', 'exists:hr_people,id'],
            'hr_leave_type_id' => ['required', 'string', 'exists:hr_leave_types,id'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after_or_equal:starts_on'],
            'day_type' => ['required', Rule::enum(HrLeaveDayType::class)],
            'requested_days' => ['required', 'numeric', 'min:0.5'],
            'reason' => ['required', 'string', 'max:500'],
        ];
    }
}
