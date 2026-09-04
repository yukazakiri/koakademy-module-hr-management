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
import { Star } from "lucide-react";
import { useState } from "react";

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
  user?: User;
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

const statusClass: Record<string, string> = {
  draft: "bg-slate-500/10 text-slate-700 dark:text-slate-300",
  submitted: "bg-amber-500/10 text-amber-700 dark:text-amber-300",
  finalized: "bg-emerald-500/10 text-emerald-700 dark:text-emerald-300",
};

export default function EvaluationsIndex({
  user,
  evaluations,
  templates,
  permissions,
}: Props) {
  const [pendingId, setPendingId] = useState<string | null>(null);

  const postAction = (id: string, action: "submit" | "finalize") => {
    setPendingId(`${action}-${id}`);
    router.post(
      `/administrators/hr-management/evaluations/${id}/${action}`,
      {},
      { onFinish: () => setPendingId(null) },
    );
  };

  return (
    <AdminLayout user={user} title="Evaluations & Reviews">
      <Head title="Evaluations & Reviews" />

      <div className="mx-auto flex w-full max-w-[90rem] flex-col gap-6">
        <header className="border-border/70 bg-card/80 relative overflow-hidden rounded-2xl border px-6 py-7 shadow-sm backdrop-blur-xl sm:px-8 sm:py-9">
          <div className="from-primary/15 pointer-events-none absolute -top-28 -right-16 size-72 rounded-full bg-gradient-to-br to-emerald-500/10 blur-3xl" />
          <div className="relative max-w-3xl">
            <div className="bg-primary/10 text-primary flex size-11 items-center justify-center rounded-xl">
              <Star className="size-5" aria-hidden="true" />
            </div>
            <p className="text-muted-foreground mt-5 text-xs font-semibold tracking-[0.12em] uppercase">
              Performance
            </p>
            <h1 className="text-foreground mt-2 text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">
              Evaluations & Reviews
            </h1>
            <p className="text-muted-foreground mt-3 max-w-2xl text-sm leading-6 sm:text-base">
              Performance reviews, OJT supervisor evaluations, rubric
              templates, and approval cycle.
            </p>
          </div>
        </header>

        <Card className="border-border/70">
          <CardContent className="p-4 sm:p-5">
            <h2 className="text-sm font-semibold">
              Active templates ({templates.length})
            </h2>
            {templates.length === 0 ? (
              <p className="text-muted-foreground mt-2 text-sm">
                No active templates. HR managers can configure rubric
                templates.
              </p>
            ) : (
              <div className="mt-3 flex flex-wrap gap-2">
                {templates.slice(0, 8).map((template) => (
                  <Badge key={template.id} variant="outline">
                    {template.name}
                  </Badge>
                ))}
              </div>
            )}
          </CardContent>
        </Card>

        <Card className="border-border/70">
          <CardContent className="p-0">
            {evaluations.data.length === 0 ? (
              <div className="flex flex-col items-center gap-3 px-6 py-16 text-center">
                <Star
                  className="text-muted-foreground size-9"
                  aria-hidden="true"
                />
                <div>
                  <p className="font-medium">No evaluations found</p>
                  <p className="text-muted-foreground mt-1 text-sm">
                    Drafts, submitted reviews, and finalized evaluations will
                    appear here.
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
                        Template
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Date
                      </TableHead>
                      <TableHead className="border-r-border/50 border-r px-3 text-[11px] font-semibold tracking-wider uppercase">
                        Score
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
                    {evaluations.data.map((item, index) => (
                    <TableRow
                      key={item.id}
                      className={index % 2 === 1 ? "bg-muted/40" : undefined}
                    >
                      <TableCell className="border-r-border/40 border-r px-3 py-2 font-medium">
                        {item.person?.first_name} {item.person?.last_name}
                      </TableCell>
                      <TableCell
                        className="border-r-border/40 max-w-52 truncate border-r px-3 py-2"
                        title={item.template?.name ?? "-"}
                      >
                        {item.template?.name ?? "-"}
                      </TableCell>
                      <TableCell className="border-r-border/40 border-r px-3 py-2 tabular-nums">
                        {item.evaluation_date}
                      </TableCell>
                      <TableCell className="border-r-border/40 border-r px-3 py-2 tabular-nums">
                        {item.score ? `${item.score} / 5.0` : "-"}
                      </TableCell>
                      <TableCell className="border-r-border/40 border-r px-3 py-2">
                        <Badge
                          className={
                            statusClass[item.status] ?? statusClass.draft
                          }
                        >
                          {item.status}
                        </Badge>
                      </TableCell>
                      <TableCell className="px-3 py-2 text-right">
                        <div className="flex justify-end gap-2">
                          {item.status === "draft" && permissions.can_submit ? (
                            <Button
                              size="sm"
                              variant="outline"
                              disabled={pendingId === `submit-${item.id}`}
                              onClick={() => postAction(item.id, "submit")}
                            >
                              Submit
                            </Button>
                          ) : null}
                          {item.status === "submitted" &&
                          permissions.can_finalize ? (
                            <Button
                              size="sm"
                              disabled={pendingId === `finalize-${item.id}`}
                              onClick={() => postAction(item.id, "finalize")}
                            >
                              Finalize
                            </Button>
                          ) : null}
                          {item.status === "finalized" ? (
                            <span className="text-muted-foreground text-xs">
                              Done
                            </span>
                          ) : null}
                        </div>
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
                        {evaluations.data.length} evaluation
                        {evaluations.data.length === 1 ? "" : "s"} ·{" "}
                        {templates.length} active template
                        {templates.length === 1 ? "" : "s"}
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
