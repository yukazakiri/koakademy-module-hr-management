import AdminLayout from "@/components/administrators/admin-layout";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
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
import { Head, Link, router } from "@inertiajs/react";
import { Search, UserPlus, Users } from "lucide-react";
import React, { useState } from "react";

interface Person {
  id: string;
  first_name: string;
  last_name: string;
  email: string;
  person_type: "employee" | "ojt_internal_student" | "ojt_external";
  status: "active" | "inactive" | "completed" | "terminated";
  user_id?: number | null;
  student_id?: number | null;
  job_title?: string | null;
  department_name?: string | null;
  ojt_school_name?: string | null;
  supervisor?: {
    first_name: string;
    last_name: string;
  } | null;
}

interface Props {
  user?: User;
  people: {
    data: Person[];
    links?: unknown[];
    total: number;
  };
  filters: {
    type?: string;
    status?: string;
    search?: string;
  };
  permissions: {
    can_create: boolean;
    can_update: boolean;
    can_delete: boolean;
  };
}

const typeLabels: Record<Person["person_type"], string> = {
  employee: "Employee",
  ojt_internal_student: "Internal OJT",
  ojt_external: "External OJT",
};

const statusClass: Record<Person["status"], string> = {
  active: "bg-emerald-500/10 text-emerald-700 dark:text-emerald-300",
  inactive: "bg-slate-500/10 text-slate-700 dark:text-slate-300",
  completed: "bg-sky-500/10 text-sky-700 dark:text-sky-300",
  terminated: "bg-rose-500/10 text-rose-700 dark:text-rose-300",
};

export default function PeopleIndex({
  user,
  people,
  filters,
  permissions,
}: Props) {
  const [search, setSearch] = useState(filters.search ?? "");

  const applyFilters = (next: {
    type?: string;
    status?: string;
    search?: string;
  }) => {
    router.get(
      "/administrators/hr-management/people",
      {
        type: next.type ?? filters.type ?? "",
        status: next.status ?? filters.status ?? "",
        search: next.search ?? search,
      },
      { preserveState: true, replace: true },
    );
  };

  const submitSearch = (event: React.FormEvent) => {
    event.preventDefault();
    applyFilters({ search });
  };

  const clearFilters = () => {
    setSearch("");
    router.get(
      "/administrators/hr-management/people",
      {},
      { preserveState: true, replace: true },
    );
  };

  const hasActiveFilters = Boolean(filters.type || filters.status || filters.search);

  return (
    <AdminLayout user={user} title="People Management">
      <Head title="People Management" />

      <div className="mx-auto flex w-full max-w-[90rem] flex-col gap-6">
        <header className="border-border/70 bg-card/80 relative overflow-hidden rounded-2xl border px-6 py-7 shadow-sm backdrop-blur-xl sm:px-8 sm:py-9">
          <div className="from-primary/15 pointer-events-none absolute -top-28 -right-16 size-72 rounded-full bg-gradient-to-br to-emerald-500/10 blur-3xl" />
          <div className="relative flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div className="max-w-3xl">
              <div className="bg-primary/10 text-primary flex size-11 items-center justify-center rounded-xl">
                <Users className="size-5" aria-hidden="true" />
              </div>
              <p className="text-muted-foreground mt-5 text-xs font-semibold tracking-[0.12em] uppercase">
                Directory
              </p>
              <h1 className="text-foreground mt-2 text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">
                People Management
              </h1>
              <p className="text-muted-foreground mt-3 max-w-2xl text-sm leading-6 sm:text-base">
                Manage employees, internal OJT trainees, and external
                work-immersion students.
              </p>
            </div>
            {permissions.can_create ? (
              <div className="flex flex-wrap gap-2">
                <Button asChild size="lg">
                  <Link href="/administrators/hr-management/people/create">
                    <UserPlus className="size-4" /> Add person
                  </Link>
                </Button>
              </div>
            ) : null}
          </div>
        </header>

        <Card className="border-border/70">
          <CardContent className="flex flex-col gap-3 p-4">
            <div className="flex flex-col gap-3 lg:flex-row lg:items-center">
              <form
                onSubmit={submitSearch}
                className="flex w-full max-w-md items-center gap-2"
              >
                <div className="relative flex-1">
                  <Search
                    className="text-muted-foreground pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2"
                    aria-hidden="true"
                  />
                  <Input
                    value={search}
                    onChange={(event) => setSearch(event.target.value)}
                    placeholder="Search name, email, or code"
                    className="pl-9"
                    aria-label="Search people"
                  />
                </div>
                <Button type="submit" variant="outline">
                  Search
                </Button>
              </form>
              <div className="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
                <Select
                  value={filters.type || "all"}
                  onValueChange={(value) =>
                    applyFilters({ type: value === "all" ? "" : value })
                  }
                >
                  <SelectTrigger
                    className="w-full sm:w-48"
                    aria-label="Filter by type"
                  >
                    <SelectValue placeholder="All types" />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="all">All types</SelectItem>
                    <SelectItem value="employee">Employee</SelectItem>
                    <SelectItem value="ojt_internal_student">
                      Internal OJT
                    </SelectItem>
                    <SelectItem value="ojt_external">External OJT</SelectItem>
                  </SelectContent>
                </Select>
                <Select
                  value={filters.status || "all"}
                  onValueChange={(value) =>
                    applyFilters({ status: value === "all" ? "" : value })
                  }
                >
                  <SelectTrigger
                    className="w-full sm:w-48"
                    aria-label="Filter by status"
                  >
                    <SelectValue placeholder="All statuses" />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="all">All statuses</SelectItem>
                    <SelectItem value="active">Active</SelectItem>
                    <SelectItem value="inactive">Inactive</SelectItem>
                    <SelectItem value="completed">Completed</SelectItem>
                    <SelectItem value="terminated">Terminated</SelectItem>
                  </SelectContent>
                </Select>
                {hasActiveFilters ? (
                  <Button variant="ghost" size="sm" onClick={clearFilters}>
                    Clear
                  </Button>
                ) : null}
              </div>
            </div>
            <p className="text-muted-foreground text-xs">
              {people.total} record{people.total === 1 ? "" : "s"}
              {filters.type ? ` · ${filters.type}` : ""}
              {filters.status ? ` · ${filters.status}` : ""}
            </p>
          </CardContent>
        </Card>

        <Card className="border-border/70">
          <CardContent className="p-0">
            {people.data.length === 0 ? (
              <div className="flex flex-col items-center gap-3 px-6 py-16 text-center">
                <Users
                  className="text-muted-foreground size-9"
                  aria-hidden="true"
                />
                <div>
                  <p className="font-medium">No records found</p>
                  <p className="text-muted-foreground mt-1 text-sm">
                    Try a different search or add the first HR record.
                  </p>
                </div>
              </div>
            ) : (
              <div className="max-h-[36rem] overflow-auto">
                <Table className="border-collapse text-[13px]">
                  <TableHeader className="bg-muted sticky top-0 z-10 shadow-[0_1px_0_var(--border)]">
                    <TableRow className="hover:bg-transparent">
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Name
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Type
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Role / School
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Supervisor
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Status
                      </TableHead>
                      <TableHead className="px-3 text-right text-[11px] font-semibold tracking-wider uppercase">
                        Actions
                      </TableHead>
                    </TableRow>
                  </TableHeader>
                  <TableBody>
                    {people.data.map((person, index) => (
                      <TableRow
                        key={person.id}
                        className={index % 2 === 1 ? "bg-muted/40" : undefined}
                      >
                        <TableCell className="border-r-border/40 border-r px-3 py-2 font-medium">
                          {person.first_name} {person.last_name}
                          <div className="text-muted-foreground text-xs font-normal">
                            {person.email}
                          </div>
                        </TableCell>
                        <TableCell className="border-r-border/40 border-r px-3 py-2">
                          <Badge variant="outline">
                            {typeLabels[person.person_type] ??
                              person.person_type}
                          </Badge>
                        </TableCell>
                        <TableCell
                          className="text-muted-foreground max-w-52 truncate px-3 py-2"
                          title={
                            person.person_type === "employee"
                              ? (person.job_title ?? "-")
                              : (person.ojt_school_name ?? "-")
                          }
                        >
                          {person.person_type === "employee"
                            ? (person.job_title ?? "-")
                            : (person.ojt_school_name ?? "-")}
                        </TableCell>
                        <TableCell className="text-muted-foreground px-3 py-2">
                          {person.supervisor
                            ? `${person.supervisor.first_name} ${person.supervisor.last_name}`
                            : "-"}
                        </TableCell>
                        <TableCell className="border-r-border/40 border-r px-3 py-2">
                          <Badge className={statusClass[person.status]}>
                            {person.status}
                          </Badge>
                        </TableCell>
                        <TableCell className="px-3 py-2 text-right">
                          {permissions.can_update ? (
                            <Button asChild variant="ghost" size="sm">
                              <Link
                                href={`/administrators/hr-management/people/${person.id}/edit`}
                              >
                                Edit
                              </Link>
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
                        colSpan={6}
                        className="text-muted-foreground px-3 py-2 text-xs tabular-nums"
                      >
                        {people.data.length} of {people.total} records
                        {filters.type ? ` · ${filters.type}` : ""}
                        {filters.status ? ` · ${filters.status}` : ""}
                        {filters.search ? ` · “${filters.search}”` : ""}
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
