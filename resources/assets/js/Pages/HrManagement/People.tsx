import AdminLayout from "@/components/administrators/admin-layout";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import {
  Table,
  TableBody,
  TableCell,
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

  const submitSearch = (event: React.FormEvent) => {
    event.preventDefault();
    router.get(
      "/administrators/hr-management/people",
      { ...filters, search },
      { preserveState: true, replace: true },
    );
  };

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
                  <Link href="/administrators/hr-management/people#create">
                    <UserPlus className="size-4" /> Add person
                  </Link>
                </Button>
              </div>
            ) : null}
          </div>
        </header>

        <Card className="border-border/70">
          <CardContent className="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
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
              <Table>
                <TableHeader>
                  <TableRow>
                    <TableHead>Name</TableHead>
                    <TableHead>Type</TableHead>
                    <TableHead>Role / School</TableHead>
                    <TableHead>Supervisor</TableHead>
                    <TableHead>Status</TableHead>
                    <TableHead className="text-right">Actions</TableHead>
                  </TableRow>
                </TableHeader>
                <TableBody>
                  {people.data.map((person) => (
                    <TableRow key={person.id}>
                      <TableCell className="font-medium">
                        {person.first_name} {person.last_name}
                        <div className="text-muted-foreground text-xs font-normal">
                          {person.email}
                        </div>
                      </TableCell>
                      <TableCell>
                        <Badge variant="outline">
                          {typeLabels[person.person_type] ?? person.person_type}
                        </Badge>
                      </TableCell>
                      <TableCell className="text-muted-foreground">
                        {person.person_type === "employee"
                          ? (person.job_title ?? "-")
                          : (person.ojt_school_name ?? "-")}
                      </TableCell>
                      <TableCell className="text-muted-foreground">
                        {person.supervisor
                          ? `${person.supervisor.first_name} ${person.supervisor.last_name}`
                          : "-"}
                      </TableCell>
                      <TableCell>
                        <Badge className={statusClass[person.status]}>
                          {person.status}
                        </Badge>
                      </TableCell>
                      <TableCell className="text-right">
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
              </Table>
            )}
          </CardContent>
        </Card>
      </div>
    </AdminLayout>
  );
}
