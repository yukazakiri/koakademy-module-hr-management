<?php

declare(strict_types=1);

namespace Modules\HrManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\HrManagement\Database\Factories\HrLeaveTypeFactory;

final class HrLeaveType extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected $table = 'hr_leave_types';

    protected $fillable = [
        'name',
        'code',
        'is_active',
        'description',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    public function balances(): HasMany
    {
        return $this->hasMany(HrLeaveBalance::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(HrLeaveRequest::class);
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function newFactory(): HrLeaveTypeFactory
    {
        return HrLeaveTypeFactory::new();
    }
}
