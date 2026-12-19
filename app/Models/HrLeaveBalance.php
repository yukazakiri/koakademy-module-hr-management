<?php

declare(strict_types=1);

namespace Modules\HrManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\HrManagement\Database\Factories\HrLeaveBalanceFactory;

final class HrLeaveBalance extends Model
{
    use HasFactory;
    use HasUlids;

    protected $table = 'hr_leave_balances';

    protected $fillable = [
        'hr_person_id',
        'hr_leave_type_id',
        'period_year',
        'available_days',
        'used_days',
        'remaining_days',
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(HrPerson::class, 'hr_person_id');
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(HrLeaveType::class, 'hr_leave_type_id');
    }

    protected function casts(): array
    {
        return [
            'period_year' => 'integer',
            'available_days' => 'decimal:2',
            'used_days' => 'decimal:2',
            'remaining_days' => 'decimal:2',
        ];
    }

    protected static function newFactory(): HrLeaveBalanceFactory
    {
        return HrLeaveBalanceFactory::new();
    }
}
