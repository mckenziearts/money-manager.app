<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Tithe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tithe>
 */
final class TitheFactory extends Factory
{
    protected $model = Tithe::class;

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
