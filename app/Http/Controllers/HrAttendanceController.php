<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\HrManagement\Enums\HrAttendanceStatus;
use Modules\HrManagement\Enums\HrCorrectionStatus;
use Modules\HrManagement\Http\Requests\StoreHrAttendanceCorrectionRequest;
use Modules\HrManagement\Http\Requests\StoreHrAttendanceLogRequest;
use Modules\HrManagement\Models\HrAttendanceCorrection;
use Modules\HrManagement\Models\HrAttendanceLog;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class HrAttendanceController
{
    public function __construct(
        private readonly HrManagementAuthorization $authorization,
    ) {}

    public function index(Request $request): Response
    {
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::ATTENDANCE_VIEW), 403);

        $logsQuery = HrAttendanceLog::query()->with('person');
        $correctionsQuery = HrAttendanceCorrection::query()->with(['person', 'attendanceLog']);

        $userSupervisorId = data_get($request->user(), 'supervisor_hr_person_id');
        if (! $this->authorization->isSystemUser($request->user()) && data_get($request->user(), 'role') !== 'hr_manager' && $userSupervisorId !== null) {
            $logsQuery->whereHas('person', fn ($q) => $q->where('supervisor_hr_person_id', $userSupervisorId));
            $correctionsQuery->whereHas('person', fn ($q) => $q->where('supervisor_hr_person_id', $userSupervisorId));
        }

        if ($request->filled('date')) {
            $logsQuery->whereDate('attendance_date', $request->input('date'));
        }

        if ($request->filled('status')) {
            $logsQuery->where('status', $request->input('status'));
        }

        $logs = $logsQuery->latest('attendance_date')->paginate(25, ['*'], 'logs_page')->withQueryString();
        $pendingCorrections = $correctionsQuery->where('status', HrCorrectionStatus::Pending)->latest()->get();

        return Inertia::render('HrManagement/Attendance', [
            'logs' => $logs,
            'pending_corrections' => $pendingCorrections,
            'filters' => $request->only(['date', 'status']),
            'permissions' => [
                'can_manage' => $this->authorization->allows($request->user(), HrManagementAuthorization::ATTENDANCE_MANAGE),
                'can_approve' => $this->authorization->allows($request->user(), HrManagementAuthorization::ATTENDANCE_APPROVE),
            ],
        ]);
    }

    public function storeLog(StoreHrAttendanceLogRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['source'] = 'manual';
        $validated['recorded_by'] = data_get($request->user(), 'id');

        HrAttendanceLog::create($validated);

        return redirect()
            ->route('administrators.hr-management.attendance.index')
            ->with('success', 'Attendance log created successfully.');
    }

    public function updateLog(StoreHrAttendanceLogRequest $request, HrAttendanceLog $log): RedirectResponse
    {
        $log->update($request->validated());

        return redirect()
            ->route('administrators.hr-management.attendance.index')
            ->with('success', 'Attendance log updated successfully.');
    }

    public function storeCorrection(StoreHrAttendanceCorrectionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = HrCorrectionStatus::Pending;
        $validated['requested_by'] = data_get($request->user(), 'id');

        HrAttendanceCorrection::create($validated);

        return redirect()
            ->route('administrators.hr-management.attendance.index')
            ->with('success', 'Attendance correction requested.');
    }

    public function approveCorrection(Request $request, HrAttendanceCorrection $correction): RedirectResponse
    {
        $person = $correction->person;
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::ATTENDANCE_APPROVE, $person), 403);
        abort_unless($correction->status === HrCorrectionStatus::Pending, 400);

        // Apply correction to attendance log (create or update)
        if ($correction->hr_attendance_log_id) {
            $log = HrAttendanceLog::findOrFail($correction->hr_attendance_log_id);
            $log->update([
                'status' => HrAttendanceStatus::Present,
                'started_at' => $correction->requested_started_at ?? $log->started_at,
                'ended_at' => $correction->requested_ended_at ?? $log->ended_at,
                'notes' => $log->notes ? $log->notes . ' (Corrected: ' . $correction->reason . ')' : 'Corrected: ' . $correction->reason,
            ]);
        } else {
            HrAttendanceLog::create([
                'hr_person_id' => $correction->hr_person_id,
                'attendance_date' => $correction->attendance_date,
                'status' => HrAttendanceStatus::Present,
                'started_at' => $correction->requested_started_at,
                'ended_at' => $correction->requested_ended_at,
                'source' => 'manual',
                'notes' => 'Created via approved correction: ' . $correction->reason,
                'recorded_by' => data_get($request->user(), 'id'),
            ]);
        }

        $correction->update([
            'status' => HrCorrectionStatus::Approved,
            'reviewed_by' => data_get($request->user(), 'id'),
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('administrators.hr-management.attendance.index')
            ->with('success', 'Correction approved and applied.');
    }

    public function rejectCorrection(Request $request, HrAttendanceCorrection $correction): RedirectResponse
    {
        $person = $correction->person;
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::ATTENDANCE_APPROVE, $person), 403);
        abort_unless($correction->status === HrCorrectionStatus::Pending, 400);

        $request->validate([
            'review_notes' => ['required', 'string', 'max:500'],
        ]);

        $correction->update([
            'status' => HrCorrectionStatus::Rejected,
            'review_notes' => $request->input('review_notes'),
            'reviewed_by' => data_get($request->user(), 'id'),
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('administrators.hr-management.attendance.index')
            ->with('success', 'Correction rejected.');
    }
}
