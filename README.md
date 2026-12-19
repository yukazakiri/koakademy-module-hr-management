# KoAkademy HR Management Module

A standalone Human Resources Management System module for KoAkademy supporting employees, internal On-the-Job Training (OJT) students, and external work-immersion trainees.

## Features

- **People Management**: Unified personnel directory with dedicated support for:
  - Permanent and contractual institutional employees.
  - Internal OJT trainees optionally linked to existing student records (`App\Models\Student`).
  - External OJT trainees from partner academic institutions without requiring student accounts.
  - Standalone record management without requiring login accounts for every person.
- **Attendance & Corrections**:
  - Operational manual attendance tracking (check-in/check-out, status flags).
  - Employee/trainee attendance correction workflow with supervisor review.
  - Approval updates attendance records automatically with audit notes.
- **Leave Requests & Balances**:
  - Configurable leave types (e.g., Vacation Leave, Sick Leave, Emergency Leave).
  - Per-year available, used, and remaining balance tracking.
  - Full-day and half-day leave requests with supervisor approval and administrator override/cancellation.
- **Evaluation Templates & Reviews**:
  - Rubric and criteria templates with a 1–5 scoring scale.
  - Snapshotting template criteria onto evaluations to preserve historical integrity.
  - Multi-stage review cycle: Draft, Submitted, Finalized.
- **Role-Based Access Control**:
  - HR Managers have complete administrative authority over personnel and settings.
  - Assigned supervisors are scoped strictly to their assigned team members.
  - No broad data leakage to unrelated roles.

## Non-Goals (Scope Boundaries)

The HR module intentionally focuses on personnel records, operational attendance, leave requests, and evaluations. The following features are excluded from version 1:
- Payroll disbursement, compensation, payslips, tax calculations, and deductions.
- Biometric hardware synchronization and automated device polling.
- Complex policy-heavy leave accrual and carryover calculation engines.
- Recruitment, job postings, and applicant tracking.
- Dynamic multi-stage approval workflow builders.

## Installation

From the root of your KoAkademy application:

```bash
composer require koakademy/hr-management:^1.0
php artisan migrate --force
php artisan optimize:clear
npm run build
```

Then sign in to the administrator portal, navigate to **Administrators → Marketplace**, and ensure the **HrManagement** module is enabled.

## Where HR Appears

After installation and asset compilation, the module appears in the Administrator sidebar under **Core** as **HR Management**:

- Direct URL: `/administrators/hr-management`
- People Directory: `/administrators/hr-management/people`
- Attendance: `/administrators/hr-management/attendance`
- Leave: `/administrators/hr-management/leave`
- Evaluations: `/administrators/hr-management/evaluations`
