<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/**
 * The public identifier convention for externally addressable records
 * (S1-T01 FR-04; D52 / OQ-55a; repository-conventions.md — Keys).
 *
 * - The internal `bigint` primary key stays the model key; `public_id` is a separate column.
 * - `public_id` receives a lowercase 26-character Crockford base32 ULID at insert when none is set.
 * - Route model binding uses `public_id`; a malformed value resolves to "not found".
 * - `public_id` is immutable: assigning a different value to a persisted model is rejected
 *   when it is assigned (this also covers saveQuietly() and forceFill()), and an update
 *   that would change it is rejected again by the `updating` guard. Query-builder writes
 *   bypass the model and are not application paths for this column.
 *
 * `public_id` must never be listed as fillable.
 *
 * @mixin Model
 */
trait HasPublicUlid
{
    use HasUlids;

    public static function bootHasPublicUlid(): void
    {
        static::updating(function (Model $model): void {
            if ($model->isDirty('public_id')) {
                throw new LogicException(sprintf('The public_id of [%s] is immutable.', $model::class));
            }
        });
    }

    /**
     * Rejects a change of `public_id` on a persisted model. Hydration from the database does
     * not call mutators, and insert-time generation happens before the model exists.
     */
    public function setPublicIdAttribute(?string $value): void
    {
        if ($this->exists && $value !== $this->getRawOriginal('public_id')) {
            throw new LogicException(sprintf('The public_id of [%s] is immutable.', static::class));
        }

        $this->attributes['public_id'] = $value;
    }

    /**
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['public_id'];
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }
}
