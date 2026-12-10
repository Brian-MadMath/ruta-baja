<?php

namespace Tests\Support\StrictMode;

use Illuminate\Database\Eloquent\Model;

/**
 * Test-only model for the strict Eloquent mode check (S0-T06 FR-10). Never shipped as application code.
 */
class StrictModeChild extends Model
{
    protected $table = 's0t06_strict_children';

    protected $fillable = ['parent_id', 'name'];

    public $timestamps = false;
}
