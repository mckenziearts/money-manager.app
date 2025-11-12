<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasPublicId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property-read int $id
 * @property string $public_id
 * @property-read int $user_id
 * @property-read string $name
 * @property-read User $user
 * @property-read \Illuminate\Support\Carbon $start_date
 * @property-read \Illuminate\Support\Carbon $end_date
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 * @property-read Tithe|null $tithe
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Revenue> $revenues
 * @property-read \Illuminate\Database\Eloquent\Collection<int, CategoryAllocation> $categoryAllocations
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Expense> $expenses
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Saving> $savings
 */
final class FinancialPeriod extends Model
{
    /** @use HasFactory<\Database\Factories\FinancialPeriodFactory> */
    use HasFactory;

    use HasPublicId;

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function revenues(): HasMany
    {
        return $this->hasMany(Revenue::class);
    }

    public function tithe(): HasOne
    {
        return $this->hasOne(Tithe::class);
    }

    public function categoryAllocations(): HasMany
    {
        return $this->hasMany(CategoryAllocation::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function savings(): HasMany
    {
        return $this->hasMany(Saving::class);
    }
}
