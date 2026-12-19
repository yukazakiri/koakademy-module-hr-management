<?php

declare(strict_types=1);

namespace Modules\HrManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\HrManagement\Database\Factories\HrEvaluationFactory;
use Modules\HrManagement\Enums\HrEvaluationStatus;

final class HrEvaluation extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected $table = 'hr_evaluations';

    protected $fillable = [
        'hr_person_id',
        'hr_evaluation_template_id',
        'evaluator_id',
        'evaluation_date',
        'status',
        'score',
        'responses',
        'summary',
        'submitted_at',
        'reviewed_at',
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(HrPerson::class, 'hr_person_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(HrEvaluationTemplate::class, 'hr_evaluation_template_id');
    }

    protected function casts(): array
    {
        return [
            'evaluation_date' => 'date',
            'status' => HrEvaluationStatus::class,
            'score' => 'decimal:2',
            'responses' => 'array',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function newFactory(): HrEvaluationFactory
    {
        return HrEvaluationFactory::new();
    }
}
