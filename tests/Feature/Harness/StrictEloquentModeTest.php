<?php

/*
| Strict Eloquent mode, enabled by S0-T02 (Model::shouldBeStrict()), is active under test (S0-T06 FR-10, AC-09).
| Uses test-only models and test-local tables in the SQLite in-memory database.
*/

use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Database\Eloquent\MissingAttributeException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\LazyLoadingViolationException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\Concerns\InteractsWithSafeTestingConfiguration;
use Tests\Support\StrictMode\StrictModeChild;
use Tests\Support\StrictMode\StrictModeParent;

uses(InteractsWithSafeTestingConfiguration::class);

beforeEach(function (): void {
    $this->assertSafeTestingConfigurationBeforeDatabaseOperations();

    Schema::create('s0t06_strict_parents', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
    });

    Schema::create('s0t06_strict_children', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('parent_id');
        $table->string('name');
    });

    foreach (['first', 'second'] as $name) {
        $parent = StrictModeParent::create(['name' => $name]);
        StrictModeChild::create(['parent_id' => $parent->id, 'name' => "{$name}-child"]);
    }
});

it('enables every strict-mode protection in the test environment', function (): void {
    expect(Model::preventsLazyLoading())->toBeTrue()
        ->and(Model::preventsSilentlyDiscardingAttributes())->toBeTrue()
        ->and(Model::preventsAccessingMissingAttributes())->toBeTrue();
});

it('reports lazy loading of an unloaded relation', function (): void {
    $parent = StrictModeParent::query()->orderBy('id')->get()->first();

    expect(fn () => $parent->children)->toThrow(LazyLoadingViolationException::class);
});

it('allows the same relation when it is eager loaded', function (): void {
    $parents = StrictModeParent::query()->with('children')->orderBy('id')->get();

    expect($parents->first()->children)->toHaveCount(1);
});

it('refuses to silently discard non-fillable attributes', function (): void {
    expect(fn () => StrictModeParent::make(['name' => 'x', 'not_fillable' => 'y']))
        ->toThrow(MassAssignmentException::class);
});

it('refuses access to attributes that were not retrieved', function (): void {
    $parent = StrictModeParent::query()->select('id')->orderBy('id')->firstOrFail();

    expect(fn () => $parent->name)->toThrow(MissingAttributeException::class);
});
