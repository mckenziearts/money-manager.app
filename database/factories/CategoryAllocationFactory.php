<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CategoryAllocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CategoryAllocation>
 */
final class CategoryAllocationFactory extends Factory
{
    protected $model = CategoryAllocation::class;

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
