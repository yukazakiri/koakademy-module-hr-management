<?php

declare(strict_types=1);

namespace Modules\HrManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\HrManagement\Database\Factories\HrEvaluationTemplateFactory;
use Modules\HrManagement\Enums\HrPersonType;

final class HrEvaluationTemplate extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected $table = 'hr_evaluation_templates';

    protected $fillable = [
        'name',
        'code',
        'person_type',
        'criteria',
        'is_active',
    ];

    protected $attributes = [
        'criteria' => '[]',
        'is_active' => true,
    ];

    public function evaluations(): HasMany
    {
        return $this->hasMany(HrEvaluation::class);
    }

    protected function casts(): array
    {
        return [
            'person_type' => HrPersonType::class,
            'criteria' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected static function newFactory(): HrEvaluationTemplateFactory
    {
        return HrEvaluationTemplateFactory::new();
    }
}
