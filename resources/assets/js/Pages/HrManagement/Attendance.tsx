import React from 'react';

interface AttendanceLog {
  id: string;
  work_date: string;
  status: string;
  check_in_at?: string | null;
  check_out_at?: string | null;
  notes?: string | null;
  person?: {
    first_name: string;
    last_name: string;
    email: string;
  };
}

interface Correction {
  id: string;
  requested_date: string;
  requested_status: string;
  reason: string;
  person?: {
    first_name: string;
    last_name: string;
  };
}

interface Props {
  logs: {
    data: AttendanceLog[];
  };
  pending_corrections: Correction[];
  filters: {
    date?: string;
    status?: string;
  };
  permissions: {
    can_manage: boolean;
    can_approve: boolean;
  };
}

export default function AttendanceIndex({ logs, pending_corrections, permissions }: Props) {
  return (
    <div className="mx-auto flex w-full max-w-[90rem] flex-col gap-6 p-6">
      <header className="rounded-2xl border p-6 shadow-sm">
        <h1 className="text-3xl font-semibold tracking-tight">Attendance & Corrections</h1>
        <p className="text-muted-foreground mt-1 text-sm">
          Manual attendance tracking, operational corrections, and supervisor approvals.
        </p>
      </header>

      {pending_corrections.length > 0 && permissions.can_approve && (
        <section className="rounded-xl border border-amber-200 bg-amber-50/50 p-4 dark:border-amber-900/50 dark:bg-amber-950/20">
          <h2 className="text-sm font-semibold text-amber-900 dark:text-amber-200">
            Pending Corrections ({pending_corrections.length})
          </h2>
          <div className="mt-3 divide-y divide-amber-200/50">
            {pending_corrections.map((correction) => (
              <div key={correction.id} className="flex items-center justify-between py-2 text-sm">
                <div>
                  <span className="font-medium">
                    {correction.person?.first_name} {correction.person?.last_name}
                  </span>
                  <span className="ml-2 text-xs text-muted-foreground">
                    Requested {correction.requested_status} on {correction.requested_date}
                  </span>
                  <p className="text-xs text-muted-foreground mt-0.5">Reason: {correction.reason}</p>
                </div>
                <div className="flex gap-2">
                  <button className="rounded bg-emerald-600 px-3 py-1 text-xs text-white hover:bg-emerald-500">
                    Approve
                  </button>
                  <button className="rounded bg-rose-600 px-3 py-1 text-xs text-white hover:bg-rose-500">
                    Reject
                  </button>
                </div>
              </div>
            ))}
          </div>
        </section>
      )}

      <div className="rounded-xl border shadow-sm">
        <table className="w-full text-left text-sm">
          <thead className="border-b bg-muted/50 text-xs uppercase text-muted-foreground">
            <tr>
              <th className="px-4 py-3">Person</th>
              <th className="px-4 py-3">Date</th>
              <th className="px-4 py-3">Check-in</th>
              <th className="px-4 py-3">Check-out</th>
              <th className="px-4 py-3">Status</th>
              <th className="px-4 py-3">Notes</th>
            </tr>
          </thead>
          <tbody className="divide-y">
            {logs.data.length === 0 ? (
              <tr>
                <td colSpan={6} className="px-4 py-8 text-center text-muted-foreground">
                  No attendance records found.
                </td>
              </tr>
            ) : (
              logs.data.map((log) => (
                <tr key={log.id} className="hover:bg-muted/30">
                  <td className="px-4 py-3 font-medium">
                    {log.person?.first_name} {log.person?.last_name}
                  </td>
                  <td className="px-4 py-3">{log.work_date}</td>
                  <td className="px-4 py-3">{log.check_in_at ? log.check_in_at.slice(11, 16) : '-'}</td>
                  <td className="px-4 py-3">{log.check_out_at ? log.check_out_at.slice(11, 16) : '-'}</td>
                  <td className="px-4 py-3">
                    <span className="rounded-full px-2 py-0.5 text-xs font-medium">
                      {log.status}
                    </span>
                  </td>
                  <td className="px-4 py-3 text-xs text-muted-foreground">{log.notes ?? '-'}</td>
                </tr>
              ))
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
}
