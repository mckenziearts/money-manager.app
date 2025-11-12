<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasPublicId
{
    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    #[Scope]
    protected function wherePublicId(Builder $query, string $publicId): Builder
    {
        return $query->where('public_id', $publicId);
    }

    public static function bootHasPublicId(): void
    {
        static::creating(function (Model $model): void {
            $model->public_id = $model->generatePublicId(); // @phpstan-ignore-line
        });
    }

    /**
     * @param  array<array-key, string>  $columns
     */
    public static function findByPublicId(string $publicId, array $columns = ['*']): ?static // @phpstan-ignore-line
    {
        return static::query()->select($columns) // @phpstan-ignore-line
            ->where((new static)->public_id, $publicId) // @phpstan-ignore-line
            ->first();
    }

    public function generatePublicId(): string
    {
        return (string) Str::orderedUuid();
    }
}
