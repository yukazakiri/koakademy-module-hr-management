<?php

declare(strict_types=1);

namespace Modules\HrManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\HrManagement\Enums\HrPersonStatus;
use Modules\HrManagement\Enums\HrPersonType;
use Modules\HrManagement\Models\HrPerson;

final class HrPersonFactory extends Factory
{
    protected $model = HrPerson::class;

    public function definition(): array
    {
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();

        return [
            'user_id' => null,
            'student_id' => null,
            'supervisor_hr_person_id' => null,
            'person_type' => HrPersonType::Employee,
            'status' => HrPersonStatus::Active,
            'email' => fake()->unique()->safeEmail(),
            'first_name' => $firstName,
            'middle_name' => null,
            'last_name' => $lastName,
            'name_suffix' => null,
            'preferred_name' => $firstName,
            'school_name' => 'KoAkademy',
            'department_name' => fake()->randomElement(['Administration', 'Registrar', 'Academic Affairs']),
            'program_name' => null,
            'year_level' => null,
            'ojt_school_name' => null,
            'ojt_program_name' => null,
            'ojt_coordinator_name' => null,
            'ojt_coordinator_email' => null,
            'ojt_started_on' => null,
            'ojt_ended_on' => null,
            'ojt_required_minutes' => null,
            'employee_code' => 'EMP-'.fake()->unique()->numerify('#####'),
            'job_title' => fake()->jobTitle(),
            'employment_type' => 'regular',
            'employment_started_on' => now()->subYear()->toDateString(),
            'employment_ended_on' => null,
            'work_email' => fake()->unique()->companyEmail(),
            'work_location' => 'Main Campus',
        ];
    }

    public function internalOjt(?int $studentId = null): self
    {
        return $this->state(fn (): array => [
            'student_id' => $studentId,
            'person_type' => HrPersonType::InternalOjt,
            'program_name' => 'Information Technology',
            'year_level' => '4th Year',
            'ojt_school_name' => 'KoAkademy',
            'ojt_program_name' => 'Information Technology',
            'ojt_started_on' => now()->toDateString(),
            'ojt_required_minutes' => 300,
            'employee_code' => null,
            'job_title' => null,
            'employment_type' => null,
            'employment_started_on' => null,
            'work_email' => null,
        ]);
    }

    public function externalOjt(string $schoolName = 'External Partner College'): self
    {
        return $this->state(fn (): array => [
            'person_type' => HrPersonType::ExternalOjt,
            'school_name' => $schoolName,
            'department_name' => null,
            'program_name' => 'Information Technology',
            'year_level' => '4th Year',
            'ojt_school_name' => $schoolName,
            'ojt_program_name' => 'Information Technology',
            'ojt_coordinator_name' => fake()->name(),
            'ojt_coordinator_email' => fake()->safeEmail(),
            'ojt_started_on' => now()->toDateString(),
            'ojt_required_minutes' => 300,
            'employee_code' => null,
            'job_title' => null,
            'employment_type' => null,
            'employment_started_on' => null,
            'work_email' => null,
        ]);
    }
}
