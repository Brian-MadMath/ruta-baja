<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserType;
use App\Models\Concerns\HasPublicUlid;
use App\Support\Identity\EmailNormalizer;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * The single identity model for admins, business logins and travelers (S1-T01).
 *
 * `type` and `is_super_admin` are protected: they are never fillable, so mass
 * assignment and `fill()` cannot set them (strict mode rejects the attempt). They
 * change only through the authorized creating, admin or CLI flows that later issues
 * deliver. `public_id` is assigned at insert and immutable (HasPublicUlid).
 *
 * @property int $id
 * @property string $public_id
 * @property string $email
 * @property string|null $name
 * @property string|null $password
 * @property UserType $type
 * @property bool $is_super_admin
 * @property string $locale
 */
#[Fillable(['name', 'email', 'password', 'locale'])]
#[Hidden(['password', 'remember_token', 'is_super_admin'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasPublicUlid, Notifiable;

    /**
     * The model's default attribute values, matching the database defaults.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_super_admin' => false,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => UserType::class,
            'is_super_admin' => 'boolean',
            'email_verified_at' => 'datetime',
            'disabled_at' => 'datetime',
            'deletion_requested_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Normalizes the email before it is stored or compared (D54).
     *
     * @return Attribute<string, string|null>
     */
    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value === null ? null : EmailNormalizer::normalize($value),
        );
    }
}
