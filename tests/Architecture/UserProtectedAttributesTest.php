<?php

/*
| S1-T01 protected identity attributes (FR-05, FR-06, AC-05): the privilege-bearing
| and lifecycle attributes are never mass assignable, and the super-admin flag is
| never serialized.
*/

use App\Enums\UserType;
use App\Models\Concerns\HasPublicUlid;
use App\Models\User;

test('the User model never lists protected attributes as fillable', function (): void {
    $user = new User;

    expect($user->getFillable())->toEqualCanonicalizing(['name', 'email', 'password', 'locale'])
        ->and($user->isFillable('type'))->toBeFalse()
        ->and($user->isFillable('is_super_admin'))->toBeFalse()
        ->and($user->isFillable('public_id'))->toBeFalse()
        ->and($user->getHidden())->toContain('password', 'remember_token', 'is_super_admin');
});

test('the User model uses the public ULID convention', function (): void {
    expect(class_uses_recursive(User::class))->toContain(HasPublicUlid::class)
        ->and((new User)->uniqueIds())->toBe(['public_id']);
});

test('the user type values are the canonical CHECK values', function (): void {
    expect(array_map(fn (UserType $type): string => $type->value, UserType::cases()))
        ->toBe(['admin', 'business', 'user']);
});
