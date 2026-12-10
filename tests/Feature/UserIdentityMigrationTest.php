<?php

/*
| S1-T01 — identity migration shape, OQ-53 disposition and rollback (SQLite :memory:).
| Column types, CHECK constraints and identity generation on PostgreSQL are manual
| (PostgreSQL) checks: tests/PostgreSql/UserIdentityConstraintTest.php.
*/

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Tests\Concerns\InteractsWithSafeTestingConfiguration;

uses(InteractsWithSafeTestingConfiguration::class);

const S1T01_IDENTITY_MIGRATION = '2026_12_10_000000_add_identity_columns_to_users_table.php';

beforeEach(function (): void {
    $this->assertSafeTestingConfigurationBeforeDatabaseOperations();

    $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
});

/**
 * @return array<string, array{nullable: bool, default: mixed}>
 */
function s1t01UserColumns(): array
{
    return collect(Schema::getColumns('users'))
        ->mapWithKeys(fn (array $column): array => [$column['name'] => ['nullable' => $column['nullable'], 'default' => $column['default']]])
        ->all();
}

it('creates the canonical users columns with their nullability', function (): void {
    $columns = s1t01UserColumns();

    expect(array_keys($columns))->toEqualCanonicalizing([
        'id', 'public_id', 'email', 'name', 'password', 'email_verified_at', 'type', 'is_super_admin',
        'locale', 'disabled_at', 'deletion_requested_at', 'remember_token', 'created_at', 'updated_at',
    ]);

    foreach (['public_id', 'email', 'type', 'is_super_admin', 'locale'] as $required) {
        expect($columns[$required]['nullable'])->toBeFalse("{$required} must be NOT NULL");
    }

    foreach (['name', 'password', 'email_verified_at', 'disabled_at', 'deletion_requested_at', 'remember_token'] as $optional) {
        expect($columns[$optional]['nullable'])->toBeTrue("{$optional} must be nullable");
    }

    expect($columns['locale']['default'])->toBeNull()
        ->and($columns['type']['default'])->toBeNull();
});

it('creates the unique and composite indexes', function (): void {
    $indexes = collect(Schema::getIndexes('users'))->keyBy('name');

    expect($indexes->get('users_email_unique'))->toMatchArray(['columns' => ['email'], 'unique' => true])
        ->and($indexes->get('users_public_id_unique'))->toMatchArray(['columns' => ['public_id'], 'unique' => true])
        ->and($indexes->get('users_type_disabled_at_index'))->toMatchArray(['columns' => ['type', 'disabled_at'], 'unique' => false]);
});

it('keeps exactly one migration that creates users and adds no skeleton or authentication table', function (): void {
    $migrations = collect(glob(database_path('migrations/*.php')))
        ->mapWithKeys(fn (string $path): array => [basename($path) => (string) file_get_contents($path)]);

    $creatingUsers = $migrations->filter(fn (string $source): bool => str_contains($source, "Schema::create('users'"));
    $identity = $migrations->get(S1T01_IDENTITY_MIGRATION);

    expect($creatingUsers->keys()->all())->toBe(['0001_01_01_000000_create_users_table.php'])
        ->and($identity)->not->toContain('Schema::create(')
        ->and($identity)->not->toContain('Schema::drop');
});

it('rolls back to the skeleton users shape on an empty table and migrates again', function (): void {
    $this->artisan('migrate:rollback', ['--step' => 1, '--force' => true])->assertExitCode(0);

    expect(array_keys(s1t01UserColumns()))->toEqualCanonicalizing([
        'id', 'name', 'email', 'email_verified_at', 'password', 'remember_token', 'created_at', 'updated_at',
    ])
        ->and(s1t01UserColumns()['name']['nullable'])->toBeFalse()
        ->and(s1t01UserColumns()['password']['nullable'])->toBeFalse()
        ->and(collect(Schema::getIndexes('users'))->pluck('name'))->toContain('users_email_unique')
        ->and(Schema::hasTable('password_reset_tokens'))->toBeTrue();

    $this->artisan('migrate', ['--force' => true])->assertExitCode(0);

    expect(Schema::hasColumns('users', ['public_id', 'type', 'is_super_admin', 'locale']))->toBeTrue();
});

it('refuses to roll back while users contains rows', function (): void {
    User::factory()->create();

    $migration = require database_path('migrations/'.S1T01_IDENTITY_MIGRATION);

    expect(fn () => $migration->down())->toThrow(RuntimeException::class, 'Refusing to roll back');
    expect(Schema::hasColumns('users', ['public_id', 'type', 'is_super_admin', 'locale']))->toBeTrue()
        ->and(User::query()->count())->toBe(1);
});
