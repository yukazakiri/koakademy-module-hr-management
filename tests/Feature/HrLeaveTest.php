<?php

declare(strict_types=1);

use Modules\HrManagement\Enums\HrLeaveDayType;
use Modules\HrManagement\Enums\HrLeaveRequestStatus;
use Modules\HrManagement\Models\HrLeaveBalance;
use Modules\HrManagement\Models\HrLeaveRequest;
use Modules\HrManagement\Models\HrLeaveType;
use Modules\HrManagement\Models\HrPerson;

it('allows HR to create leave type and set balance for employee', function (): void {
    $hrManager = $this->makeUser('hr.manager@example.com', 'hr_manager');
    $employee = HrPerson::factory()->create(['email' => 'employee@example.com']);

    $typeResponse = $this->actingAs($hrManager)->post('/administrators/hr-management/leave/types', [
        'name' => 'Vacation Leave',
        'code' => 'VL',
        'is_active' => true,
        'description' => 'Standard vacation leave',
    ]);
    expect($typeResponse->getStatusCode())->toBe(302);
    $type = HrLeaveType::where('code', 'VL')->first();
    expect($type)->not->toBeNull();

    $balanceResponse = $this->actingAs($hrManager)->post('/administrators/hr-management/leave/balances', [
        'hr_person_id' => $employee->id,
        'hr_leave_type_id' => $type->id,
        'period_year' => 2026,
        'available_days' => 10,
        'used_days' => 0,
    ]);
    expect($balanceResponse->getStatusCode())->toBe(302);

    $balance = HrLeaveBalance::where('hr_person_id', $employee->id)->where('hr_leave_type_id', $type->id)->first();
    expect($balance)->not->toBeNull();
    expect((float) $balance->available_days)->toBe(10.0);
    expect((float) $balance->remaining_days)->toBe(10.0);
});

it('consumes 1.0 day upon full day request approval and 0.5 day upon half day approval', function (): void {
    $hrManager = $this->makeUser('hr.manager@example.com', 'hr_manager');
    $employee = HrPerson::factory()->create();
    $type = HrLeaveType::factory()->create();
    $balance = HrLeaveBalance::factory()->create([
        'hr_person_id' => $employee->id,
        'hr_leave_type_id' => $type->id,
        'period_year' => 2026,
        'available_days' => 10.0,
        'used_days' => 0.0,
        'remaining_days' => 10.0,
    ]);

    // Full day request
    $fullDayReq = HrLeaveRequest::factory()->create([
        'hr_person_id' => $employee->id,
        'hr_leave_type_id' => $type->id,
        'starts_on' => '2026-09-03',
        'ends_on' => '2026-09-03',
        'day_type' => HrLeaveDayType::FullDay,
        'requested_days' => 1.0,
        'status' => HrLeaveRequestStatus::Pending,
    ]);

    $this->actingAs($hrManager)->post("/administrators/hr-management/leave/requests/{$fullDayReq->id}/approve");
    expect((float) $balance->fresh()->used_days)->toBe(1.0);
    expect((float) $balance->fresh()->remaining_days)->toBe(9.0);

    // Half day request
    $halfDayReq = HrLeaveRequest::factory()->create([
        'hr_person_id' => $employee->id,
        'hr_leave_type_id' => $type->id,
        'starts_on' => '2026-09-04',
        'ends_on' => '2026-09-04',
        'day_type' => HrLeaveDayType::HalfDay,
        'requested_days' => 0.5,
        'status' => HrLeaveRequestStatus::Pending,
    ]);

    $this->actingAs($hrManager)->post("/administrators/hr-management/leave/requests/{$halfDayReq->id}/approve");
    expect((float) $balance->fresh()->used_days)->toBe(1.5);
    expect((float) $balance->fresh()->remaining_days)->toBe(8.5);
});

it('denies supervisor from approving unassigned employee leave request', function (): void {
    $supervisor = HrPerson::factory()->create();
    $unassignedEmployee = HrPerson::factory()->create(['supervisor_hr_person_id' => 'different-id']);
    $request = HrLeaveRequest::factory()->create([
        'hr_person_id' => $unassignedEmployee->id,
        'status' => HrLeaveRequestStatus::Pending,
    ]);

    $supervisorUser = $this->makeUser('supervisor@example.com', supervisorPersonId: $supervisor->id);

    $response = $this->actingAs($supervisorUser)->post("/administrators/hr-management/leave/requests/{$request->id}/approve");
    expect($response->getStatusCode())->toBe(403);
    expect($request->fresh()->status)->toBe(HrLeaveRequestStatus::Pending);
});

it('restores used balance upon cancellation by HR administrator', function (): void {
    $hrManager = $this->makeUser('hr.manager@example.com', 'hr_manager');
    $employee = HrPerson::factory()->create();
    $type = HrLeaveType::factory()->create();
    $balance = HrLeaveBalance::factory()->create([
        'hr_person_id' => $employee->id,
        'hr_leave_type_id' => $type->id,
        'period_year' => 2026,
        'available_days' => 10.0,
        'used_days' => 2.0,
        'remaining_days' => 8.0,
    ]);
    $approvedReq = HrLeaveRequest::factory()->create([
        'hr_person_id' => $employee->id,
        'hr_leave_type_id' => $type->id,
        'starts_on' => '2026-09-03',
        'ends_on' => '2026-09-04',
        'requested_days' => 2.0,
        'status' => HrLeaveRequestStatus::Approved,
    ]);

    $response = $this->actingAs($hrManager)->post("/administrators/hr-management/leave/requests/{$approvedReq->id}/cancel");
    expect($response->getStatusCode())->toBe(302);
    expect($approvedReq->fresh()->status)->toBe(HrLeaveRequestStatus::Cancelled);
    expect((float) $balance->fresh()->used_days)->toBe(0.0);
    expect((float) $balance->fresh()->remaining_days)->toBe(10.0);
});

it('contains no accrual, carryover, or payroll terms in leave implementation', function (): void {
    $files = [
        __DIR__ . '/../../app/Http/Controllers/HrLeaveController.php',
        __DIR__ . '/../../app/Http/Requests/StoreHrLeaveTypeRequest.php',
        __DIR__ . '/../../app/Http/Requests/StoreHrLeaveBalanceRequest.php',
        __DIR__ . '/../../app/Http/Requests/StoreHrLeaveRequest.php',
    ];

    $forbidden = ['accrual', 'carryover', 'hourly', 'payroll', 'salary', 'paid_leave_amount', 'deduction'];

    foreach ($files as $file) {
        $content = strtolower(file_get_contents($file));
        foreach ($forbidden as $word) {
            expect(str_contains($content, $word))->toBeFalse();
        }
    }
});
