# PostgreSQL operator verification (S0-T03)

> **Status:** manual (PostgreSQL) procedure after cherry-picking S0-T03. **Agents never execute these steps** (P-D49). Redact hostnames, usernames, passwords and connection strings in all retained evidence.

## Purpose

Verify the approved PostgreSQL **18.x** baseline (OQ-01 / D23), required extensions (**postgis**, **pgvector** / `vector`, **unaccent**), **live extension idempotence** via `PostgresExtensionEnabler`, negative failure behaviour, **`NULLS NOT DISTINCT`** (VER-13), and the consolidated **S0-T02** application table baseline — before dependent migrations run on a target environment.

## Prerequisites

| Requirement | Notes |
| --- | --- |
| Disposable PostgreSQL **18.x** verification database | Operator-approved; not production, staging, shared development, or another task owner's database |
| Connection settings | Production-style env vars only (never committed); redact in evidence |
| Extension provisioning | Either extensions **pre-provisioned** on the database, or a verification role explicitly authorized to `CREATE EXTENSION` for **postgis**, **vector**, and **unaccent** — document which model applies |
| Operator PHP | PHP with **`pdo_pgsql`** loaded for optional CLI checks (`php -m \| grep pdo_pgsql`) |
| Application code | Cherry-picked S0-T03 commit; `config/postgresql.php` lists the required extensions |

**Invariant:** The application role is **not** granted superuser merely to create extensions. A `CREATEDB` or schema `CREATE` privilege alone does **not** prove every extension can be installed. Superuser or extension-specific provisioning remains a separate DBA/deployment step ([deployment-and-configuration.md §7](../operations/deployment-and-configuration.md#7-database-and-redis-prerequisites)).

---

## 1. Preflight (non-destructive; record before application migrations)

Run on the target verification database with production connection settings. **Record redacted output** for each subsection.

### 1.1 Server version (AC-01)

```sql
SELECT version();
SHOW server_version_num;
```

**Expected:** Human-readable version shows **PostgreSQL 18.x**; `server_version_num` major component is **18** (for example `180006` → major 18).

### 1.2 Database identity

```sql
SELECT current_database() AS database_name, current_user AS connected_role, session_user;
```

### 1.3 Installed extensions (current database)

```sql
SELECT extname, extversion
FROM pg_extension
ORDER BY extname;
```

Note any **pre-existing** extensions (including shared infrastructure). Do not treat presence in this list as proof of server-wide availability.

### 1.4 Extension **availability** vs **installation** (AC-02 prelude)

**Availability** (extension can be installed on this server — files present):

```sql
SELECT name, default_version, installed_version, comment
FROM pg_available_extensions
WHERE name IN ('postgis', 'vector', 'unaccent')
ORDER BY name;
```

- **`installed_version` NULL** — available on server but **not yet installed** in the current database (normal before first migration/enabler run).
- **Row missing** — extension **unavailable** on the server (negative-fixture class: unavailable on host).

**Installation** (extension present in **this** database) — use §1.3 / `pg_extension` after the enabler runs.

### 1.5 Role privileges and provisioning model (FR-03, AC-04)

Record whether extensions are **pre-provisioned** or the verification role may install them:

```sql
SELECT rolname, rolsuper, rolcreatedb, rolcreaterole
FROM pg_roles
WHERE rolname = current_user;

SELECT has_database_privilege(current_user, current_database(), 'CREATE') AS has_db_create;
```

For each required extension name, when not yet installed and not pre-provisioned, the operator may probe whether `CREATE EXTENSION` is permitted using a **separate disposable database** and the negative-fixture role described in §4 — never by revoking privileges or dropping extensions on an in-use application database.

**Document:** `pre_provisioned | role_may_create_extension | dba_provisioning_required`.

### 1.6 Operator PHP `pdo_pgsql`

```bash
php -m | grep -i pdo_pgsql
php -v
```

**Expected:** `pdo_pgsql` listed; PHP version recorded (project agents use **8.3** for automated tests only).

---

## 2. Application migrations on empty database (AC-02, AC-08; consolidates S0-T02)

On an **empty** disposable database with production connection settings:

```bash
php artisan migrate --force
```

### 2.1 Extension installation outcome

```sql
SELECT extname, extversion
FROM pg_extension
WHERE extname IN ('postgis', 'vector', 'unaccent')
ORDER BY extname;
```

**Expected:** All three extensions present with versions recorded, **or** migration/enabler failed with a **visible error naming the extension** (FR-03).

### 2.2 Application-owned table baseline (S0-T02 + S0-T03)

List **application-owned** tables (public schema; exclude extension-managed catalogs):

```sql
SELECT tablename
FROM pg_tables
WHERE schemaname = 'public'
  AND tablename NOT LIKE 'pg_%'
ORDER BY tablename;
```

**Expected application-owned tables after S0-T04:**

| Table |
| --- |
| `migrations` |
| `failed_jobs` |
| `password_reset_tokens` |
| `users` |

**Must not exist:** `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches` (Redis-backed cache, queue and sessions per OQ-53 / D16).

**Extension-owned or PostGIS catalog objects** (for example **`spatial_ref_sys`**, topology tables, or other extension-created relations) may appear and are **not** application domain tables — list them separately in evidence and do not fail the check solely because they exist.

---

## 3. Live extension idempotence (AC-03 manual part)

`php artisan migrate` **does not** re-execute migrations already recorded in `migrations`. To verify **actual** `PostgresExtensionEnabler` idempotence on PostgreSQL:

1. **Snapshot** extensions (same query as §2.1).
2. **Invoke the enabler again** on the **same** database (does not delete migration rows, roll back schema, drop extensions, or reset the database):

```bash
php artisan tinker --execute="
\$connection = Illuminate\Support\Facades\DB::connection();
\$enabler = new App\Database\PostgresExtensionEnabler();
\$enabler->enableRequiredExtensions(
    \$connection,
    config('postgresql.extensions'),
    (int) config('postgresql.target_major_version')
);
echo 'enabler_complete';
"
```

3. **Snapshot** extensions again.

**Expected:** Second invocation completes **without error**; every `extversion` for **postgis**, **vector**, and **unaccent** is **unchanged**. `CREATE EXTENSION IF NOT EXISTS` semantics provide idempotence.

Do **not** claim idempotence from `php artisan migrate` alone on an already-migrated database.

---

## 4. Negative extension check (AC-04 manual part)

Use a **separate authorized disposable** verification environment. Do **not** uninstall server extensions, drop shared extensions, or weaken privileges on an existing application database to manufacture failure.

| Fixture class | Setup (operator-controlled) | Expected failure |
| --- | --- | --- |
| **A — Extension unavailable on server** | Connect to a PostgreSQL instance (or image) **without** one required extension package (row missing from `pg_available_extensions`) | Enabler/migration error **names the extension** |
| **B — Installation forbidden for role** | Disposable database where required extension is **not** installed and verification role **lacks** `CREATE EXTENSION` (and extensions are not pre-provisioned) | Visible error **names the extension**; distinguish from “not available” via §1.4 |
| **C — Available but not installed (success path)** | Extension appears in `pg_available_extensions` with `installed_version` NULL and role **may** install | First enabler run **succeeds**; this is not a negative test |

Invoke the same **tinker enabler block** from §3 (or run migrations on a fresh disposable DB for first-time install tests).

If no authorized negative fixture exists, record the live negative check as **manual (PostgreSQL), pending** — do not mark AC-04 manual part Passed.

---

## 5. `NULLS NOT DISTINCT` capability (AC-05 / VER-13)

Inside a **single transaction** on the verification database, using a **temporary** table only:

```sql
BEGIN;

CREATE TEMP TABLE oq01_nulls_not_distinct_probe (
    bucket text,
    UNIQUE NULLS NOT DISTINCT (bucket)
);

INSERT INTO oq01_nulls_not_distinct_probe (bucket) VALUES (NULL);
-- Expect unique violation on second insert:
INSERT INTO oq01_nulls_not_distinct_probe (bucket) VALUES (NULL);

ROLLBACK;
```

**Expected:** Second `INSERT` fails with **SQLSTATE `23505`** (unique_violation). Capture the error in client output.

**No persistent schema:** `CREATE TEMP TABLE` is dropped at session end; **`ROLLBACK`** ensures no committed data even if the client disconnects after the expected failure (run `ROLLBACK` in a follow-up session if the client aborted on error).

---

## 6. Evidence retention (AC-06)

Map redacted outputs to [S0-T03 verification evidence](../issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md):

| Criterion | Procedure sections |
| --- | --- |
| AC-01 | §1.1 |
| AC-02 | §1.4, §2.1 |
| AC-03 | §3 |
| AC-04 | §4 |
| AC-05 | §5 |
| AC-06 | Entire document (procedure review + operator execution record) |
| AC-08 | §2.2 |

Mark live outcomes in the external tracker only. Do not mark manual (PostgreSQL) checks **Passed** in Markdown until the operator records them.

---

## 7. pgsql-only test group (S0-T06)

The S0-T06 harness turns the §1.1, §1.4, §3 and §5 capabilities into the Pest group `pgsql` (`tests/PostgreSql`), which agents only ever see skipped on SQLite ([testing-and-quality-gates.md §5.5](testing-and-quality-gates.md#55-test-harness-and-postgresql-only-test-group-s0-t06)). It does not replace §1–§5: it re-runs their capability checks through the application's own connection.

**Preconditions:** the §1 preflight passed for the target; the §2 migrations ran on it; the target is the operator-approved disposable verification database; PHP 8.3 with `pdo_pgsql`; run from the integrated checkout after `composer install`, with no cached configuration. Supply credentials from the operator's own secret store; never commit or paste them into evidence.

```bash
RUTABAJA_OPERATOR_PGSQL_VERIFICATION=1 \
RUTABAJA_OPERATOR_PGSQL_TARGET='<host>/<database>' \
DB_CONNECTION=pgsql DB_HOST='<host>' DB_PORT='<port>' DB_DATABASE='<database>' \
DB_USERNAME='<user>' DB_PASSWORD='<password>' \
php vendor/bin/pest --group=pgsql
```

`RUTABAJA_OPERATOR_PGSQL_TARGET` must equal `DB_HOST` and `DB_DATABASE` joined by `/`. The run refuses before any test if the group is not selected exclusively, the target does not match, `DB_URL` is set, or any non-database driver is not in-process. Redis, migrations and destructive commands stay refused in this mode.

**Expected:** 4 passed, 0 skipped for the S0-T06 tests below (11 passed in total once S1-T01 is integrated, §8.5):

| Test | Proves | Criterion |
| --- | --- | --- |
| it runs on the approved PostgreSQL major version | `server_version_num` major is 18 (`PostgresVersionPolicy`) | S0-T06 AC-06, AC-07; S0-T03 AC-01 |
| it has the PostGIS, vector and unaccent extensions installed | `pg_extension` contains `postgis`, `vector`, `unaccent` | S0-T06 AC-07; VER-03 |
| it evaluates PostGIS, vector and unaccent functions | `ST_DWithin` on geography, `vector` distance, `unaccent` | S0-T06 AC-07; VER-03 |
| it rejects a second row with the same null-bearing bucket under NULLS NOT DISTINCT | SQLSTATE `23505` on a temporary table in a rolled-back transaction | S0-T06 AC-07; VER-13 |

**Evidence:** test names and results, the PostgreSQL version (§1.1) and the redacted target identity. A run that reports any test as skipped did not reach PostgreSQL and proves nothing.

## 8. User identity (S1-T01)

Manual (PostgreSQL) checks for [S1-T01](../issues/stage-1/S1-T01-user-identity.md) (AC-01…AC-04, AC-06, AC-08; D52, D53, D54). Run them after cherry-picking S1-T01, on the operator-approved disposable verification database, never on a shared or production database.

### 8.1 Pre-migration check (before running the S1-T01 migration on any existing database)

The migration `2026_12_10_000000_add_identity_columns_to_users_table.php` is additive and assumes an **empty** `users` table. No backfill of `public_id`, `type` or `locale`, no email normalization of existing rows and no type assignment is authorized. On a table with rows the migration fails when it makes those columns NOT NULL, and PostgreSQL rolls the whole migration back.

```sql
SELECT count(*) AS user_rows FROM users;                               -- expected: 0
SELECT pg_get_serial_sequence('users', 'id') AS id_sequence;           -- expected: the skeleton sequence (users_id_seq)
SELECT is_identity FROM information_schema.columns
 WHERE table_schema = current_schema() AND table_name = 'users' AND column_name = 'id';  -- expected: NO
```

If `user_rows` is not 0, stop: rows need a decision (normalization conflicts, type and locale assignment, public ID backfill) before this migration may run. Record the redacted output.

**Migration order:** after the Stage 0 baseline (S0-T02, S0-T03, S0-T04 migrations); before the S1-T02, S1-T14 and S1-T17 migrations. The migration runs in one transaction.

### 8.2 Schema inspection (AC-08; D52, D53)

```sql
\d+ users
SELECT conname, pg_get_constraintdef(oid) FROM pg_constraint WHERE conrelid = 'users'::regclass ORDER BY conname;
SELECT indexname, indexdef FROM pg_indexes WHERE schemaname = current_schema() AND tablename = 'users' ORDER BY indexname;
SELECT column_name, is_identity, identity_generation, column_default
  FROM information_schema.columns WHERE table_schema = current_schema() AND table_name = 'users' AND column_name = 'id';
```

Expected: the columns, types and nullability of [data-model.md — users](../architecture/data-model.md#users) (`text` for email, name, password, type, locale, remember_token; `timestamptz` for every timestamp; `char(26)` public_id; `boolean NOT NULL DEFAULT false` is_super_admin; no column default on `locale` or `type`); constraints `users_type_check`, `users_locale_check`, `users_public_id_format_check`, `users_email_unique`, `users_public_id_unique`; index `users_type_disabled_at_index` on `(type, disabled_at)`; no partial index; no `deleted_at` and no legal-name column; `id` with `is_identity = YES`, `identity_generation = BY DEFAULT` and no column default.

### 8.3 Constraint behaviour (AC-01…AC-04, AC-06)

Inside `BEGIN; … ROLLBACK;`, insert directly with SQL (each statement in its own transaction or after a `SAVEPOINT`, because a failed statement aborts the transaction):

| Write | Expected |
| --- | --- |
| `type` = `'superuser'`; `type` NULL | SQLSTATE 23514 (`users_type_check`); 23502 |
| each of `admin`, `business`, `user` | accepted |
| `locale` = `'pt_BR'`, `'ES'`, `'es-MX'`; `locale` NULL; row without `locale` | 23514 (`users_locale_check`); 23502; 23502 (no default) |
| each of `es`, `es_MX`, `es_419`, `en`, `en_US`, `fr`, `fr_FR` | accepted |
| two rows with email `'dup@example.test'` | second row: 23505 naming `users_email_unique` |
| two rows with the same `public_id`; `public_id` uppercase, starting with `8`, containing `u`, or short; NULL | 23505 naming `users_public_id_unique`; 23514 (`users_public_id_format_check`); 23502 |
| row without `is_super_admin` | stored value `false` |

### 8.4 Concurrency (S1-T01 verification plan)

From two `psql` sessions: both `BEGIN`; both insert a valid row with email `'race@example.test'` (session B blocks on the unique index); session A `COMMIT`s; session B then fails with 23505 naming `users_email_unique`; `ROLLBACK` B. Expected: exactly one row. Delete it afterwards (disposable verification database only). Evidence: the interleaving transcript and the final row count.

### 8.5 pgsql group

The §7 command now also runs `tests/PostgreSql/UserIdentityConstraintTest.php`. **Expected:** 11 passed, 0 skipped (the four S0-T06 tests and these seven):

| Test | Proves | Criterion |
| --- | --- | --- |
| it rejects an invalid or NULL type and accepts every canonical type | 23514 / 23502; three values accepted | S1-T01 AC-01 |
| it rejects an invalid or NULL locale, has no locale default and accepts every canonical locale | 23514 / 23502; no default; seven values accepted | S1-T01 AC-02 |
| it rejects a duplicate normalized email on users_email_unique | 23505 naming the constraint | S1-T01 AC-03 |
| it rejects a duplicate, malformed or NULL public_id | 23505 / 23514 / 23502 | S1-T01 AC-04 |
| it defaults is_super_admin to false when the column is omitted | DB default `false` | S1-T01 AC-06 |
| it uses GENERATED BY DEFAULT identity for id and the canonical column types | identity flavour, column types | S1-T01 AC-08; D53 |
| it has the canonical constraints and indexes | constraint and index names, no partial index | S1-T01 AC-08 |

All writes run inside rolled-back transactions. The group needs the §2 migrations, including S1-T01's, to have run on the target.

### 8.6 Rollback

`down()` refuses (RuntimeException, nothing changed) while `users` contains any row: it would drop `public_id`, `type`, `is_super_admin`, `locale`, `disabled_at` and `deletion_requested_at` and lose their values, and it could not restore the skeleton NOT NULL `name` and `password`. Before any dependent table exists and while `users` is empty, `php artisan migrate:rollback --step=1` on the verification database restores the skeleton shape: the `bigserial` sequence default on `id`, `timestamp(0)` columns (values converted at UTC), `varchar` columns and NOT NULL `name` and `password`; already-normalized emails stay lowercase. Once dependents or real users exist, a change is a forward fix, never a rollback.

## Related

- [local-environment.md](local-environment.md) · [S1-T01 specification](../issues/stage-1/S1-T01-user-identity.md) · [S0-T03 specification](../issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md) · VER-03 · VER-13