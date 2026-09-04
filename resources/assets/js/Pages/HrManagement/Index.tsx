import React from 'react';

interface Props {
  user: {
    name?: string;
    email?: string;
  };
  counts: {
    active_employees: number;
    internal_ojt: number;
    external_ojt: number;
    pending_corrections: number;
    pending_leave: number;
    pending_evaluations: number;
  };
  permissions: {
    can_manage_people: boolean;
    can_approve_attendance: boolean;
    can_approve_leave: boolean;
    can_finalize_evaluations: boolean;
  };
}

export default function HrManagementIndex({ user, counts, permissions }: Props) {
  return (
    <div className="mx-auto flex w-full max-w-[90rem] flex-col gap-6 p-6">
      <header className="rounded-2xl border p-6 shadow-sm">
        <h1 className="text-3xl font-semibold tracking-tight">HR Management</h1>
        <p className="text-muted-foreground mt-1 text-sm">
          Employee and OJT records, attendance corrections, leave balances, and evaluations.
        </p>
      </header>

      <div className="grid gap-4 md:grid-cols-3">
        <div className="rounded-xl border p-4">
          <p className="text-xs font-semibold uppercase text-muted-foreground">Active Employees</p>
          <p className="mt-1 text-3xl font-bold">{counts?.active_employees ?? 0}</p>
        </div>
        <div className="rounded-xl border p-4">
          <p className="text-xs font-semibold uppercase text-muted-foreground">Internal OJT</p>
          <p className="mt-1 text-3xl font-bold">{counts?.internal_ojt ?? 0}</p>
        </div>
        <div className="rounded-xl border p-4">
          <p className="text-xs font-semibold uppercase text-muted-foreground">External OJT</p>
          <p className="mt-1 text-3xl font-bold">{counts?.external_ojt ?? 0}</p>
        </div>
      </div>

      <div className="grid gap-4 md:grid-cols-3">
        <div className="rounded-xl border p-4">
          <p className="text-xs font-semibold uppercase text-muted-foreground">Pending Corrections</p>
          <p className="mt-1 text-2xl font-semibold">{counts?.pending_corrections ?? 0}</p>
        </div>
        <div className="rounded-xl border p-4">
          <p className="text-xs font-semibold uppercase text-muted-foreground">Pending Leave</p>
          <p className="mt-1 text-2xl font-semibold">{counts?.pending_leave ?? 0}</p>
        </div>
        <div className="rounded-xl border p-4">
          <p className="text-xs font-semibold uppercase text-muted-foreground">Pending Evaluations</p>
          <p className="mt-1 text-2xl font-semibold">{counts?.pending_evaluations ?? 0}</p>
        </div>
      </div>
    </div>
  );
}
