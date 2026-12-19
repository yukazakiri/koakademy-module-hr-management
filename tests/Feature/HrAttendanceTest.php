<?php

declare(strict_types=1);

use Modules\HrManagement\Enums\HrAttendanceStatus;
use Modules\HrManagement\Enums\HrCorrectionStatus;
use Modules\HrManagement\Models\HrAttendanceCorrection;
use Modules\HrManagement\Models\HrAttendanceLog;
use Modules\HrManagement\Models\HrPerson;

it('allows HR manager to add manual attendance log', function (): void {
    $person = HrPerson::factory()->create(['email' => 'employee@example.com']);

    $response = $this->actingAs($this->makeUser('hr.manager@example.com', 'hr_manager'))
        ->post('/administrators/hr-management/attendance/logs', [
            'hr_person_id' => $person->id,
            'attendance_date' => '2026-09-03',
            'status' => HrAttendanceStatus::Present->value,
            'started_at' => '08:00:00',
            'ended_at' => '17:00:00',
            'notes' => 'Manual entry by HR',
        ]);

    if ($response->getStatusCode() === 302 && session('errors')) {
        dd(session('errors')->all());
    }

    expect($response->getStatusCode())->toBe(302);
    expect(HrAttendanceLog::where('hr_person_id', $person->id)->exists())->toBeTrue();
    $log = HrAttendanceLog::where('hr_person_id', $person->id)->first();
    expect($log->source)->toBe('manual');
});

it('allows assigned supervisor to approve a correction', function (): void {
    $supervisor = HrPerson::factory()->create();
    $employee = HrPerson::factory()->create(['supervisor_hr_person_id' => $supervisor->id]);
    $correction = HrAttendanceCorrection::factory()->create([
        'hr_person_id' => $employee->id,
        'hr_attendance_log_id' => null,
        'attendance_date' => '2026-09-03',
        'status' => HrCorrectionStatus::Pending,
        'reason' => 'Forgot to clock in',
    ]);

    $supervisorUser = $this->makeUser('supervisor@example.com', supervisorPersonId: $supervisor->id);

    $response = $this->actingAs($supervisorUser)
        ->post("/administrators/hr-management/attendance/corrections/{$correction->id}/approve");

    expect($response->getStatusCode())->toBe(302);
    expect($correction->fresh()->status)->toBe(HrCorrectionStatus::Approved);
    expect(HrAttendanceLog::where('hr_person_id', $employee->id)->exists())->toBeTrue();
});

it('denies supervisor from approving an unassigned employee correction', function (): void {
    $supervisor = HrPerson::factory()->create();
    $unassignedEmployee = HrPerson::factory()->create(['supervisor_hr_person_id' => 'different-id']);
    $correction = HrAttendanceCorrection::factory()->create([
        'hr_person_id' => $unassignedEmployee->id,
        'status' => HrCorrectionStatus::Pending,
    ]);

    $supervisorUser = $this->makeUser('supervisor@example.com', supervisorPersonId: $supervisor->id);

    $response = $this->actingAs($supervisorUser)
        ->post("/administrators/hr-management/attendance/corrections/{$correction->id}/approve");

    expect($response->getStatusCode())->toBe(403);
    expect($correction->fresh()->status)->toBe(HrCorrectionStatus::Pending);
});

it('keeps attendance unchanged and stores review notes on rejection', function (): void {
    $hrManager = $this->makeUser('hr.manager@example.com', 'hr_manager');
    $employee = HrPerson::factory()->create();
    $log = HrAttendanceLog::factory()->create([
        'hr_person_id' => $employee->id,
        'attendance_date' => '2026-09-03',
        'status' => HrAttendanceStatus::Absent,
    ]);
    $correction = HrAttendanceCorrection::factory()->create([
        'hr_person_id' => $employee->id,
        'hr_attendance_log_id' => $log->id,
        'attendance_date' => '2026-09-03',
        'status' => HrCorrectionStatus::Pending,
    ]);

    $response = $this->actingAs($hrManager)
        ->post("/administrators/hr-management/attendance/corrections/{$correction->id}/reject", [
            'review_notes' => 'No supporting proof provided.',
        ]);

    expect($response->getStatusCode())->toBe(302);
    expect($correction->fresh()->status)->toBe(HrCorrectionStatus::Rejected);
    expect($correction->fresh()->review_notes)->toBe('No supporting proof provided.');
    expect($log->fresh()->status)->toBe(HrAttendanceStatus::Absent);
});

it('contains no biometric, shift, or payroll terms in attendance implementation', function (): void {
    $files = [
        __DIR__ . '/../../app/Http/Controllers/HrAttendanceController.php',
        __DIR__ . '/../../app/Http/Requests/StoreHrAttendanceLogRequest.php',
        __DIR__ . '/../../app/Http/Requests/StoreHrAttendanceCorrectionRequest.php',
    ];

    $forbidden = ['biometric', 'device', 'shift', 'holiday', 'overtime', 'undertime', 'payroll', 'salary'];

    foreach ($files as $file) {
        $content = strtolower(file_get_contents($file));
        foreach ($forbidden as $word) {
            expect(str_contains($content, $word))->toBeFalse();
        }
    }
});
