<?php

namespace Tests\Support\StrictMode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Test-only model for the strict Eloquent mode check (S0-T06 FR-10). Never shipped as application code.
 */
class StrictModeParent extends Model
{
    protected $table = 's0t06_strict_parents';

    protected $fillable = ['name'];

    public $timestamps = false;

    /**
     * @return HasMany<StrictModeChild, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(StrictModeChild::class, 'parent_id');
    }
}
