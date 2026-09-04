<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\HrManagement\Enums\HrAttendanceStatus;
use Modules\HrManagement\Models\HrAttendanceLog;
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
            'hr_attendance_log_id' => [
                'nullable',
                'string',
                Rule::exists('hr_attendance_logs', 'id')->where(
                    fn ($query) => $query->where('hr_person_id', (string) $this->input('hr_person_id'))
                ),
            ],
            'attendance_date' => ['required', 'date'],
            'requested_started_at' => ['nullable', 'string'],
            'requested_ended_at' => ['nullable', 'string'],
            'reason' => ['required', 'string', 'max:500'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $logId = $this->input('hr_attendance_log_id');

            if (! is_string($logId) || $logId === '') {
                return;
            }

            $log = HrAttendanceLog::find($logId);

            if ($log === null) {
                return;
            }

            $submittedDate = (string) $this->input('attendance_date');
            $logDate = $log->attendance_date instanceof \DateTimeInterface
                ? $log->attendance_date->format('Y-m-d')
                : (string) $log->attendance_date;

            if ($submittedDate !== '' && $logDate !== $submittedDate) {
                $validator->errors()->add('hr_attendance_log_id', 'The selected attendance log does not match the correction date.');
            }
        });
    }
}
