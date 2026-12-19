<?php

declare(strict_types=1);

namespace Modules\HrManagement\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\HrManagement\Http\Requests\StoreHrPersonRequest;
use Modules\HrManagement\Http\Requests\UpdateHrPersonRequest;
use Modules\HrManagement\Models\HrPerson;
use Modules\HrManagement\Services\HrManagementAuthorization;

final class HrPeopleController
{
    public function __construct(
        private readonly HrManagementAuthorization $authorization,
    ) {}

    public function index(Request $request): Response
    {
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::PEOPLE_VIEW), 403);

        $query = HrPerson::query()->with('supervisor');

        // Scope for assigned supervisors
        $userSupervisorId = data_get($request->user(), 'supervisor_hr_person_id');
        if (! $this->authorization->isSystemUser($request->user()) && data_get($request->user(), 'role') !== 'hr_manager' && $userSupervisorId !== null) {
            $query->where('supervisor_hr_person_id', $userSupervisorId);
        }

        if ($request->filled('type')) {
            $query->where('person_type', $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = (string) $request->input('search');
            $query->where(function ($q) use ($search): void {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $people = $query->latest()->paginate(25)->withQueryString();

        return Inertia::render('HrManagement/People', [
            'people' => $people,
            'filters' => $request->only(['type', 'status', 'search']),
            'permissions' => [
                'can_create' => $this->authorization->allows($request->user(), HrManagementAuthorization::PEOPLE_CREATE),
                'can_update' => $this->authorization->allows($request->user(), HrManagementAuthorization::PEOPLE_UPDATE),
                'can_delete' => $this->authorization->allows($request->user(), HrManagementAuthorization::PEOPLE_DELETE),
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::PEOPLE_CREATE), 403);

        return Inertia::render('HrManagement/PeopleCreate', [
            'supervisors' => HrPerson::where('person_type', 'employee')->latest()->get(['id', 'first_name', 'last_name', 'job_title']),
        ]);
    }

    public function store(StoreHrPersonRequest $request): RedirectResponse
    {
        $person = HrPerson::create($request->validated());

        return redirect()
            ->route('administrators.hr-management.people.index')
            ->with('success', "HR record for {$person->first_name} {$person->last_name} created successfully.");
    }

    public function edit(Request $request, HrPerson $person): Response
    {
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::PEOPLE_UPDATE, $person), 403);

        return Inertia::render('HrManagement/PeopleEdit', [
            'person' => $person->load('supervisor'),
            'supervisors' => HrPerson::where('person_type', 'employee')->where('id', '!=', $person->id)->get(['id', 'first_name', 'last_name', 'job_title']),
        ]);
    }

    public function update(UpdateHrPersonRequest $request, HrPerson $person): RedirectResponse
    {
        $person->update($request->validated());

        return redirect()
            ->route('administrators.hr-management.people.index')
            ->with('success', "HR record for {$person->first_name} {$person->last_name} updated successfully.");
    }

    public function destroy(Request $request, HrPerson $person): RedirectResponse
    {
        abort_unless($this->authorization->allows($request->user(), HrManagementAuthorization::PEOPLE_DELETE, $person), 403);

        $person->delete();

        return redirect()
            ->route('administrators.hr-management.people.index')
            ->with('success', 'HR record deleted successfully.');
    }
}
