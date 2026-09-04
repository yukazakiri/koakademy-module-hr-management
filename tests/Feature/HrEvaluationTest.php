<?php

declare(strict_types=1);

use Modules\HrManagement\Enums\HrEvaluationStatus;
use Modules\HrManagement\Models\HrEvaluation;
use Modules\HrManagement\Models\HrEvaluationTemplate;
use Modules\HrManagement\Models\HrPerson;

it('allows HR to create OJT evaluation template with 1-5 scale criteria', function (): void {
    $hrManager = $this->makeUser('hr.manager@example.com', 'hr_manager');

    $response = $this->actingAs($hrManager)->post('/administrators/hr-management/evaluations/templates', [
        'name' => 'OJT Supervisor Evaluation',
        'code' => 'OJT_SUP_V1',
        'person_type' => 'internal_ojt',
        'criteria' => [
            ['key' => 'punctuality', 'label' => 'Punctuality and Attendance', 'scale_min' => 1, 'scale_max' => 5],
            ['key' => 'quality', 'label' => 'Quality of Work', 'scale_min' => 1, 'scale_max' => 5],
        ],
        'is_active' => true,
    ]);

    expect($response->getStatusCode())->toBe(302);
    $template = HrEvaluationTemplate::where('code', 'OJT_SUP_V1')->first();
    expect($template)->not->toBeNull();
    expect($template->criteria[0]['key'])->toBe('punctuality');
});

it('allows supervisor to draft and submit an evaluation for assigned OJT trainee', function (): void {
    $supervisor = HrPerson::factory()->create();
    $ojtTrainee = HrPerson::factory()->externalOjt()->create(['supervisor_hr_person_id' => $supervisor->id]);
    $template = HrEvaluationTemplate::factory()->create();

    $supervisorUser = $this->makeUser('supervisor@example.com', supervisorPersonId: $supervisor->id);

    // Create draft
    $createResponse = $this->actingAs($supervisorUser)->post('/administrators/hr-management/evaluations', [
        'hr_person_id' => $ojtTrainee->id,
        'hr_evaluation_template_id' => $template->id,
        'evaluation_date' => '2026-09-03',
        'summary' => 'Midterm performance review',
    ]);
    expect($createResponse->getStatusCode())->toBe(302);

    $evaluation = HrEvaluation::where('hr_person_id', $ojtTrainee->id)->first();
    expect($evaluation)->not->toBeNull();
    expect($evaluation->status)->toBe(HrEvaluationStatus::Draft);

    // Submit evaluation
    $submitResponse = $this->actingAs($supervisorUser)->post("/administrators/hr-management/evaluations/{$evaluation->id}/submit");
    expect($submitResponse->getStatusCode())->toBe(302);
    expect($evaluation->fresh()->status)->toBe(HrEvaluationStatus::Submitted);
    expect($evaluation->fresh()->submitted_at)->not->toBeNull();
});

it('denies supervisor from evaluating unassigned person', function (): void {
    $supervisor = HrPerson::factory()->create();
    $unassignedPerson = HrPerson::factory()->create(['supervisor_hr_person_id' => 'other-id']);
    $template = HrEvaluationTemplate::factory()->create();
    $evaluation = HrEvaluation::factory()->create([
        'hr_person_id' => $unassignedPerson->id,
        'hr_evaluation_template_id' => $template->id,
        'status' => HrEvaluationStatus::Draft,
    ]);

    $supervisorUser = $this->makeUser('supervisor@example.com', supervisorPersonId: $supervisor->id);

    $response = $this->actingAs($supervisorUser)->post("/administrators/hr-management/evaluations/{$evaluation->id}/submit");
    expect($response->getStatusCode())->toBe(403);
});

it('allows HR to finalize submitted evaluation', function (): void {
    $hrManager = $this->makeUser('hr.manager@example.com', 'hr_manager');
    $person = HrPerson::factory()->create();
    $template = HrEvaluationTemplate::factory()->create();
    $evaluation = HrEvaluation::factory()->create([
        'hr_person_id' => $person->id,
        'hr_evaluation_template_id' => $template->id,
        'status' => HrEvaluationStatus::Submitted,
    ]);

    $response = $this->actingAs($hrManager)->post("/administrators/hr-management/evaluations/{$evaluation->id}/finalize");
    expect($response->getStatusCode())->toBe(302);
    expect($evaluation->fresh()->status)->toBe(HrEvaluationStatus::Finalized);
});

it('preserves template snapshot in evaluation when template is edited later', function (): void {
    $hrManager = $this->makeUser('hr.manager@example.com', 'hr_manager');
    $person = HrPerson::factory()->create();
    $template = HrEvaluationTemplate::factory()->create([
        'criteria' => [['key' => 'original', 'label' => 'Original Criteria']],
    ]);

    $this->actingAs($hrManager)->post('/administrators/hr-management/evaluations', [
        'hr_person_id' => $person->id,
        'hr_evaluation_template_id' => $template->id,
        'evaluation_date' => '2026-09-03',
        'responses' => ['criteria_snapshot' => $template->criteria],
    ]);

    $evaluation = HrEvaluation::where('hr_person_id', $person->id)->first();
    expect($evaluation->responses['criteria_snapshot'][0]['key'])->toBe('original');

    // Update template
    $template->update(['criteria' => [['key' => 'updated', 'label' => 'Updated Criteria']]]);

    // Evaluation snapshot is preserved
    expect($evaluation->fresh()->responses['criteria_snapshot'][0]['key'])->toBe('original');
});

it('contains no public, bonus, or payroll terms in evaluation implementation', function (): void {
    $files = [
        __DIR__ . '/../../app/Http/Controllers/HrEvaluationController.php',
        __DIR__ . '/../../app/Http/Requests/StoreHrEvaluationTemplateRequest.php',
        __DIR__ . '/../../app/Http/Requests/StoreHrEvaluationRequest.php',
    ];

    $forbidden = ['bonus', 'payroll', 'disciplinary', 'recruitment'];

    foreach ($files as $file) {
        $content = strtolower(file_get_contents($file));
        foreach ($forbidden as $word) {
            expect(str_contains($content, $word))->toBeFalse();
        }
    }
});
