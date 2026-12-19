<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class StoreHrLeaveTypeRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:50', Rule::unique('hr_leave_types', 'code')->whereNull('deleted_at')],
            'is_active' => ['boolean'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
