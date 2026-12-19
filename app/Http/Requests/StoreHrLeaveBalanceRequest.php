<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class StoreHrLeaveBalanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(HrManagementAuthorization::class)->allows($this->user(), HrManagementAuthorization::LEAVE_MANAGE);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'hr_person_id' => ['required', 'string', 'exists:hr_people,id'],
            'hr_leave_type_id' => ['required', 'string', 'exists:hr_leave_types,id'],
            'period_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'available_days' => ['required', 'numeric', 'min:0'],
            'used_days' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
