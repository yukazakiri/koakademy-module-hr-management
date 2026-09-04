import AdminLayout from "@/components/administrators/admin-layout";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import type { User } from "@/types/user";
import { Head, Link, useForm } from "@inertiajs/react";
import { Users } from "lucide-react";

interface SupervisorOption {
  id: string;
  first_name: string;
  last_name: string;
  job_title?: string | null;
}

interface Person {
  id: string;
  first_name: string;
  middle_name?: string | null;
  last_name: string;
  email: string;
  person_type: "employee" | "ojt_internal_student" | "ojt_external";
  status: "active" | "inactive" | "completed" | "terminated";
  department_name?: string | null;
  job_title?: string | null;
  ojt_school_name?: string | null;
  supervisor_hr_person_id?: string | null;
}

interface Props {
  user?: User;
  person: Person;
  supervisors: SupervisorOption[];
}

export default function PeopleEdit({ user, person, supervisors }: Props) {
  const { data, setData, put, processing, errors } = useForm({
    first_name: person.first_name ?? "",
    middle_name: person.middle_name ?? "",
    last_name: person.last_name ?? "",
    email: person.email ?? "",
    person_type: person.person_type,
    status: person.status,
    department_name: person.department_name ?? "",
    job_title: person.job_title ?? "",
    ojt_school_name: person.ojt_school_name ?? "",
    supervisor_hr_person_id: person.supervisor_hr_person_id ?? "",
  });

  const submit = (event: React.FormEvent) => {
    event.preventDefault();
    put(`/administrators/hr-management/people/${person.id}`);
  };

  return (
    <AdminLayout user={user} title="Edit HR Record">
      <Head title={`Edit ${person.first_name} ${person.last_name}`} />

      <div className="mx-auto flex w-full max-w-[60rem] flex-col gap-6">
        <header className="border-border/70 bg-card/80 relative overflow-hidden rounded-2xl border px-6 py-7 shadow-sm backdrop-blur-xl sm:px-8">
          <div className="from-primary/15 pointer-events-none absolute -top-28 -right-16 size-72 rounded-full bg-gradient-to-br to-emerald-500/10 blur-3xl" />
          <div className="relative max-w-3xl">
            <div className="bg-primary/10 text-primary flex size-11 items-center justify-center rounded-xl">
              <Users className="size-5" aria-hidden="true" />
            </div>
            <p className="text-muted-foreground mt-5 text-xs font-semibold tracking-[0.12em] uppercase">
              Directory
            </p>
            <h1 className="text-foreground mt-2 text-3xl font-semibold tracking-[-0.04em]">
              Edit {person.first_name} {person.last_name}
            </h1>
            <p className="text-muted-foreground mt-3 text-sm leading-6">
              Update identity, assignment, department, and status. Linked login
              and student associations are managed through HR validation.
            </p>
          </div>
        </header>

        <Card className="border-border/70">
          <CardContent className="p-6">
            <form onSubmit={submit} className="grid gap-5 sm:grid-cols-2">
              <div className="grid gap-2">
                <Label htmlFor="first_name">First name</Label>
                <Input
                  id="first_name"
                  value={data.first_name}
                  onChange={(event) =>
                    setData("first_name", event.target.value)
                  }
                />
                {errors.first_name ? (
                  <p className="text-xs text-rose-600">{errors.first_name}</p>
                ) : null}
              </div>
              <div className="grid gap-2">
                <Label htmlFor="last_name">Last name</Label>
                <Input
                  id="last_name"
                  value={data.last_name}
                  onChange={(event) =>
                    setData("last_name", event.target.value)
                  }
                />
                {errors.last_name ? (
                  <p className="text-xs text-rose-600">{errors.last_name}</p>
                ) : null}
              </div>
              <div className="grid gap-2 sm:col-span-2">
                <Label htmlFor="email">Email</Label>
                <Input
                  id="email"
                  type="email"
                  value={data.email}
                  onChange={(event) => setData("email", event.target.value)}
                />
                {errors.email ? (
                  <p className="text-xs text-rose-600">{errors.email}</p>
                ) : null}
              </div>
              <div className="grid gap-2">
                <Label htmlFor="person_type">Person type</Label>
                <Select
                  value={data.person_type}
                  onValueChange={(value) =>
                    setData(
                      "person_type",
                      value as Person["person_type"],
                    )
                  }
                >
                  <SelectTrigger id="person_type">
                    <SelectValue />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="employee">Employee</SelectItem>
                    <SelectItem value="ojt_internal_student">
                      Internal OJT
                    </SelectItem>
                    <SelectItem value="ojt_external">External OJT</SelectItem>
                  </SelectContent>
                </Select>
              </div>
              <div className="grid gap-2">
                <Label htmlFor="status">Status</Label>
                <Select
                  value={data.status}
                  onValueChange={(value) =>
                    setData("status", value as Person["status"])
                  }
                >
                  <SelectTrigger id="status">
                    <SelectValue />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="active">Active</SelectItem>
                    <SelectItem value="inactive">Inactive</SelectItem>
                    <SelectItem value="completed">Completed</SelectItem>
                    <SelectItem value="terminated">Terminated</SelectItem>
                  </SelectContent>
                </Select>
              </div>
              <div className="grid gap-2">
                <Label htmlFor="department_name">Department</Label>
                <Input
                  id="department_name"
                  value={data.department_name}
                  onChange={(event) =>
                    setData("department_name", event.target.value)
                  }
                />
              </div>
              <div className="grid gap-2">
                <Label htmlFor="job_title">Job title</Label>
                <Input
                  id="job_title"
                  value={data.job_title}
                  onChange={(event) =>
                    setData("job_title", event.target.value)
                  }
                />
              </div>
              <div className="grid gap-2 sm:col-span-2">
                <Label htmlFor="ojt_school_name">OJT school</Label>
                <Input
                  id="ojt_school_name"
                  value={data.ojt_school_name}
                  onChange={(event) =>
                    setData("ojt_school_name", event.target.value)
                  }
                />
              </div>
              <div className="grid gap-2 sm:col-span-2">
                <Label htmlFor="supervisor">Supervisor</Label>
                <Select
                  value={data.supervisor_hr_person_id || "none"}
                  onValueChange={(value) =>
                    setData(
                      "supervisor_hr_person_id",
                      value === "none" ? "" : value,
                    )
                  }
                >
                  <SelectTrigger id="supervisor">
                    <SelectValue placeholder="No supervisor" />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="none">No supervisor</SelectItem>
                    {supervisors.map((supervisor) => (
                      <SelectItem key={supervisor.id} value={supervisor.id}>
                        {supervisor.first_name} {supervisor.last_name}
                        {supervisor.job_title
                          ? ` · ${supervisor.job_title}`
                          : ""}
                      </SelectItem>
                    ))}
                  </SelectContent>
                </Select>
              </div>
              <div className="flex flex-wrap gap-2 sm:col-span-2">
                <Button type="submit" disabled={processing}>
                  {processing ? "Saving…" : "Save changes"}
                </Button>
                <Button asChild variant="outline">
                  <Link href="/administrators/hr-management/people">
                    Cancel
                  </Link>
                </Button>
              </div>
            </form>
          </CardContent>
        </Card>
      </div>
    </AdminLayout>
  );
}
