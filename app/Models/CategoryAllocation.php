<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasPublicId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property string $public_id
 * @property-read int $financial_period_id
 * @property-read int $category_id
 * @property-read int $user_id
 * @property-read string $percentage
 * @property-read string $calculated_amount
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 * @property-read FinancialPeriod $financialPeriod
 * @property-read Category $category
 * @property-read User $user
 */
final class CategoryAllocation extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryAllocationFactory> */
    use HasFactory;

    use HasPublicId;

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
            'calculated_amount' => 'decimal:2',
        ];
    }

    public function financialPeriod(): BelongsTo
    {
        return $this->belongsTo(FinancialPeriod::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
