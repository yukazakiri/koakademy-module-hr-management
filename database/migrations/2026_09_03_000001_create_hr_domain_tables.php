<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_people', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('student_id')->nullable()->index();
            $table->foreignUlid('supervisor_hr_person_id')->nullable()->constrained('hr_people')->nullOnDelete();
            $table->string('person_type')->index();
            $table->string('status')->default('active')->index();
            $table->string('email')->nullable()->index();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('name_suffix')->nullable();
            $table->string('preferred_name')->nullable();
            $table->string('school_name')->nullable();
            $table->string('department_name')->nullable()->index();
            $table->string('program_name')->nullable();
            $table->string('year_level')->nullable();
            $table->string('ojt_school_name')->nullable();
            $table->string('ojt_program_name')->nullable();
            $table->string('ojt_coordinator_name')->nullable();
            $table->string('ojt_coordinator_email')->nullable();
            $table->date('ojt_started_on')->nullable();
            $table->date('ojt_ended_on')->nullable();
            $table->unsignedInteger('ojt_required_minutes')->nullable();
            $table->string('employee_code')->nullable()->unique();
            $table->string('job_title')->nullable();
            $table->string('employment_type')->nullable();
            $table->date('employment_started_on')->nullable();
            $table->date('employment_ended_on')->nullable();
            $table->string('work_email')->nullable();
            $table->string('work_location')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['person_type', 'status']);
            $table->index(['supervisor_hr_person_id', 'status']);
        });

        $this->createActiveProfileIndexes();

        Schema::create('hr_attendance_logs', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('hr_person_id')->constrained('hr_people')->cascadeOnDelete();
            $table->date('attendance_date')->index();
            $table->time('started_at')->nullable();
            $table->time('ended_at')->nullable();
            $table->unsignedInteger('recorded_minutes')->default(0);
            $table->string('status')->default('present')->index();
            $table->string('source')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('recorded_by')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['hr_person_id', 'attendance_date']);
        });

        Schema::create('hr_attendance_corrections', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('hr_attendance_log_id')->nullable()->constrained('hr_attendance_logs')->nullOnDelete();
            $table->foreignUlid('hr_person_id')->constrained('hr_people')->cascadeOnDelete();
            $table->date('attendance_date')->index();
            $table->time('requested_started_at')->nullable();
            $table->time('requested_ended_at')->nullable();
            $table->text('reason')->nullable();
            $table->string('status')->default('pending')->index();
            $table->unsignedBigInteger('requested_by')->nullable()->index();
            $table->unsignedBigInteger('reviewed_by')->nullable()->index();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['hr_person_id', 'status']);
        });

        Schema::create('hr_leave_types', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('name');
            $table->string('code')->unique();
            $table->boolean('is_active')->default(true)->index();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('hr_leave_balances', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('hr_person_id')->constrained('hr_people')->cascadeOnDelete();
            $table->foreignUlid('hr_leave_type_id')->constrained('hr_leave_types')->cascadeOnDelete();
            $table->unsignedSmallInteger('period_year')->index();
            $table->decimal('available_days', 8, 2)->default(0);
            $table->decimal('used_days', 8, 2)->default(0);
            $table->decimal('remaining_days', 8, 2)->default(0);
            $table->timestamps();
            $table->unique(['hr_person_id', 'hr_leave_type_id', 'period_year']);
        });

        Schema::create('hr_leave_requests', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('hr_person_id')->constrained('hr_people')->cascadeOnDelete();
            $table->foreignUlid('hr_leave_type_id')->constrained('hr_leave_types')->cascadeOnDelete();
            $table->date('starts_on')->index();
            $table->date('ends_on')->index();
            $table->string('day_type')->default('full_day');
            $table->decimal('requested_days', 8, 2)->default(1);
            $table->text('reason')->nullable();
            $table->string('status')->default('pending')->index();
            $table->unsignedBigInteger('requested_by')->nullable()->index();
            $table->unsignedBigInteger('reviewed_by')->nullable()->index();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['hr_person_id', 'status']);
        });

        Schema::create('hr_evaluation_templates', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('person_type')->nullable()->index();
            $table->json('criteria')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('hr_evaluations', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('hr_person_id')->constrained('hr_people')->cascadeOnDelete();
            $table->foreignUlid('hr_evaluation_template_id')->nullable()->constrained('hr_evaluation_templates')->nullOnDelete();
            $table->unsignedBigInteger('evaluator_id')->nullable()->index();
            $table->date('evaluation_date')->index();
            $table->string('status')->default('draft')->index();
            $table->decimal('score', 8, 2)->nullable();
            $table->json('responses')->nullable();
            $table->text('summary')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['hr_person_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_evaluations');
        Schema::dropIfExists('hr_evaluation_templates');
        Schema::dropIfExists('hr_leave_requests');
        Schema::dropIfExists('hr_leave_balances');
        Schema::dropIfExists('hr_leave_types');
        Schema::dropIfExists('hr_attendance_corrections');
        Schema::dropIfExists('hr_attendance_logs');
        Schema::dropIfExists('hr_people');
    }

    private function createActiveProfileIndexes(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['sqlite', 'pgsql', 'sqlsrv'], true)) {
            DB::statement('CREATE UNIQUE INDEX hr_people_active_user_unique ON hr_people (user_id) WHERE user_id IS NOT NULL AND deleted_at IS NULL');
            DB::statement('CREATE UNIQUE INDEX hr_people_active_student_unique ON hr_people (student_id) WHERE student_id IS NOT NULL AND deleted_at IS NULL');

            return;
        }

        // MySQL/MariaDB treat NULL as distinct in unique indexes, so a
        // composite unique on (user_id, deleted_at) would still allow duplicate
        // active rows. Use stored generated keys with an id-based sentinel for
        // inactive rows so only one active row can claim a given link id.
        DB::statement("ALTER TABLE hr_people ADD COLUMN active_user_key VARCHAR(64) GENERATED ALWAYS AS (IF(deleted_at IS NULL AND user_id IS NOT NULL, CONCAT('u:', user_id), CONCAT('inactive-u:', id))) STORED, ADD UNIQUE INDEX hr_people_active_user_unique (active_user_key)");
        DB::statement("ALTER TABLE hr_people ADD COLUMN active_student_key VARCHAR(64) GENERATED ALWAYS AS (IF(deleted_at IS NULL AND student_id IS NOT NULL, CONCAT('s:', student_id), CONCAT('inactive-s:', id))) STORED, ADD UNIQUE INDEX hr_people_active_student_unique (active_student_key)");
    }
};
