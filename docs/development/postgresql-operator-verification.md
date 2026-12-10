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

## Related

- [local-environment.md](local-environment.md) · [S0-T03 specification](../issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md) · VER-03 · VER-13