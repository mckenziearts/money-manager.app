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
 * @property-read int $user_id
 * @property-read string $label
 * @property-read string $amount
 * @property-read string|null $source_type
 * @property-read \Illuminate\Support\Carbon $date
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 * @property-read FinancialPeriod $financialPeriod
 * @property-read User $user
 */
final class Revenue extends Model
{
    /** @use HasFactory<\Database\Factories\RevenueFactory> */
    use HasFactory;

    use HasPublicId;

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date' => 'date',
        ];
    }

    public function financialPeriod(): BelongsTo
    {
        return $this->belongsTo(FinancialPeriod::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
