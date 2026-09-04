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
import { ClipboardCheck } from "lucide-react";
import { useState } from "react";

interface AttendanceLog {
  id: string;
  attendance_date: string;
  status: string;
  started_at?: string | null;
  ended_at?: string | null;
  notes?: string | null;
  person?: {
    first_name: string;
    last_name: string;
    email: string;
  };
}

interface Correction {
  id: string;
  attendance_date: string;
  requested_started_at?: string | null;
  requested_ended_at?: string | null;
  reason: string;
  status: string;
  person?: {
    first_name: string;
    last_name: string;
  };
}

interface Props {
  user?: User;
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

function formatTime(value?: string | null): string {
  if (!value) {
    return "-";
  }

  return value.length >= 16 ? value.slice(11, 16) : value;
}

function formatDate(value: string): string {
  return value.length >= 10 ? value.slice(0, 10) : value;
}

export default function AttendanceIndex({
  user,
  logs,
  pending_corrections,
  filters,
  permissions,
}: Props) {
  const [pendingId, setPendingId] = useState<string | null>(null);

  const approve = (id: string) => {
    setPendingId(id);
    router.post(
      `/administrators/hr-management/attendance/corrections/${id}/approve`,
      {},
      { onFinish: () => setPendingId(null) },
    );
  };

  const reject = (id: string) => {
    const review_notes = window.prompt("Rejection reason (required):", "");

    if (review_notes === null || review_notes.trim() === "") {
      return;
    }

    setPendingId(id);
    router.post(
      `/administrators/hr-management/attendance/corrections/${id}/reject`,
      { review_notes: review_notes.trim() },
      { onFinish: () => setPendingId(null) },
    );
  };

  return (
    <AdminLayout user={user} title="Attendance & Corrections">
      <Head title="Attendance & Corrections" />

      <div className="mx-auto flex w-full max-w-[90rem] flex-col gap-6">
        <header className="border-border/70 bg-card/80 relative overflow-hidden rounded-2xl border px-6 py-7 shadow-sm backdrop-blur-xl sm:px-8 sm:py-9">
          <div className="from-primary/15 pointer-events-none absolute -top-28 -right-16 size-72 rounded-full bg-gradient-to-br to-emerald-500/10 blur-3xl" />
          <div className="relative max-w-3xl">
            <div className="bg-primary/10 text-primary flex size-11 items-center justify-center rounded-xl">
              <ClipboardCheck className="size-5" aria-hidden="true" />
            </div>
            <p className="text-muted-foreground mt-5 text-xs font-semibold tracking-[0.12em] uppercase">
              Timekeeping
            </p>
            <h1 className="text-foreground mt-2 text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">
              Attendance & Corrections
            </h1>
            <p className="text-muted-foreground mt-3 max-w-2xl text-sm leading-6 sm:text-base">
              Manual attendance tracking, operational corrections, and
              supervisor approvals.
            </p>
          </div>
        </header>

        {pending_corrections.length > 0 && permissions.can_approve ? (
          <Card className="border-amber-200/70 bg-amber-50/50 dark:border-amber-900/50 dark:bg-amber-950/20">
            <CardContent className="p-4 sm:p-5">
              <h2 className="text-sm font-semibold text-amber-900 dark:text-amber-200">
                Pending corrections ({pending_corrections.length})
              </h2>
              <div className="mt-3 divide-y divide-amber-200/50 dark:divide-amber-900/40">
                {pending_corrections.map((correction) => (
                  <div
                    key={correction.id}
                    className="flex flex-col gap-3 py-3 text-sm sm:flex-row sm:items-center sm:justify-between"
                  >
                    <div>
                      <span className="font-medium">
                        {correction.person?.first_name}{" "}
                        {correction.person?.last_name}
                      </span>
                      <span className="text-muted-foreground ml-2 text-xs">
                        Requested {formatDate(correction.attendance_date)}
                        {correction.requested_started_at
                          ? ` · in ${formatTime(correction.requested_started_at)}`
                          : ""}
                        {correction.requested_ended_at
                          ? ` · out ${formatTime(correction.requested_ended_at)}`
                          : ""}
                      </span>
                      <p className="text-muted-foreground mt-0.5 text-xs">
                        Reason: {correction.reason}
                      </p>
                    </div>
                    <div className="flex gap-2">
                      <Button
                        size="sm"
                        disabled={pendingId === correction.id}
                        onClick={() => approve(correction.id)}
                      >
                        {pendingId === correction.id
                          ? "Working…"
                          : "Approve"}
                      </Button>
                      <Button
                        size="sm"
                        variant="outline"
                        disabled={pendingId === correction.id}
                        onClick={() => reject(correction.id)}
                      >
                        Reject
                      </Button>
                    </div>
                  </div>
                ))}
              </div>
            </CardContent>
          </Card>
        ) : null}

        <Card className="border-border/70">
          <CardContent className="p-0">
            {logs.data.length === 0 ? (
              <div className="flex flex-col items-center gap-3 px-6 py-16 text-center">
                <ClipboardCheck
                  className="text-muted-foreground size-9"
                  aria-hidden="true"
                />
                <div>
                  <p className="font-medium">No attendance records found</p>
                  <p className="text-muted-foreground mt-1 text-sm">
                    {filters.date || filters.status
                      ? "Try clearing the current filters."
                      : "Manual logs will appear here once recorded."}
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
                        Date
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Check-in
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Check-out
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Status
                      </TableHead>
                      <TableHead className="px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Notes
                      </TableHead>
                    </TableRow>
                  </TableHeader>
                  <TableBody>
                    {logs.data.map((log, index) => (
                      <TableRow
                        key={log.id}
                        className={index % 2 === 1 ? "bg-muted/40" : undefined}
                      >
                        <TableCell className="border-r-border/40 border-r px-3 py-2 font-medium">
                          {log.person?.first_name} {log.person?.last_name}
                        </TableCell>
                        <TableCell className="border-r-border/40 border-r px-3 py-2 tabular-nums">
                          {formatDate(log.attendance_date)}
                        </TableCell>
                        <TableCell className="border-r-border/40 border-r px-3 py-2 tabular-nums">
                          {formatTime(log.started_at)}
                        </TableCell>
                        <TableCell className="border-r-border/40 border-r px-3 py-2 tabular-nums">
                          {formatTime(log.ended_at)}
                        </TableCell>
                        <TableCell className="border-r-border/40 border-r px-3 py-2">
                          <Badge variant="outline">{log.status}</Badge>
                        </TableCell>
                        <TableCell
                          className="text-muted-foreground max-w-64 truncate px-3 py-2 text-xs"
                          title={log.notes ?? "-"}
                        >
                          {log.notes ?? "-"}
                        </TableCell>
                      </TableRow>
                    ))}
                  </TableBody>
                  <TableFooter>
                    <TableRow>
                      <TableCell
                        colSpan={6}
                        className="text-muted-foreground px-3 py-2 text-xs tabular-nums"
                      >
                        {logs.data.length} record
                        {logs.data.length === 1 ? "" : "s"}
                        {filters.date ? ` · ${filters.date}` : ""}
                        {filters.status ? ` · ${filters.status}` : ""}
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
