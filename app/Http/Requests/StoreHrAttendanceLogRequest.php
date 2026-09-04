<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\HrManagement\Enums\HrAttendanceStatus;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class StoreHrAttendanceLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(HrManagementAuthorization::class)->allows($this->user(), HrManagementAuthorization::ATTENDANCE_MANAGE);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'hr_person_id' => ['required', 'string', 'exists:hr_people,id'],
            'attendance_date' => ['required', 'date'],
            'status' => ['required', Rule::enum(HrAttendanceStatus::class)],
            'started_at' => ['nullable', 'string'],
            'ended_at' => ['nullable', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
