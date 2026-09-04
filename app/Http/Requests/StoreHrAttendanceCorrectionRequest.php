<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\HrManagement\Enums\HrAttendanceStatus;
use Modules\HrManagement\Models\HrPerson;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class StoreHrAttendanceCorrectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $personId = $this->input('hr_person_id');
        $person = $personId ? HrPerson::find($personId) : null;

        return app(HrManagementAuthorization::class)->allows(
            $this->user(),
            HrManagementAuthorization::ATTENDANCE_VIEW,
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
            'hr_attendance_log_id' => ['nullable', 'string', 'exists:hr_attendance_logs,id'],
            'attendance_date' => ['required', 'date'],
            'requested_started_at' => ['nullable', 'string'],
            'requested_ended_at' => ['nullable', 'string'],
            'reason' => ['required', 'string', 'max:500'],
        ];
    }
}
