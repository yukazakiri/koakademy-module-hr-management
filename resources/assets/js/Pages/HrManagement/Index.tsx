import AdminLayout from "@/components/administrators/admin-layout";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@/components/ui/card";
import type { User } from "@/types/user";
import { Head, Link } from "@inertiajs/react";
import {
  CalendarClock,
  ClipboardCheck,
  GraduationCap,
  UserCheck,
  Users,
} from "lucide-react";

interface Counts {
  active_employees: number;
  internal_ojt: number;
  external_ojt: number;
  pending_corrections: number;
  pending_leave: number;
  pending_evaluations: number;
}

interface Permissions {
  can_manage_people: boolean;
  can_approve_attendance: boolean;
  can_approve_leave: boolean;
  can_finalize_evaluations: boolean;
}

interface Props {
  user?: Partial<User> & { name?: string; email?: string };
  counts: Counts;
  permissions: Permissions;
}

const HR_LINKS = {
  people: "/administrators/hr-management/people",
  attendance: "/administrators/hr-management/attendance",
  leave: "/administrators/hr-management/leave",
  evaluations: "/administrators/hr-management/evaluations",
};

export default function HrManagementIndex({ user, counts, permissions }: Props) {
  const safeCounts: Counts = {
    active_employees: counts?.active_employees ?? 0,
    internal_ojt: counts?.internal_ojt ?? 0,
    external_ojt: counts?.external_ojt ?? 0,
    pending_corrections: counts?.pending_corrections ?? 0,
    pending_leave: counts?.pending_leave ?? 0,
    pending_evaluations: counts?.pending_evaluations ?? 0,
  };

  const pendingTotal =
    safeCounts.pending_corrections +
    safeCounts.pending_leave +
    safeCounts.pending_evaluations;

  return (
    <AdminLayout user={user as User | undefined} title="HR Management">
      <Head title="HR Management" />

      <div className="mx-auto flex w-full max-w-[90rem] flex-col gap-6">
        <header className="border-border/70 bg-card/80 relative overflow-hidden rounded-2xl border px-6 py-7 shadow-sm backdrop-blur-xl sm:px-8 sm:py-9">
          <div className="from-primary/15 pointer-events-none absolute -top-28 -right-16 size-72 rounded-full bg-gradient-to-br to-emerald-500/10 blur-3xl" />
          <div className="relative flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div className="max-w-3xl">
              <div className="bg-primary/10 text-primary flex size-11 items-center justify-center rounded-xl">
                <Users className="size-5" aria-hidden="true" />
              </div>
              <p className="text-muted-foreground mt-5 text-xs font-semibold tracking-[0.12em] uppercase">
                People operations
              </p>
              <h1 className="text-foreground mt-2 text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">
                HR Management
              </h1>
              <p className="text-muted-foreground mt-3 max-w-2xl text-sm leading-6 sm:text-base">
                Employee and OJT records, attendance corrections, leave
                balances, and evaluations in one administrator workspace.
              </p>
              {pendingTotal > 0 ? (
                <div className="mt-4">
                  <Badge variant="outline">
                    {pendingTotal} item{pendingTotal === 1 ? "" : "s"} awaiting
                    review
                  </Badge>
                </div>
              ) : null}
            </div>
            <div className="flex flex-wrap gap-2">
              <Button asChild variant="outline" size="lg">
                <Link href={HR_LINKS.people}>
                  <Users className="size-4" /> People
                </Link>
              </Button>
              <Button asChild variant="outline" size="lg">
                <Link href={HR_LINKS.attendance}>
                  <ClipboardCheck className="size-4" /> Attendance
                </Link>
              </Button>
              <Button asChild size="lg">
                <Link href={HR_LINKS.leave}>
                  <CalendarClock className="size-4" /> Leave
                </Link>
              </Button>
            </div>
          </div>
        </header>

        <div className="grid gap-4 md:grid-cols-3">
          <Card className="border-border/70 bg-card/70">
            <CardContent className="flex items-center justify-between gap-4 p-5">
              <div>
                <p className="text-muted-foreground text-xs font-semibold tracking-wider uppercase">
                  Active employees
                </p>
                <p className="mt-1 text-3xl font-semibold tabular-nums">
                  {safeCounts.active_employees}
                </p>
              </div>
              <UserCheck className="text-primary size-6" aria-hidden="true" />
            </CardContent>
          </Card>
          <Card className="border-border/70 bg-card/70">
            <CardContent className="flex items-center justify-between gap-4 p-5">
              <div>
                <p className="text-muted-foreground text-xs font-semibold tracking-wider uppercase">
                  Internal OJT
                </p>
                <p className="mt-1 text-3xl font-semibold tabular-nums">
                  {safeCounts.internal_ojt}
                </p>
              </div>
              <GraduationCap
                className="size-6 text-sky-600"
                aria-hidden="true"
              />
            </CardContent>
          </Card>
          <Card className="border-border/70 bg-card/70">
            <CardContent className="flex items-center justify-between gap-4 p-5">
              <div>
                <p className="text-muted-foreground text-xs font-semibold tracking-wider uppercase">
                  External OJT
                </p>
                <p className="mt-1 text-3xl font-semibold tabular-nums">
                  {safeCounts.external_ojt}
                </p>
              </div>
              <Users
                className="size-6 text-emerald-600"
                aria-hidden="true"
              />
            </CardContent>
          </Card>
        </div>

        <div className="grid gap-4 md:grid-cols-3">
          <Card className="border-border/70 bg-card/70">
            <CardHeader className="pb-2">
              <CardTitle className="text-sm font-medium">
                Pending corrections
              </CardTitle>
              <CardDescription>Attendance reviews</CardDescription>
            </CardHeader>
            <CardContent className="flex items-end justify-between gap-4">
              <p className="text-3xl font-semibold tabular-nums">
                {safeCounts.pending_corrections}
              </p>
              {permissions.can_approve_attendance ? (
                <Button asChild variant="outline" size="sm">
                  <Link href={HR_LINKS.attendance}>Review</Link>
                </Button>
              ) : null}
            </CardContent>
          </Card>
          <Card className="border-border/70 bg-card/70">
            <CardHeader className="pb-2">
              <CardTitle className="text-sm font-medium">
                Pending leave
              </CardTitle>
              <CardDescription>Leave approvals</CardDescription>
            </CardHeader>
            <CardContent className="flex items-end justify-between gap-4">
              <p className="text-3xl font-semibold tabular-nums">
                {safeCounts.pending_leave}
              </p>
              {permissions.can_approve_leave ? (
                <Button asChild variant="outline" size="sm">
                  <Link href={HR_LINKS.leave}>Review</Link>
                </Button>
              ) : null}
            </CardContent>
          </Card>
          <Card className="border-border/70 bg-card/70">
            <CardHeader className="pb-2">
              <CardTitle className="text-sm font-medium">
                Pending evaluations
              </CardTitle>
              <CardDescription>Submitted reviews</CardDescription>
            </CardHeader>
            <CardContent className="flex items-end justify-between gap-4">
              <p className="text-3xl font-semibold tabular-nums">
                {safeCounts.pending_evaluations}
              </p>
              {permissions.can_finalize_evaluations ? (
                <Button asChild variant="outline" size="sm">
                  <Link href={HR_LINKS.evaluations}>Review</Link>
                </Button>
              ) : null}
            </CardContent>
          </Card>
        </div>
      </div>
    </AdminLayout>
  );
}
