<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\HrManagement\Enums\HrEvaluationStatus;
use Modules\HrManagement\Http\Requests\StoreHrEvaluationRequest;
use Modules\HrManagement\Http\Requests\StoreHrEvaluationTemplateRequest;
use Modules\HrManagement\Http\Requests\UpdateHrEvaluationRequest;
use Modules\HrManagement\Models\HrEvaluation;
use Modules\HrManagement\Models\HrEvaluationTemplate;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class HrEvaluationController
{
    public function __construct(
        private readonly HrManagementAuthorization $authorization,
    ) {}

    public function index(Request $request): Response
    {
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::EVALUATIONS_VIEW), 403);

        $query = HrEvaluation::query()->with(['person', 'template']);

        $userSupervisorId = data_get($request->user(), 'supervisor_hr_person_id');
        if (! $this->authorization->isSystemUser($request->user()) && data_get($request->user(), 'role') !== 'hr_manager' && $userSupervisorId !== null) {
            $query->whereHas('person', fn ($q) => $q->where('supervisor_hr_person_id', $userSupervisorId));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $evaluations = $query->latest()->paginate(25)->withQueryString();
        $templates = HrEvaluationTemplate::where('is_active', true)->get();

        return Inertia::render('HrManagement/Evaluations', [
            'evaluations' => $evaluations,
            'templates' => $templates,
            'permissions' => [
                'can_manage_templates' => $this->authorization->allows($request->user(), HrManagementAuthorization::EVALUATIONS_TEMPLATES_MANAGE),
                'can_submit' => $this->authorization->allows($request->user(), HrManagementAuthorization::EVALUATIONS_SUBMIT),
                'can_finalize' => $this->authorization->allows($request->user(), HrManagementAuthorization::EVALUATIONS_FINALIZE),
            ],
        ]);
    }

    public function storeTemplate(StoreHrEvaluationTemplateRequest $request): RedirectResponse
    {
        HrEvaluationTemplate::create($request->validated());

        return redirect()
            ->route('administrators.hr-management.evaluations.index')
            ->with('success', 'Evaluation template created successfully.');
    }

    public function store(StoreHrEvaluationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $template = HrEvaluationTemplate::findOrFail($validated['hr_evaluation_template_id']);

        $validated['status'] = HrEvaluationStatus::Draft;
        $validated['evaluator_id'] = data_get($request->user(), 'id');
        // Snapshot the template definition into responses or metadata if needed
        $validated['responses'] = $validated['responses'] ?? ['criteria_snapshot' => $template->criteria];

        HrEvaluation::create($validated);

        return redirect()
            ->route('administrators.hr-management.evaluations.index')
            ->with('success', 'Evaluation draft created.');
    }

    public function update(UpdateHrEvaluationRequest $request, HrEvaluation $evaluation): RedirectResponse
    {
        abort_unless($evaluation->status === HrEvaluationStatus::Draft, 400);

        $evaluation->update($request->validated());

        return redirect()
            ->route('administrators.hr-management.evaluations.index')
            ->with('success', 'Evaluation updated.');
    }

    public function submit(Request $request, HrEvaluation $evaluation): RedirectResponse
    {
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::EVALUATIONS_SUBMIT, $evaluation->person), 403);
        abort_unless($evaluation->status === HrEvaluationStatus::Draft, 400);

        $evaluation->update([
            'status' => HrEvaluationStatus::Submitted,
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('administrators.hr-management.evaluations.index')
            ->with('success', 'Evaluation submitted for HR review.');
    }

    public function finalize(Request $request, HrEvaluation $evaluation): RedirectResponse
    {
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::EVALUATIONS_FINALIZE), 403);
        abort_unless($evaluation->status === HrEvaluationStatus::Submitted, 400);

        $evaluation->update([
            'status' => HrEvaluationStatus::Finalized,
        ]);

        return redirect()
            ->route('administrators.hr-management.evaluations.index')
            ->with('success', 'Evaluation finalized.');
    }
}
