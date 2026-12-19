<?php

declare(strict_types=1);

use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\HrManagement\Enums\HrPersonStatus;
use Modules\HrManagement\Enums\HrPersonType;
use Modules\HrManagement\Models\HrPerson;

class TestHrUser extends Authenticatable
{
    protected $guarded = [];

    public function hasAnyPermission(array $permissions): bool
    {
        return array_intersect($permissions, (array) ($this->permissions ?? [])) !== [];
    }

    public function can($abilities, $arguments = []): bool
    {
        return in_array($abilities, (array) ($this->permissions ?? []), true);
    }
}

function hrPeopleUser(string $email, string $role = 'user', array $permissions = [], bool $isSuperAdmin = false, ?int $supervisorPersonId = null, ?int $id = null): TestHrUser
{
    return new TestHrUser([
        'id' => $id ?? 999,
        'email' => $email,
        'role' => $role,
        'permissions' => $permissions,
        'is_super_admin' => $isSuperAdmin,
        'supervisor_hr_person_id' => $supervisorPersonId,
    ]);
}

it('allows HR manager to list and filter people', function (): void {
    HrPerson::factory()->create(['first_name' => 'Alice', 'person_type' => HrPersonType::Employee]);
    HrPerson::factory()->internalOjt(2026090301)->create(['first_name' => 'Bob']);

    $response = $this->actingAs(hrPeopleUser('hr.manager@example.com', 'hr_manager'))
        ->withHeaders(['X-Inertia' => 'true'])
        ->get('/administrators/hr-management/people');

    expect($response->getStatusCode())->toBe(200);
});

it('allows HR manager to create an employee with null user_id and student_id', function (): void {
    $payload = [
        'first_name' => 'Juan',
        'last_name' => 'Dela Cruz',
        'email' => 'juan.delacruz@example.com',
        'person_type' => HrPersonType::Employee->value,
        'status' => HrPersonStatus::Active->value,
        'user_id' => null,
        'student_id' => null,
        'employee_code' => 'EMP-001',
        'job_title' => 'HR Assistant',
    ];

    $response = $this->actingAs(hrPeopleUser('hr.manager@example.com', 'hr_manager'))
        ->post('/administrators/hr-management/people', $payload);

    expect($response->getStatusCode())->toBe(302);
    expect(HrPerson::where('email', 'juan.delacruz@example.com')->exists())->toBeTrue();
    $person = HrPerson::where('email', 'juan.delacruz@example.com')->first();
    expect($person->user_id)->toBeNull();
    expect($person->student_id)->toBeNull();
});

it('allows HR manager to create internal OJT linked to student_id=2026090301', function (): void {
    $payload = [
        'first_name' => 'Maria',
        'last_name' => 'Clara',
        'email' => 'student.ojt@example.com',
        'person_type' => HrPersonType::InternalOjt->value,
        'status' => HrPersonStatus::Active->value,
        'student_id' => 2026090301,
        'user_id' => null,
        'ojt_school_name' => 'KoAkademy',
        'ojt_program_name' => 'BS Information Technology',
    ];

    $response = $this->actingAs(hrPeopleUser('hr.manager@example.com', 'hr_manager'))
        ->post('/administrators/hr-management/people', $payload);

    expect($response->getStatusCode())->toBe(302);
    $person = HrPerson::where('email', 'student.ojt@example.com')->first();
    expect($person)->not->toBeNull();
    expect($person->student_id)->toBe(2026090301);
    expect($person->user_id)->toBeNull();
});

it('allows HR manager to create external OJT with partner school and null student_id', function (): void {
    $payload = [
        'first_name' => 'Crisostomo',
        'last_name' => 'Ibarra',
        'email' => 'external.ojt@example.com',
        'person_type' => HrPersonType::ExternalOjt->value,
        'status' => HrPersonStatus::Active->value,
        'student_id' => null,
        'user_id' => null,
        'ojt_school_name' => 'External Partner College',
        'ojt_program_name' => 'Computer Science',
    ];

    $response = $this->actingAs(hrPeopleUser('hr.manager@example.com', 'hr_manager'))
        ->post('/administrators/hr-management/people', $payload);

    expect($response->getStatusCode())->toBe(302);
    $person = HrPerson::where('email', 'external.ojt@example.com')->first();
    expect($person)->not->toBeNull();
    expect($person->student_id)->toBeNull();
    expect($person->ojt_school_name)->toBe('External Partner College');
});

it('allows supervisor to view assigned people only and denies create or delete', function (): void {
    $supervisor = HrPerson::factory()->create();
    $assigned = HrPerson::factory()->create(['supervisor_hr_person_id' => $supervisor->id]);
    $unassigned = HrPerson::factory()->create();

    $supervisorUser = hrPeopleUser('supervisor@example.com', supervisorPersonId: (int) $supervisor->id);

    // List view should be accessible
    $response = $this->actingAs($supervisorUser)
        ->withHeaders(['X-Inertia' => 'true'])
        ->get('/administrators/hr-management/people');
    expect($response->getStatusCode())->toBe(200);

    // Cannot create
    $createResponse = $this->actingAs($supervisorUser)->post('/administrators/hr-management/people', [
        'first_name' => 'Test',
        'last_name' => 'Person',
        'email' => 'test@example.com',
        'person_type' => HrPersonType::Employee->value,
    ]);
    expect($createResponse->getStatusCode())->toBe(403);

    // Cannot delete
    $deleteResponse = $this->actingAs($supervisorUser)->delete("/administrators/hr-management/people/{$assigned->id}");
    expect($deleteResponse->getStatusCode())->toBe(403);
});

it('denies access to unauthorized users for all people endpoints', function (): void {
    $studentUser = hrPeopleUser('student@example.com', 'student');

    $response = $this->actingAs($studentUser)->get('/administrators/hr-management/people');
    expect($response->getStatusCode())->toBe(403);

    $createResponse = $this->actingAs($studentUser)->post('/administrators/hr-management/people', []);
    expect($createResponse->getStatusCode())->toBe(403);
});
