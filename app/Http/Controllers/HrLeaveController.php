<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\HrManagement\Enums\HrLeaveRequestStatus;
use Modules\HrManagement\Http\Requests\StoreHrLeaveBalanceRequest;
use Modules\HrManagement\Http\Requests\StoreHrLeaveRequest;
use Modules\HrManagement\Http\Requests\StoreHrLeaveTypeRequest;
use Modules\HrManagement\Models\HrLeaveBalance;
use Modules\HrManagement\Models\HrLeaveRequest;
use Modules\HrManagement\Models\HrLeaveType;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class HrLeaveController
{
    public function __construct(
        private readonly HrManagementAuthorization $authorization,
    ) {}

    public function index(Request $request): Response
    {
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::LEAVE_VIEW), 403);

        $requestsQuery = HrLeaveRequest::query()->with(['person', 'leaveType']);

        $userSupervisorId = data_get($request->user(), 'supervisor_hr_person_id');
        if (! $this->authorization->isSystemUser($request->user()) && data_get($request->user(), 'role') !== 'hr_manager' && $userSupervisorId !== null) {
            $requestsQuery->whereHas('person', fn ($q) => $q->where('supervisor_hr_person_id', $userSupervisorId));
        }

        if ($request->filled('status')) {
            $requestsQuery->where('status', $request->input('status'));
        }

        $requests = $requestsQuery->latest()->paginate(25)->withQueryString();
        $leaveTypes = HrLeaveType::where('is_active', true)->get();
        $balances = HrLeaveBalance::with(['person', 'leaveType'])->latest()->take(50)->get();

        return Inertia::render('HrManagement/Leave', [
            'requests' => $requests,
            'leave_types' => $leaveTypes,
            'balances' => $balances,
            'permissions' => [
                'can_manage' => $this->authorization->allows($request->user(), HrManagementAuthorization::LEAVE_MANAGE),
                'can_approve' => $this->authorization->allows($request->user(), HrManagementAuthorization::LEAVE_APPROVE),
                'can_override' => $this->authorization->allows($request->user(), HrManagementAuthorization::LEAVE_OVERRIDE),
            ],
        ]);
    }

    public function storeType(StoreHrLeaveTypeRequest $request): RedirectResponse
    {
        HrLeaveType::create($request->validated());

        return redirect()
            ->route('administrators.hr-management.leave.index')
            ->with('success', 'Leave type created successfully.');
    }

    public function storeBalance(StoreHrLeaveBalanceRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $available = (float) $validated['available_days'];
        $used = (float) ($validated['used_days'] ?? 0);
        $validated['used_days'] = $used;
        $validated['remaining_days'] = max(0, $available - $used);

        HrLeaveBalance::updateOrCreate(
            [
                'hr_person_id' => $validated['hr_person_id'],
                'hr_leave_type_id' => $validated['hr_leave_type_id'],
                'period_year' => $validated['period_year'],
            ],
            $validated
        );

        return redirect()
            ->route('administrators.hr-management.leave.index')
            ->with('success', 'Leave balance saved successfully.');
    }

    public function storeRequest(StoreHrLeaveRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = HrLeaveRequestStatus::Pending;
        $validated['requested_by'] = data_get($request->user(), 'id');

        HrLeaveRequest::create($validated);

        return redirect()
            ->route('administrators.hr-management.leave.index')
            ->with('success', 'Leave request submitted.');
    }

    public function approveRequest(Request $request, HrLeaveRequest $leaveRequest): RedirectResponse
    {
        $person = $leaveRequest->person;
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::LEAVE_APPROVE, $person), 403);
        abort_unless($leaveRequest->status === HrLeaveRequestStatus::Pending, 400);

        // Deduct from balance
        $year = (int) date('Y', strtotime((string) $leaveRequest->starts_on));
        $balance = HrLeaveBalance::where('hr_person_id', $leaveRequest->hr_person_id)
            ->where('hr_leave_type_id', $leaveRequest->hr_leave_type_id)
            ->where('period_year', $year)
            ->first();

        if ($balance) {
            $used = (float) $balance->used_days + (float) $leaveRequest->requested_days;
            $remaining = max(0, (float) $balance->available_days - $used);
            $balance->update([
                'used_days' => $used,
                'remaining_days' => $remaining,
            ]);
        }

        $leaveRequest->update([
            'status' => HrLeaveRequestStatus::Approved,
            'reviewed_by' => data_get($request->user(), 'id'),
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('administrators.hr-management.leave.index')
            ->with('success', 'Leave request approved.');
    }

    public function rejectRequest(Request $request, HrLeaveRequest $leaveRequest): RedirectResponse
    {
        $person = $leaveRequest->person;
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::LEAVE_APPROVE, $person), 403);
        abort_unless($leaveRequest->status === HrLeaveRequestStatus::Pending, 400);

        $request->validate([
            'review_notes' => ['required', 'string', 'max:500'],
        ]);

        $leaveRequest->update([
            'status' => HrLeaveRequestStatus::Rejected,
            'review_notes' => $request->input('review_notes'),
            'reviewed_by' => data_get($request->user(), 'id'),
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('administrators.hr-management.leave.index')
            ->with('success', 'Leave request rejected.');
    }

    public function cancelRequest(Request $request, HrLeaveRequest $leaveRequest): RedirectResponse
    {
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::LEAVE_OVERRIDE), 403);

        if ($leaveRequest->status === HrLeaveRequestStatus::Approved) {
            // Restore balance
            $year = (int) date('Y', strtotime((string) $leaveRequest->starts_on));
            $balance = HrLeaveBalance::where('hr_person_id', $leaveRequest->hr_person_id)
                ->where('hr_leave_type_id', $leaveRequest->hr_leave_type_id)
                ->where('period_year', $year)
                ->first();

            if ($balance) {
                $used = max(0, (float) $balance->used_days - (float) $leaveRequest->requested_days);
                $remaining = (float) $balance->available_days - $used;
                $balance->update([
                    'used_days' => $used,
                    'remaining_days' => $remaining,
                ]);
            }
        }

        $leaveRequest->update([
            'status' => HrLeaveRequestStatus::Cancelled,
            'review_notes' => 'Cancelled by HR administrator',
        ]);

        return redirect()
            ->route('administrators.hr-management.leave.index')
            ->with('success', 'Leave request cancelled and balance restored.');
    }
}
