import AdminLayout from "@/components/administrators/admin-layout";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import {
  Table,
  TableBody,
  TableCell,
  TableFooter,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import type { User } from "@/types/user";
import { Head, router } from "@inertiajs/react";
import { CalendarClock } from "lucide-react";
import { useState } from "react";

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
  user?: User;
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

const statusClass: Record<string, string> = {
  pending: "bg-amber-500/10 text-amber-700 dark:text-amber-300",
  approved: "bg-emerald-500/10 text-emerald-700 dark:text-emerald-300",
  rejected: "bg-rose-500/10 text-rose-700 dark:text-rose-300",
  cancelled: "bg-slate-500/10 text-slate-700 dark:text-slate-300",
};

export default function LeaveIndex({
  user,
  requests,
  balances,
  permissions,
}: Props) {
  const [pendingId, setPendingId] = useState<string | null>(null);

  const postAction = (
    id: string,
    action: "approve" | "reject" | "cancel",
  ) => {
    setPendingId(`${action}-${id}`);
    router.post(
      `/administrators/hr-management/leave/requests/${id}/${action}`,
      {},
      { onFinish: () => setPendingId(null) },
    );
  };

  return (
    <AdminLayout user={user} title="Leave Management">
      <Head title="Leave Management" />

      <div className="mx-auto flex w-full max-w-[90rem] flex-col gap-6">
        <header className="border-border/70 bg-card/80 relative overflow-hidden rounded-2xl border px-6 py-7 shadow-sm backdrop-blur-xl sm:px-8 sm:py-9">
          <div className="from-primary/15 pointer-events-none absolute -top-28 -right-16 size-72 rounded-full bg-gradient-to-br to-emerald-500/10 blur-3xl" />
          <div className="relative max-w-3xl">
            <div className="bg-primary/10 text-primary flex size-11 items-center justify-center rounded-xl">
              <CalendarClock className="size-5" aria-hidden="true" />
            </div>
            <p className="text-muted-foreground mt-5 text-xs font-semibold tracking-[0.12em] uppercase">
              Time off
            </p>
            <h1 className="text-foreground mt-2 text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">
              Leave Management
            </h1>
            <p className="text-muted-foreground mt-3 max-w-2xl text-sm leading-6 sm:text-base">
              Leave types, simple balances, request approval workflow, and
              supervisor overrides.
            </p>
          </div>
        </header>

        <Card className="border-border/70">
          <CardContent className="p-4 sm:p-5">
            <h2 className="text-sm font-semibold">Balances</h2>
            {balances.length === 0 ? (
              <p className="text-muted-foreground mt-2 text-sm">
                No balances configured yet.
              </p>
            ) : (
              <div className="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                {balances.slice(0, 6).map((balance) => (
                  <div
                    key={balance.id}
                    className="border-border/70 rounded-xl border p-3"
                  >
                    <p className="text-sm font-medium">
                      {balance.person?.first_name} {balance.person?.last_name}
                    </p>
                    <p className="text-muted-foreground text-xs">
                      {balance.leave_type?.name} · {balance.period_year}
                    </p>
                    <p className="mt-2 text-sm tabular-nums">
                      <span className="font-semibold">
                        {balance.remaining_days}
                      </span>{" "}
                      remaining · {balance.used_days}/{balance.available_days}{" "}
                      used
                    </p>
                  </div>
                ))}
              </div>
            )}
          </CardContent>
        </Card>

        <Card className="border-border/70">
          <CardContent className="p-0">
            {requests.data.length === 0 ? (
              <div className="flex flex-col items-center gap-3 px-6 py-16 text-center">
                <CalendarClock
                  className="text-muted-foreground size-9"
                  aria-hidden="true"
                />
                <div>
                  <p className="font-medium">No leave requests found</p>
                  <p className="text-muted-foreground mt-1 text-sm">
                    New requests will appear here for review.
                  </p>
                </div>
              </div>
            ) : (
              <div className="max-h-[36rem] overflow-auto">
                <Table className="border-collapse text-[13px]">
                  <TableHeader className="bg-muted sticky top-0 z-10 shadow-[0_1px_0_var(--border)]">
                    <TableRow className="hover:bg-transparent">
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Person
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Type
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Dates
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Days
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Status
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Reason
                      </TableHead>
                      <TableHead className="px-3 text-right text-[11px] font-semibold tracking-wider uppercase">
                        Actions
                      </TableHead>
                    </TableRow>
                  </TableHeader>
                  <TableBody>
                    {requests.data.map((req, index) => (
                    <TableRow
                      key={req.id}
                      className={index % 2 === 1 ? "bg-muted/40" : undefined}
                    >
                      <TableCell className="border-r-border/40 border-r px-3 py-2 font-medium">
                        {req.person?.first_name} {req.person?.last_name}
                      </TableCell>
                      <TableCell className="border-r-border/40 border-r px-3 py-2">
                        {req.leave_type?.name ?? "-"}
                      </TableCell>
                      <TableCell className="border-r-border/40 border-r px-3 py-2 tabular-nums">
                        {req.starts_on} to {req.ends_on}
                      </TableCell>
                      <TableCell className="border-r-border/40 border-r px-3 py-2 tabular-nums">
                        {req.requested_days}
                      </TableCell>
                      <TableCell className="border-r-border/40 border-r px-3 py-2">
                        <Badge
                          className={
                            statusClass[req.status] ?? statusClass.pending
                          }
                        >
                          {req.status}
                        </Badge>
                      </TableCell>
                      <TableCell
                        className="text-muted-foreground max-w-56 truncate px-3 py-2 text-xs"
                        title={req.reason}
                      >
                        {req.reason}
                      </TableCell>
                      <TableCell className="px-3 py-2 text-right">
                        {req.status === "pending" &&
                        permissions.can_approve ? (
                          <div className="flex justify-end gap-2">
                            <Button
                              size="sm"
                              disabled={pendingId === `approve-${req.id}`}
                              onClick={() => postAction(req.id, "approve")}
                            >
                              Approve
                            </Button>
                            <Button
                              size="sm"
                              variant="outline"
                              disabled={pendingId === `reject-${req.id}`}
                              onClick={() => postAction(req.id, "reject")}
                            >
                              Reject
                            </Button>
                          </div>
                        ) : req.status === "approved" &&
                          permissions.can_override ? (
                          <Button
                            size="sm"
                            variant="outline"
                            disabled={pendingId === `cancel-${req.id}`}
                            onClick={() => postAction(req.id, "cancel")}
                          >
                            Cancel
                          </Button>
                        ) : (
                          <span className="text-muted-foreground text-xs">
                            —
                          </span>
                        )}
                      </TableCell>
                    </TableRow>
                  ))}
                  </TableBody>
                  <TableFooter>
                    <TableRow>
                      <TableCell
                        colSpan={7}
                        className="text-muted-foreground px-3 py-2 text-xs tabular-nums"
                      >
                        {requests.data.length} request
                        {requests.data.length === 1 ? "" : "s"}
                      </TableCell>
                    </TableRow>
                  </TableFooter>
                </Table>
              </div>
            )}
          </CardContent>
        </Card>
      </div>
    </AdminLayout>
  );
}
