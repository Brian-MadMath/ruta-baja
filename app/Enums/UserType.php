<?php

namespace App\Enums;

/**
 * The canonical user type (S1-T01 FR-01; data-model.md — users).
 *
 * The backing values are the only values the PostgreSQL CHECK constraint
 * `users_type_check` accepts. `type` decides panel admission (S1-T04) and is never
 * mass assignable (FR-06).
 */
enum UserType: string
{
    case Admin = 'admin';
    case Business = 'business';
    case User = 'user';
}
