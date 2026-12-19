<?php

declare(strict_types=1);

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\HrManagement\Enums\HrPersonStatus;
use Modules\HrManagement\Enums\HrPersonType;
use Modules\HrManagement\Models\HrAttendanceCorrection;
use Modules\HrManagement\Models\HrAttendanceLog;
use Modules\HrManagement\Models\HrEvaluation;
use Modules\HrManagement\Models\HrEvaluationTemplate;
use Modules\HrManagement\Models\HrLeaveBalance;
use Modules\HrManagement\Models\HrLeaveRequest;
use Modules\HrManagement\Models\HrLeaveType;
use Modules\HrManagement\Models\HrPerson;

it('creates an employee profile without user or student links', function (): void {
    $person = HrPerson::factory()->create([
        'user_id' => null,
        'student_id' => null,
        'first_name' => 'Mina',
        'last_name' => 'Santos',
    ]);

    expect($person->person_type)->toBe(HrPersonType::Employee)
        ->and($person->status)->toBe(HrPersonStatus::Active)
        ->and($person->user_id)->toBeNull()
        ->and($person->student_id)->toBeNull()
        ->and($person->first_name)->toBe('Mina')
        ->and($person->last_name)->toBe('Santos');
});

it('creates an internal OJT profile linked to a student number', function (): void {
    $person = HrPerson::factory()->internalOjt(2026090301)->create();

    expect($person->person_type)->toBe(HrPersonType::InternalOjt)
        ->and($person->student_id)->toBe(2026090301)
        ->and($person->ojt_school_name)->toBe('KoAkademy')
        ->and($person->employee_code)->toBeNull();
});

it('creates an external OJT profile from a partner school', function (): void {
    $person = HrPerson::factory()->externalOjt('External Partner College')->create();

    expect($person->person_type)->toBe(HrPersonType::ExternalOjt)
        ->and($person->student_id)->toBeNull()
        ->and($person->ojt_school_name)->toBe('External Partner College')
        ->and($person->school_name)->toBe('External Partner College');
});

it('keeps one active HR profile per linked user or student', function (): void {
    $firstUserProfile = HrPerson::factory()->create(['user_id' => 77]);
    $firstStudentProfile = HrPerson::factory()->internalOjt(2026090301)->create();

    expect(fn (): HrPerson => HrPerson::factory()->create(['user_id' => 77]))->toThrow(QueryException::class);
    expect(fn (): HrPerson => HrPerson::factory()->internalOjt(2026090301)->create())->toThrow(QueryException::class);

    $firstUserProfile->delete();
    $firstStudentProfile->delete();

    expect(HrPerson::factory()->create(['user_id' => 77])->user_id)->toBe(77);
    expect(HrPerson::factory()->internalOjt(2026090301)->create()->student_id)->toBe(2026090301);
});

it('creates operational HR records from the person root', function (): void {
    $person = HrPerson::factory()->create();
    $attendance = HrAttendanceLog::factory()->create(['hr_person_id' => $person->getKey()]);
    $correction = HrAttendanceCorrection::factory()->create([
        'hr_attendance_log_id' => $attendance->getKey(),
        'hr_person_id' => $person->getKey(),
    ]);
    $leaveType = HrLeaveType::factory()->create(['code' => 'SERVICE_LEAVE']);
    $balance = HrLeaveBalance::factory()->create([
        'hr_person_id' => $person->getKey(),
        'hr_leave_type_id' => $leaveType->getKey(),
    ]);
    $request = HrLeaveRequest::factory()->create([
        'hr_person_id' => $person->getKey(),
        'hr_leave_type_id' => $leaveType->getKey(),
    ]);
    $template = HrEvaluationTemplate::factory()->create(['code' => 'OJT_BASELINE']);
    $evaluation = HrEvaluation::factory()->create([
        'hr_person_id' => $person->getKey(),
        'hr_evaluation_template_id' => $template->getKey(),
    ]);

    expect($person->attendanceLogs()->first()->is($attendance))->toBeTrue()
        ->and($attendance->corrections()->first()->is($correction))->toBeTrue()
        ->and($person->leaveBalances()->first()->is($balance))->toBeTrue()
        ->and($person->leaveRequests()->first()->is($request))->toBeTrue()
        ->and($person->evaluations()->first()->is($evaluation))->toBeTrue()
        ->and($evaluation->template->is($template))->toBeTrue();
});

it('creates only approved HR domain tables and avoids forbidden schema terms', function (): void {
    $expectedTables = [
        'hr_people',
        'hr_attendance_logs',
        'hr_attendance_corrections',
        'hr_leave_types',
        'hr_leave_balances',
        'hr_leave_requests',
        'hr_evaluation_templates',
        'hr_evaluations',
    ];
    $blockedTerms = ['payroll', 'salary', 'deduction', 'payslip', 'biometric', 'overtime', 'undertime'];

    foreach ($expectedTables as $table) {
        expect(Schema::hasTable($table))->toBeTrue();
    }

    $schemaNames = collect($expectedTables)
        ->flatMap(fn (string $table): array => [$table, ...Schema::getColumnListing($table)])
        ->map(fn (string $name): string => strtolower($name));

    foreach ($blockedTerms as $term) {
        expect($schemaNames->filter(fn (string $name): bool => str_contains($name, $term))->all())->toBe([]);
    }

    expect(DB::table('hr_people')->count())->toBe(0);
});
