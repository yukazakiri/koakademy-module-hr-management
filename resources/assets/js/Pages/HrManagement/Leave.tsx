import React from 'react';

interface LeaveRequest {
  id: string;
  starts_on: string;
  ends_on: string;
  day_type: string;
  requested_days: number;
  reason: string;
  status: string;
  person?: {
    first_name: string;
    last_name: string;
  };
  leave_type?: {
    name: string;
  };
}

interface LeaveBalance {
  id: string;
  period_year: number;
  available_days: number;
  used_days: number;
  remaining_days: number;
  person?: {
    first_name: string;
    last_name: string;
  };
  leave_type?: {
    name: string;
  };
}

interface Props {
  requests: {
    data: LeaveRequest[];
  };
  leave_types: Array<{ id: string; name: string }>;
  balances: LeaveBalance[];
  permissions: {
    can_manage: boolean;
    can_approve: boolean;
    can_override: boolean;
  };
}

export default function LeaveIndex({ requests, balances, permissions }: Props) {
  return (
    <div className="mx-auto flex w-full max-w-[90rem] flex-col gap-6 p-6">
      <header className="rounded-2xl border p-6 shadow-sm">
        <h1 className="text-3xl font-semibold tracking-tight">Leave Management</h1>
        <p className="text-muted-foreground mt-1 text-sm">
          Leave types, simple balances, request approval workflow, and supervisor overrides.
        </p>
      </header>

      <div className="rounded-xl border shadow-sm">
        <div className="border-b bg-muted/40 p-4 font-semibold text-sm">Leave Requests</div>
        <table className="w-full text-left text-sm">
          <thead className="border-b bg-muted/20 text-xs uppercase text-muted-foreground">
            <tr>
              <th className="px-4 py-3">Person</th>
              <th className="px-4 py-3">Type</th>
              <th className="px-4 py-3">Dates</th>
              <th className="px-4 py-3">Days</th>
              <th className="px-4 py-3">Status</th>
              <th className="px-4 py-3">Reason</th>
              <th className="px-4 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody className="divide-y">
            {requests.data.length === 0 ? (
              <tr>
                <td colSpan={7} className="px-4 py-8 text-center text-muted-foreground">
                  No leave requests found.
                </td>
              </tr>
            ) : (
              requests.data.map((req) => (
                <tr key={req.id} className="hover:bg-muted/30">
                  <td className="px-4 py-3 font-medium">
                    {req.person?.first_name} {req.person?.last_name}
                  </td>
                  <td className="px-4 py-3">{req.leave_type?.name ?? '-'}</td>
                  <td className="px-4 py-3">
                    {req.starts_on} to {req.ends_on}
                  </td>
                  <td className="px-4 py-3">{req.requested_days}</td>
                  <td className="px-4 py-3">
                    <span className="rounded-full px-2 py-0.5 text-xs font-medium">
                      {req.status}
                    </span>
                  </td>
                  <td className="px-4 py-3 text-xs text-muted-foreground">{req.reason}</td>
                  <td className="px-4 py-3 text-right">
                    {req.status === 'pending' && permissions.can_approve && (
                      <span className="text-xs text-primary font-medium cursor-pointer">Review</span>
                    )}
                  </td>
                </tr>
              ))
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
}
