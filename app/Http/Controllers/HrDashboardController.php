<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\HrManagement\Enums\HrPersonStatus;
use Modules\HrManagement\Enums\HrPersonType;
use Modules\HrManagement\Models\HrAttendanceCorrection;
use Modules\HrManagement\Models\HrEvaluation;
use Modules\HrManagement\Models\HrLeaveRequest;
use Modules\HrManagement\Models\HrPerson;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class HrDashboardController
{
    public function __construct(
        private readonly HrManagementAuthorization $authorization,
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('HrManagement/Index', [
            'user' => [
                'name' => data_get($user, 'name'),
                'email' => data_get($user, 'email'),
            ],
            'counts' => [
                'active_employees' => HrPerson::where('person_type', HrPersonType::Employee)
                    ->where('status', HrPersonStatus::Active)
                    ->count(),
                'internal_ojt' => HrPerson::where('person_type', HrPersonType::InternalOjt)
                    ->where('status', HrPersonStatus::Active)
                    ->count(),
                'external_ojt' => HrPerson::where('person_type', HrPersonType::ExternalOjt)
                    ->where('status', HrPersonStatus::Active)
                    ->count(),
                'pending_corrections' => HrAttendanceCorrection::where('status', 'pending')->count(),
                'pending_leave' => HrLeaveRequest::where('status', 'pending')->count(),
                'pending_evaluations' => HrEvaluation::where('status', 'submitted')->count(),
            ],
            'permissions' => [
                'can_manage_people' => $this->authorization->allows($user, HrManagementAuthorization::PEOPLE_CREATE),
                'can_approve_attendance' => $this->authorization->allows($user, HrManagementAuthorization::ATTENDANCE_APPROVE),
                'can_approve_leave' => $this->authorization->allows($user, HrManagementAuthorization::LEAVE_APPROVE),
                'can_finalize_evaluations' => $this->authorization->allows($user, HrManagementAuthorization::EVALUATIONS_FINALIZE),
            ],
        ]);
    }
}
