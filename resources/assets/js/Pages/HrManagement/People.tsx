import React, { useState } from 'react';

interface Person {
  id: string;
  first_name: string;
  last_name: string;
  email: string;
  person_type: 'employee' | 'ojt_internal_student' | 'ojt_external';
  status: 'active' | 'inactive' | 'completed' | 'terminated';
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
  people: {
    data: Person[];
    links: any[];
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

export default function PeopleIndex({ people, filters, permissions }: Props) {
  const [search, setSearch] = useState(filters.search ?? '');

  const typeLabels = {
    employee: 'Employee',
    ojt_internal_student: 'Internal OJT',
    ojt_external: 'External OJT',
  };

  return (
    <div className="mx-auto flex w-full max-w-[90rem] flex-col gap-6 p-6">
      <header className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-2xl border p-6 shadow-sm">
        <div>
          <h1 className="text-3xl font-semibold tracking-tight">People Management</h1>
          <p className="text-muted-foreground mt-1 text-sm">
            Manage employees, internal OJT trainees, and external work-immersion students.
          </p>
        </div>
        {permissions.can_create && (
          <button className="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow hover:bg-primary/90">
            Add Person
          </button>
        )}
      </header>

      <div className="rounded-xl border shadow-sm">
        <table className="w-full text-left text-sm">
          <thead className="border-b bg-muted/50 text-xs uppercase text-muted-foreground">
            <tr>
              <th className="px-4 py-3">Name</th>
              <th className="px-4 py-3">Type</th>
              <th className="px-4 py-3">Role / School</th>
              <th className="px-4 py-3">Supervisor</th>
              <th className="px-4 py-3">Status</th>
              <th className="px-4 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody className="divide-y">
            {people.data.length === 0 ? (
              <tr>
                <td colSpan={6} className="px-4 py-8 text-center text-muted-foreground">
                  No records found.
                </td>
              </tr>
            ) : (
              people.data.map((person) => (
                <tr key={person.id} className="hover:bg-muted/30">
                  <td className="px-4 py-3 font-medium">
                    {person.first_name} {person.last_name}
                    <div className="text-xs text-muted-foreground">{person.email}</div>
                  </td>
                  <td className="px-4 py-3">
                    <span className="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset">
                      {typeLabels[person.person_type] ?? person.person_type}
                    </span>
                  </td>
                  <td className="px-4 py-3 text-muted-foreground">
                    {person.person_type === 'employee' ? person.job_title ?? '-' : person.ojt_school_name ?? '-'}
                  </td>
                  <td className="px-4 py-3 text-muted-foreground">
                    {person.supervisor ? `${person.supervisor.first_name} ${person.supervisor.last_name}` : '-'}
                  </td>
                  <td className="px-4 py-3">
                    <span className="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium">
                      {person.status}
                    </span>
                  </td>
                  <td className="px-4 py-3 text-right">
                    {permissions.can_update && (
                      <a href={`/administrators/hr-management/people/${person.id}/edit`} className="text-primary hover:underline text-xs mr-3">
                        Edit
                      </a>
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
