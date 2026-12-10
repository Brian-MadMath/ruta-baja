<?php

/*
| S1-T01 — canonical user identity on the S0-T06 harness (PHP 8.3, SQLite :memory:,
| in-process drivers). PostgreSQL CHECK, identity and timestamptz behaviour is not
| faked here; it lives in tests/PostgreSql/UserIdentityConstraintTest.php (manual
| PostgreSQL check for the operator).
*/

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\Concerns\InteractsWithSafeTestingConfiguration;

uses(InteractsWithSafeTestingConfiguration::class);

const S1T01_ULID_PATTERN = '/^[0-7][0-9a-hjkmnp-tv-z]{25}$/';

beforeEach(function (): void {
    $this->assertSafeTestingConfigurationBeforeDatabaseOperations();

    $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
});

/**
 * A minimal valid row for direct inserts that bypass the model.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function s1t01UserRow(array $overrides = []): array
{
    return array_merge([
        'public_id' => strtolower((string) Str::ulid()),
        'email' => 'row@example.test',
        'type' => 'user',
        'locale' => 'es',
    ], $overrides);
}

it('assigns a lowercase ULID public_id at insert and routes by it', function (): void {
    $user = User::factory()->create();

    expect($user->public_id)->toMatch(S1T01_ULID_PATTERN)
        ->and($user->getRouteKeyName())->toBe('public_id')
        ->and($user->getRouteKey())->toBe($user->public_id)
        ->and($user->getKey())->toBeInt()
        ->and($user->getKeyType())->toBe('int')
        ->and($user->getIncrementing())->toBeTrue();
});

it('gives every user a distinct public_id', function (): void {
    $publicIds = User::factory()->count(3)->create()->pluck('public_id');

    expect($publicIds->unique())->toHaveCount(3);
});

it('rejects a duplicate public_id', function (): void {
    $existing = User::factory()->create();

    DB::table('users')->insert(s1t01UserRow(['public_id' => $existing->public_id]));
})->throws(UniqueConstraintViolationException::class);

it('rejects a change to public_id after insert', function (Closure $change): void {
    $user = User::factory()->create();
    $original = $user->public_id;

    expect(fn () => $change($user, strtolower((string) Str::ulid())))->toThrow(LogicException::class, 'immutable');
    expect(DB::table('users')->where('id', $user->id)->value('public_id'))->toBe($original);
})->with([
    'assignment and save' => [function (User $user, string $publicId): void {
        $user->public_id = $publicId;
        $user->save();
    }],
    'forceFill and saveQuietly' => [function (User $user, string $publicId): void {
        $user->forceFill(['public_id' => $publicId])->saveQuietly();
    }],
    'model loaded without the column' => [function (User $user, string $publicId): void {
        $partial = User::query()->select(['id'])->findOrFail($user->id);
        $partial->public_id = $publicId;
        $partial->save();
    }],
]);

it('keeps public_id when the same value is reassigned', function (): void {
    $user = User::factory()->create();

    $user->public_id = $user->public_id;
    $user->save();

    expect($user->isDirty('public_id'))->toBeFalse();
});

it('resolves route bindings by public_id and treats a malformed value as not found', function (): void {
    $user = User::factory()->create();

    expect((new User)->resolveRouteBinding($user->public_id)?->is($user))->toBeTrue()
        ->and((new User)->resolveRouteBinding(strtolower((string) Str::ulid())))->toBeNull()
        ->and(fn () => (new User)->resolveRouteBinding((string) $user->id))->toThrow(ModelNotFoundException::class);
});

it('refuses protected attributes through mass-assigned creation', function (array $forged): void {
    $attributes = array_merge(['email' => 'forged@example.test', 'locale' => 'es'], $forged);

    expect(fn () => User::create($attributes))->toThrow(MassAssignmentException::class);
    expect(User::query()->count())->toBe(0);
})->with([
    'is_super_admin' => [['is_super_admin' => true]],
    'type' => [['type' => 'admin']],
    'public_id' => [['public_id' => '01jfz3k8m9q2r4s6t8v0w2x4y6']],
    'disabled_at' => [['disabled_at' => '2026-01-01 00:00:00']],
]);

it('refuses protected attributes through fill and update', function (array $forged): void {
    $user = User::factory()->create();

    expect(fn () => $user->update($forged))->toThrow(MassAssignmentException::class);

    $user->refresh();

    expect($user->is_super_admin)->toBeFalse()
        ->and($user->type)->toBe(UserType::User);
})->with([
    'is_super_admin' => [['is_super_admin' => true]],
    'type' => [['type' => 'admin']],
    'both with an allowed attribute' => [['name' => 'Renamed', 'is_super_admin' => true, 'type' => 'admin']],
]);

it('discards protected attributes even when strict mode is relaxed', function (): void {
    $user = User::factory()->create();

    Model::preventSilentlyDiscardingAttributes(false);

    try {
        $user->update(['name' => 'Renamed', 'is_super_admin' => true, 'type' => 'admin']);
    } finally {
        Model::preventSilentlyDiscardingAttributes(true);
    }

    $user->refresh();

    expect($user->name)->toBe('Renamed')
        ->and($user->is_super_admin)->toBeFalse()
        ->and($user->type)->toBe(UserType::User);
});

it('defaults is_super_admin to false on the model and in the database', function (): void {
    $user = new User;
    $user->forceFill(['email' => 'default@example.test', 'type' => UserType::User, 'locale' => 'en']);

    expect($user->is_super_admin)->toBeFalse();

    $user->save();
    DB::table('users')->insert(s1t01UserRow(['email' => 'direct@example.test']));

    expect($user->refresh()->is_super_admin)->toBeFalse()
        ->and((bool) DB::table('users')->where('email', 'direct@example.test')->value('is_super_admin'))->toBeFalse();
});

it('casts type to the UserType enum and refuses unknown values', function (): void {
    $user = User::factory()->business()->create();

    expect($user->refresh()->type)->toBe(UserType::Business)
        ->and(fn () => $user->forceFill(['type' => 'superuser']))->toThrow(ValueError::class);
});

it('requires type, locale and public_id at the database level', function (string $column): void {
    $row = s1t01UserRow();
    unset($row[$column]);

    DB::table('users')->insert($row);
})->with(['type', 'locale', 'public_id'])->throws(QueryException::class, 'NOT NULL');

it('stores only a hash of the password and allows a passwordless user', function (): void {
    $user = User::factory()->create(['password' => 'plain-secret-value']);
    $passwordless = User::factory()->withoutPassword()->create();

    $stored = DB::table('users')->where('id', $user->id)->value('password');

    expect($stored)->not->toBe('plain-secret-value')
        ->and(Hash::check('plain-secret-value', $stored))->toBeTrue()
        ->and(DB::table('users')->where('id', $passwordless->id)->value('password'))->toBeNull();
});

it('stores the normalized email', function (string $input, string $stored): void {
    $user = User::factory()->create(['email' => $input]);

    expect(DB::table('users')->where('id', $user->id)->value('email'))->toBe($stored);
})->with([
    'surrounding whitespace and mixed case' => ["  Ana.Ruiz@Example.COM \n", 'ana.ruiz@example.com'],
    'non-ASCII letters' => ['ÉMILE@Exemple.FR', 'émile@exemple.fr'],
    'plus tag and dots kept' => ['Ana.Ruiz+Trips@Example.com', 'ana.ruiz+trips@example.com'],
]);

it('rejects a second email that normalizes to a stored one', function (): void {
    User::factory()->create(['email' => 'ana.ruiz@example.com']);

    User::factory()->create(['email' => ' ANA.Ruiz@Example.com ']);
})->throws(UniqueConstraintViolationException::class);

it('normalizes the email on update', function (): void {
    $user = User::factory()->create();

    $user->update(['email' => ' New.Address@Example.COM ']);

    expect(DB::table('users')->where('id', $user->id)->value('email'))->toBe('new.address@example.com');
});

it('never serializes the password, remember token or super-admin flag', function (): void {
    $serialized = User::factory()->create()->toArray();

    expect($serialized)->not->toHaveKeys(['password', 'remember_token', 'is_super_admin'])
        ->and($serialized)->toHaveKey('public_id');
});

it('builds factory states with the least privileged defaults', function (string $state, array $expected): void {
    $factory = User::factory();
    $user = ($state === 'default' ? $factory : $factory->{$state}())->create()->refresh();

    expect($user->is_super_admin)->toBeFalse()
        ->and($user->locale)->toBeIn(['es', 'es_MX', 'es_419', 'en', 'en_US', 'fr', 'fr_FR'])
        ->and($user->public_id)->toMatch(S1T01_ULID_PATTERN);

    foreach ($expected as $attribute => $value) {
        expect($user->{$attribute})->toEqual($value);
    }
})->with([
    'default traveler' => ['default', ['type' => UserType::User, 'disabled_at' => null]],
    'admin' => ['admin', ['type' => UserType::Admin]],
    'business' => ['business', ['type' => UserType::Business]],
    'unverified' => ['unverified', ['email_verified_at' => null]],
    'without password' => ['withoutPassword', ['password' => null]],
]);

it('marks a disabled user with disabled_at', function (): void {
    expect(User::factory()->disabled()->create()->refresh()->disabled_at)->not->toBeNull();
});
