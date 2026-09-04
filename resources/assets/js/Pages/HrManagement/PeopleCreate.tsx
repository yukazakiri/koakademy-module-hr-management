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
import { UserPlus } from "lucide-react";

interface SupervisorOption {
  id: string;
  first_name: string;
  last_name: string;
  job_title?: string | null;
}

interface Props {
  user?: User;
  supervisors: SupervisorOption[];
}

type PersonType = "employee" | "ojt_internal_student" | "ojt_external";

export default function PeopleCreate({ user, supervisors }: Props) {
  const { data, setData, post, processing, errors } = useForm({
    first_name: "",
    middle_name: "",
    last_name: "",
    email: "",
    person_type: "employee" as PersonType,
    status: "active",
    employee_code: "",
    job_title: "",
    employment_type: "",
    department_name: "",
    work_email: "",
    work_location: "",
    ojt_school_name: "",
    ojt_program_name: "",
    ojt_coordinator_name: "",
    ojt_coordinator_email: "",
    supervisor_hr_person_id: "",
  });

  const submit = (event: React.FormEvent) => {
    event.preventDefault();
    post("/administrators/hr-management/people");
  };

  const isOjt = data.person_type !== "employee";

  return (
    <AdminLayout user={user} title="Add HR Record">
      <Head title="Add HR Record" />

      <div className="mx-auto flex w-full max-w-[60rem] flex-col gap-6">
        <header className="border-border/70 bg-card/80 relative overflow-hidden rounded-2xl border px-6 py-7 shadow-sm backdrop-blur-xl sm:px-8">
          <div className="from-primary/15 pointer-events-none absolute -top-28 -right-16 size-72 rounded-full bg-gradient-to-br to-emerald-500/10 blur-3xl" />
          <div className="relative max-w-3xl">
            <div className="bg-primary/10 text-primary flex size-11 items-center justify-center rounded-xl">
              <UserPlus className="size-5" aria-hidden="true" />
            </div>
            <p className="text-muted-foreground mt-5 text-xs font-semibold tracking-[0.12em] uppercase">
              Directory
            </p>
            <h1 className="text-foreground mt-2 text-3xl font-semibold tracking-[-0.04em]">
              Add HR Record
            </h1>
            <p className="text-muted-foreground mt-3 text-sm leading-6">
              Register an employee, internal OJT trainee, or external
              work-immersion student. Login accounts are optional.
            </p>
          </div>
        </header>

        <form onSubmit={submit} className="flex flex-col gap-6">
          <Card className="border-border/70">
            <CardContent className="grid gap-5 p-6 sm:grid-cols-2">
              <div className="grid gap-2">
                <Label htmlFor="person_type">Person type</Label>
                <Select
                  value={data.person_type}
                  onValueChange={(value) =>
                    setData("person_type", value as PersonType)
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
                {errors.person_type ? (
                  <p className="text-xs text-rose-600">{errors.person_type}</p>
                ) : null}
              </div>
              <div className="grid gap-2">
                <Label htmlFor="status">Status</Label>
                <Select
                  value={data.status}
                  onValueChange={(value) => setData("status", value)}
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
              <div className="grid gap-2">
                <Label htmlFor="middle_name">Middle name (optional)</Label>
                <Input
                  id="middle_name"
                  value={data.middle_name}
                  onChange={(event) =>
                    setData("middle_name", event.target.value)
                  }
                />
              </div>
              <div className="grid gap-2">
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
            </CardContent>
          </Card>

          {!isOjt ? (
            <Card className="border-border/70">
              <CardContent className="grid gap-5 p-6 sm:grid-cols-2">
                <h2 className="text-sm font-semibold sm:col-span-2">
                  Employment details
                </h2>
                <div className="grid gap-2">
                  <Label htmlFor="employee_code">Employee code</Label>
                  <Input
                    id="employee_code"
                    value={data.employee_code}
                    onChange={(event) =>
                      setData("employee_code", event.target.value)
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
                <div className="grid gap-2">
                  <Label htmlFor="employment_type">Employment type</Label>
                  <Input
                    id="employment_type"
                    placeholder="permanent, contractual…"
                    value={data.employment_type}
                    onChange={(event) =>
                      setData("employment_type", event.target.value)
                    }
                  />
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
                  <Label htmlFor="work_email">Work email</Label>
                  <Input
                    id="work_email"
                    type="email"
                    value={data.work_email}
                    onChange={(event) =>
                      setData("work_email", event.target.value)
                    }
                  />
                </div>
                <div className="grid gap-2">
                  <Label htmlFor="work_location">Work location</Label>
                  <Input
                    id="work_location"
                    value={data.work_location}
                    onChange={(event) =>
                      setData("work_location", event.target.value)
                    }
                  />
                </div>
              </CardContent>
            </Card>
          ) : (
            <Card className="border-border/70">
              <CardContent className="grid gap-5 p-6 sm:grid-cols-2">
                <h2 className="text-sm font-semibold sm:col-span-2">
                  OJT placement details
                </h2>
                <div className="grid gap-2">
                  <Label htmlFor="ojt_school_name">OJT school</Label>
                  <Input
                    id="ojt_school_name"
                    value={data.ojt_school_name}
                    onChange={(event) =>
                      setData("ojt_school_name", event.target.value)
                    }
                  />
                </div>
                <div className="grid gap-2">
                  <Label htmlFor="ojt_program_name">OJT program</Label>
                  <Input
                    id="ojt_program_name"
                    value={data.ojt_program_name}
                    onChange={(event) =>
                      setData("ojt_program_name", event.target.value)
                    }
                  />
                </div>
                <div className="grid gap-2">
                  <Label htmlFor="ojt_coordinator_name">
                    Coordinator name
                  </Label>
                  <Input
                    id="ojt_coordinator_name"
                    value={data.ojt_coordinator_name}
                    onChange={(event) =>
                      setData("ojt_coordinator_name", event.target.value)
                    }
                  />
                </div>
                <div className="grid gap-2">
                  <Label htmlFor="ojt_coordinator_email">
                    Coordinator email
                  </Label>
                  <Input
                    id="ojt_coordinator_email"
                    type="email"
                    value={data.ojt_coordinator_email}
                    onChange={(event) =>
                      setData("ojt_coordinator_email", event.target.value)
                    }
                  />
                  {errors.ojt_coordinator_email ? (
                    <p className="text-xs text-rose-600">
                      {errors.ojt_coordinator_email}
                    </p>
                  ) : null}
                </div>
              </CardContent>
            </Card>
          )}

          <Card className="border-border/70">
            <CardContent className="grid gap-5 p-6">
              <div className="grid gap-2">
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
              <div className="flex flex-wrap gap-2">
                <Button type="submit" disabled={processing}>
                  {processing ? "Saving…" : "Create record"}
                </Button>
                <Button asChild variant="outline">
                  <Link href="/administrators/hr-management/people">
                    Cancel
                  </Link>
                </Button>
              </div>
            </CardContent>
          </Card>
        </form>
      </div>
    </AdminLayout>
  );
}
