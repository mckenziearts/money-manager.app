<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\FinancialPeriod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FinancialPeriod>
 */
final class FinancialPeriodFactory extends Factory
{
    protected $model = FinancialPeriod::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
        ];
    }
}
