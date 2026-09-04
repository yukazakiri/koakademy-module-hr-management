import React from 'react';

interface Evaluation {
  id: string;
  evaluation_date: string;
  status: string;
  score?: number | null;
  summary?: string | null;
  person?: {
    first_name: string;
    last_name: string;
  };
  template?: {
    name: string;
  };
}

interface Template {
  id: string;
  name: string;
  code: string;
}

interface Props {
  evaluations: {
    data: Evaluation[];
  };
  templates: Template[];
  permissions: {
    can_manage_templates: boolean;
    can_submit: boolean;
    can_finalize: boolean;
  };
}

export default function EvaluationsIndex({ evaluations, templates, permissions }: Props) {
  return (
    <div className="mx-auto flex w-full max-w-[90rem] flex-col gap-6 p-6">
      <header className="rounded-2xl border p-6 shadow-sm">
        <h1 className="text-3xl font-semibold tracking-tight">Evaluations & Reviews</h1>
        <p className="text-muted-foreground mt-1 text-sm">
          Performance reviews, OJT supervisor evaluations, rubric templates, and approval cycle.
        </p>
      </header>

      <div className="rounded-xl border shadow-sm">
        <div className="border-b bg-muted/40 p-4 font-semibold text-sm">Evaluations</div>
        <table className="w-full text-left text-sm">
          <thead className="border-b bg-muted/20 text-xs uppercase text-muted-foreground">
            <tr>
              <th className="px-4 py-3">Person</th>
              <th className="px-4 py-3">Template</th>
              <th className="px-4 py-3">Date</th>
              <th className="px-4 py-3">Score</th>
              <th className="px-4 py-3">Status</th>
              <th className="px-4 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody className="divide-y">
            {evaluations.data.length === 0 ? (
              <tr>
                <td colSpan={6} className="px-4 py-8 text-center text-muted-foreground">
                  No evaluations found.
                </td>
              </tr>
            ) : (
              evaluations.data.map((item) => (
                <tr key={item.id} className="hover:bg-muted/30">
                  <td className="px-4 py-3 font-medium">
                    {item.person?.first_name} {item.person?.last_name}
                  </td>
                  <td className="px-4 py-3">{item.template?.name ?? '-'}</td>
                  <td className="px-4 py-3">{item.evaluation_date}</td>
                  <td className="px-4 py-3">{item.score ? `${item.score} / 5.0` : '-'}</td>
                  <td className="px-4 py-3">
                    <span className="rounded-full px-2 py-0.5 text-xs font-medium">
                      {item.status}
                    </span>
                  </td>
                  <td className="px-4 py-3 text-right">
                    <span className="text-xs text-primary font-medium cursor-pointer">View</span>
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
