<?php

declare(strict_types=1);

namespace Modules\HrManagement\Services;

final class HrManagementAuthorization
{
    public const DASHBOARD_VIEW = 'hr.dashboard.view';
    public const PEOPLE_VIEW = 'hr.people.view';
    public const PEOPLE_CREATE = 'hr.people.create';
    public const PEOPLE_UPDATE = 'hr.people.update';
    public const PEOPLE_DELETE = 'hr.people.delete';
    public const ATTENDANCE_VIEW = 'hr.attendance.view';
    public const ATTENDANCE_MANAGE = 'hr.attendance.manage';
    public const ATTENDANCE_APPROVE = 'hr.attendance.approve';
    public const LEAVE_VIEW = 'hr.leave.view';
    public const LEAVE_MANAGE = 'hr.leave.manage';
    public const LEAVE_APPROVE = 'hr.leave.approve';
    public const LEAVE_OVERRIDE = 'hr.leave.override';
    public const EVALUATIONS_VIEW = 'hr.evaluations.view';
    public const EVALUATIONS_TEMPLATES_MANAGE = 'hr.evaluations.templates.manage';
    public const EVALUATIONS_SUBMIT = 'hr.evaluations.submit';
    public const EVALUATIONS_FINALIZE = 'hr.evaluations.finalize';
    public const SETTINGS_MANAGE = 'hr.settings.manage';

    public const PERMISSIONS = [
        self::DASHBOARD_VIEW,
        self::PEOPLE_VIEW,
        self::PEOPLE_CREATE,
        self::PEOPLE_UPDATE,
        self::PEOPLE_DELETE,
        self::ATTENDANCE_VIEW,
        self::ATTENDANCE_MANAGE,
        self::ATTENDANCE_APPROVE,
        self::LEAVE_VIEW,
        self::LEAVE_MANAGE,
        self::LEAVE_APPROVE,
        self::LEAVE_OVERRIDE,
        self::EVALUATIONS_VIEW,
        self::EVALUATIONS_TEMPLATES_MANAGE,
        self::EVALUATIONS_SUBMIT,
        self::EVALUATIONS_FINALIZE,
        self::SETTINGS_MANAGE,
    ];

    private const SYSTEM_ROLES = ['developer', 'admin', 'super_admin'];

    private const SUPERVISOR_SCOPED_PERMISSIONS = [
        self::PEOPLE_VIEW,
        self::ATTENDANCE_VIEW,
        self::ATTENDANCE_APPROVE,
        self::LEAVE_VIEW,
        self::LEAVE_APPROVE,
        self::EVALUATIONS_VIEW,
        self::EVALUATIONS_SUBMIT,
    ];

    private const SELF_ACCESS_PERMISSIONS = [
        self::PEOPLE_VIEW,
        self::ATTENDANCE_VIEW,
        self::LEAVE_VIEW,
        self::LEAVE_MANAGE,
        self::EVALUATIONS_VIEW,
        self::EVALUATIONS_SUBMIT,
    ];

    public function allows(mixed $user, string $permission, mixed $person = null, bool $supportsSelfAccess = false): bool
    {
        if (! is_object($user) || ! in_array($permission, self::PERMISSIONS, true)) {
            return false;
        }

        if ($this->isSystemUser($user) || $this->role($user) === 'hr_manager') {
            return true;
        }

        if ($this->hasExplicitPermission($user, $permission)) {
            return true;
        }

        if ($person === null || ! is_object($person)) {
            if ($permission === self::PEOPLE_VIEW && data_get($user, 'supervisor_hr_person_id') !== null) {
                return true;
            }

            return false;
        }

        if ($this->isAssignedSupervisor($user, $person) && in_array($permission, self::SUPERVISOR_SCOPED_PERMISSIONS, true)) {
            return true;
        }

        return $supportsSelfAccess
            && in_array($permission, self::SELF_ACCESS_PERMISSIONS, true)
            && $this->isSelf($user, $person);
    }

    public function allowsAny(mixed $user, array $permissions, mixed $person = null, bool $supportsSelfAccess = false): bool
    {
        foreach ($permissions as $permission) {
            if (is_string($permission) && $this->allows($user, $permission, $person, $supportsSelfAccess)) {
                return true;
            }
        }

        return false;
    }

    public function canAccessDashboard(mixed $user): bool
    {
        return $this->allowsAny($user, [self::DASHBOARD_VIEW, self::PEOPLE_VIEW]);
    }

    public function isSystemUser(mixed $user): bool
    {
        if (! is_object($user)) {
            return false;
        }

        return (bool) data_get($user, 'is_super_admin') || in_array($this->role($user), self::SYSTEM_ROLES, true);
    }

    public function permissions(): array
    {
        return self::PERMISSIONS;
    }

    private function hasExplicitPermission(object $user, string $permission): bool
    {
        if (method_exists($user, 'hasAnyPermission') && $user->hasAnyPermission([$permission])) {
            return true;
        }

        return method_exists($user, 'can') && $user->can($permission);
    }

    private function isAssignedSupervisor(object $user, object $person): bool
    {
        $userPersonId = data_get($user, 'supervisor_hr_person_id');
        $personSupervisorId = data_get($person, 'supervisor_hr_person_id');

        if ($userPersonId === null || $personSupervisorId === null) {
            return false;
        }

        return (string) $userPersonId === (string) $personSupervisorId;
    }

    private function isSelf(object $user, object $person): bool
    {
        $userId = data_get($user, 'id');
        $personUserId = data_get($person, 'user_id');

        if ($userId === null || $personUserId === null) {
            return false;
        }

        return (string) $userId === (string) $personUserId;
    }

    private function role(object $user): ?string
    {
        $role = data_get($user, 'role');

        return is_object($role) ? ($role->value ?? null) : (is_string($role) ? $role : null);
    }
}
