# Redis operator verification (S0-T04)

> **Status:** manual (Redis) and manual (PostgreSQL) procedures after cherry-picking S0-T04. **Agents never execute these steps** (P-D49). Redact hosts, ports, usernames, passwords and URLs in retained evidence.

## Purpose

Verify **Redis 8.2.x** (D27), **PhpRedis**, four logical databases (**0** queue, **1** cache, **2** session, **3** permission), environment-qualified prefixes, five source queues, and timing — plus PostgreSQL `failed_jobs` when applicable — on an **operator-approved isolated verification environment**.

**Never** run `FLUSHDB`, `FLUSHALL`, or `php artisan cache:clear` against production, staging, shared development, or any instance that has not been positively identified as an authorized disposable fixture for the step you are running.

---

## 0. Verified instance identity (AC-09, all sections)

Before any write:

1. Record **deployment environment** (`APP_ENV`), redacted endpoint identity, and confirmation that the target is **not** production or shared infrastructure.
2. Record **Redis server version** (`INFO server`) and **PhpRedis** version from operator PHP 8.3 (`php --ri redis`).
3. Record **application client connectivity** separately from `redis-cli` (see §1).

Use one consistent connection profile for every command in this procedure (environment variables, `redis-cli` `-h`/`-p`/`-a`, or approved tunnel). Do not embed credentials in shell history; prefer env vars or a redacted connection profile file excluded from Git.

---

## 1. Application PhpRedis connectivity (AC-01)

`redis-cli PING` does not prove Laravel's PhpRedis client can connect.

On the verification host with application code and non-secret env:

```bash
php artisan tinker --execute="
\$redis = Illuminate\Support\Facades\Redis::connection('queue');
echo get_class(\$redis).PHP_EOL;
echo \$redis->client()->ping().PHP_EOL;
"
```

**Expected:** PhpRedis connection class; `PONG` (or boolean true, depending on client). Record redacted output only.

Repeat read-only `ping` for `cache`, `session`, and `permission` connections without writing keys.

---

## 2. Logical database and prefix separation (AC-02, AC-03)

### 2.1 Write probes through application APIs

Use unique probe ids: `rutabaja-verify-YYYYMMDD-<random>-<purpose>`.

Example pattern (adjust probe id; run per purpose):

```bash
php artisan tinker --execute="
\$id = 'rutabaja-verify-YYYYMMDD-abc-queue';
Illuminate\Support\Facades\Redis::connection('queue')->set(\$id, '1', 300);
"
```

Repeat for:

| Purpose | Connection / API |
| --- | --- |
| Queue | `Redis::connection('queue')` |
| Cache | `Cache::store('redis')->put($id, '1', 300)` |
| Session | §5 (persisted Laravel session — required for AC-04; do not substitute a raw Redis `SET`) |
| Permission | `Cache::store('permission')->put($id, '1', 300)` |

### 2.2 SCAN per logical database

Account for **connection prefix** and Laravel **cache prefix** (`config/cache.php` `prefix`) when matching patterns.

For each database **0–3**, on the **same verified endpoint**:

```bash
redis-cli -n <db> --scan --pattern '*rutabaja-verify-YYYYMMDD-*'
```

**Expected:** Each probe id appears **only** in its purpose database and with the configured environment-qualified prefix. Absent from other databases.

---

## 3. Source queue placement without workers (AC-05 — placement only)

This section is **independent** of §6 (failed-job worker test). Complete §3 cleanup before starting §6.

### 3.1 Preconditions

- §0 identity recorded for the **disposable verification profile**.
- **No queue worker** is consuming from this Redis queue connection (stop supervisors, drain test workers, or use a profile where workers are guaranteed off).
- Queue connection uses logical database **0** only.

### 3.2 Dispatch one synthetic job per source queue

Queues: `default`, `webhooks`, `media`, `ai`, `maintenance`.

For each queue name, dispatch **one** `App\Jobs\Verification\SyntheticVerificationFailureJob` on that queue and capture the job's **payload UUID** by reading the queue list through the **Laravel Redis connection** (PhpRedis applies the connection `prefix` option once; use the **logical** list name `queues:<queue>` — do not prepend `getPrefix()`).

```bash
php artisan tinker --execute="
\$queue = 'webhooks';
dispatch((new App\Jobs\Verification\SyntheticVerificationFailureJob)->onQueue(\$queue));
\$redis = Illuminate\Support\Facades\Redis::connection('queue');
\$logicalKey = 'queues:'.\$queue;
\$raw = \$redis->lindex(\$logicalKey, -1);
\$payload = json_decode(\$raw, true);
echo 'queue='.\$queue.' logical_key='.\$logicalKey.' uuid='.(\$payload['uuid'] ?? 'MISSING').PHP_EOL;
"
```

Record a table: **queue name → payload UUID → logical list key** (`queues:<name>`).

**Do not** infer placement from the mere existence of a `queues:<name>` key. **SCAN does not locate UUID strings inside serialized payloads**; it only enumerates Redis keys. Confirm placement by **decoding the list element** returned from `lindex` / `lrange` on the application connection (or `LRANGE` on the **physical** key via `redis-cli`).

### 3.3 Confirm database placement

For each captured UUID:

1. Use the application connection to `lrange` the logical key `queues:<name>` and verify the element whose JSON `uuid` matches your capture.
2. On `redis-cli`, use the **fully qualified physical key** (`<connection-prefix>queues:<name>` from effective configuration, redacted) on database **0** only when cross-checking outside Laravel. Physical keys belong in operator evidence; application commands stay unprefixed.

### 3.4 Cleanup (placement fixtures only)

Remove **only** the five captured payloads: issue `LREM` (or `lrem` through the application connection) with the **exact raw JSON string** returned by `lindex` for that UUID, count `1`, on the logical list key `queues:<name>`. Do not use `FLUSHDB` or `FLUSHALL`.

Re-read each list and confirm the captured UUID no longer appears in decoded payloads. Leave §2 session/cache/permission probes in place if you still need them for §4.

---

## 4. Cache-clear isolation (AC-04) — mandatory disposable instance

Laravel's Redis cache store runs **`FLUSHDB` on the cache connection's entire logical database** when `cache:clear` executes (`Illuminate\Cache\RedisStore::flush()`). The operation is **not** prefix-scoped.

AC-04 requires three **application-level** fixtures on the disposable profile before `cache:clear`:

1. An **actual queued** synthetic job (must remain **unconsumed** — no workers).
2. An **actual persisted** Laravel session (§5 — not a raw Redis key).
3. A **permission-cache** key (`Cache::store('permission')`).

Also place §2 **cache** probes on database **1** so cache removal is observable.

### 4.1 Preconditions (all required)

- A **separately authorized, positively identified disposable Redis instance** dedicated to this verification run, with **no unrelated production, staging, or shared data**. A separate logical database number on a shared instance is **not** an acceptable substitute.
- **No queue worker** is running (the AC-04 queued job must survive `cache:clear`).
- §0 identity recorded for **this** disposable instance.
- Fixtures created and identifiers captured:

| Fixture | How | Record before `cache:clear` |
| --- | --- | --- |
| Queued job | Dispatch `SyntheticVerificationFailureJob` (example queue `default`) | Payload **UUID**, logical list key `queues:<queue>` |
| Session | §5 (`start()` → `getId()` → `save()`) | **Session ID** from `getId()` after `start()` |
| Permission cache | §2 permission probe id | Probe id string |
| Cache probe | §2 cache probe id(s) on DB **1** | Probe id(s) (expected cleared) |

If no such disposable instance can be authorized, **AC-04 remains pending**. Do not run `cache:clear`. Do not mark AC-04 optional or waived.

### 4.2 Queued job fixture (AC-04)

Dispatch **one** unconsumed job and capture its UUID (workers **off**):

```bash
php artisan tinker --execute="
\$queue = 'default';
dispatch((new App\Jobs\Verification\SyntheticVerificationFailureJob)->onQueue(\$queue));
\$redis = Illuminate\Support\Facades\Redis::connection('queue');
\$logicalKey = 'queues:'.\$queue;
\$raw = \$redis->lindex(\$logicalKey, -1);
\$payload = json_decode(\$raw, true);
echo 'ac04_queue='.\$queue.' uuid='.(\$payload['uuid'] ?? 'MISSING').PHP_EOL;
"
```

### 4.3 Session and permission fixtures

1. Create the permission probe via §2 (`Cache::store('permission')->put(...)`).
2. Create the persisted session via §5 and record `session_id=` from `getId()`.

### 4.4 Before `cache:clear` — evidence capture

1. Decode the queued job payload UUID from `lindex` on `queues:<queue>` (application connection).
2. Record the session ID from §5.
3. Re-run §2.2 SCAN (or equivalent listings) for queue DB **0**, session DB **2**, permission DB **3**, and cache DB **1**.

### 4.5 Run `cache:clear` (disposable instance only)

```bash
php artisan cache:clear
```

### 4.6 After `cache:clear` — verification

1. **Queued job:** `lrange` / decode payloads on `queues:<queue>` — the captured **UUID** must still be present. Workers must not have consumed it.
2. **Session:** Reload with `setId(<captured>)` → `start()` → confirm `_s0t04_probe` reads back (§5 read-back step).
3. **Permission:** SCAN/listing shows the permission probe id unchanged on DB **3**.
4. **Cache:** §2 cache probe id(s) on DB **1** are gone (entire cache logical DB flushed).

**Expected:** Job UUID, session ID/read-back, and permission probe survive; cache probes do not.

### 4.7 AC-04 cleanup (identified fixtures only)

- Remove the AC-04 queued job payload (`LREM` / `lrem` with exact raw JSON for the captured UUID).
- Destroy only the synthetic session (handler `destroy($sessionId)` or documented `Session` driver cleanup for that id).
- Delete only the permission and any remaining cache probe ids you created.
- Do not use `FLUSHDB` / `FLUSHALL`.

---

## 5. Sessions at S0-T04 boundary (AC-04, AC-07 manual Redis portion)

Full **sign-in**, **session revocation**, and supervised-session checks belong to **S1-T06** — remain **pending** that owner. At S0-T04, verify **configuration, persistence, TTL, and read-back** using Laravel's session API (redis driver → `CacheBasedSessionHandler` → `RedisStore` on `session.connection`).

1. Confirm `SESSION_DRIVER=redis` and `SESSION_CONNECTION=session`.

### 5.1 Write synthetic session (valid ID from Laravel)

`Illuminate\Session\Store::setId()` accepts only a **40-character alphanumeric** id; invalid values are replaced by `generateSessionId()`. Call **`start()`** so the handler loads (or initializes) the session, then capture **`getId()`** after initialization — do not invent a short custom id.

```bash
php artisan tinker --execute="
\$session = app('session')->driver();
\$session->start();
\$id = \$session->getId();
\$session->put('_s0t04_probe', '1');
\$session->save();
\$cacheKeyPrefix = config('cache.prefix');
\$sessionStorePrefix = config('session.prefix');
\$logicalKey = (\$sessionStorePrefix ?: \$cacheKeyPrefix).\$id;
\$redis = Illuminate\Support\Facades\Redis::connection(config('session.connection'));
\$ttl = \$redis->ttl(\$logicalKey);
echo 'session_id='.\$id.PHP_EOL;
echo 'cache_store_prefix='.\$cacheKeyPrefix.PHP_EOL;
echo 'session_store_prefix='.(\$sessionStorePrefix ?? '(none)').PHP_EOL;
echo 'logical_ttl_key='.\$logicalKey.PHP_EOL;
echo 'ttl_seconds='.\$ttl.' lifetime_minutes='.config('session.lifetime').PHP_EOL;
"
```

**Prefix handling (installed Laravel behaviour):**

- `RedisStore::get()` / `ttl` via the Redis connection use **`{cache_store_prefix}{session_id}`** as the logical key argument (see `Illuminate\Cache\RedisStore` — the store prepends `cache.prefix`, or `session.prefix` when set by `SessionManager::createRedisDriver()`).
- The **Redis connection** adds its own `database.redis.session.prefix` **once** via PhpRedis `OPT_PREFIX` — do not prepend `getPrefix()` manually in application commands.
- For `redis-cli`, use the **physical** key: `{connection_prefix}{cache_store_prefix}{session_id}` (all redacted in evidence).

### 5.2 Read-back verification

```bash
php artisan tinker --execute="
\$id = '<session_id from 5.1>';
\$verify = app('session')->driver();
\$verify->setId(\$id);
\$verify->start();
echo 'read_back='.var_export(\$verify->get('_s0t04_probe'), true).PHP_EOL;
"
```

**Expected:** `read_back='1'` (or equivalent truthy serialized value). TTL from §5.1 is positive and bounded by `session.lifetime` (minutes × 60). Session data appears only on Redis logical database **2**.

---

## 6. Failed-job path — worker test (AC-08 manual portions)

**Independent** of §3. Start only after §3 placement fixtures are removed.

### 6.1 Preconditions

- PostgreSQL verification database with migrations applied, including `failed_jobs`.
- Isolated **verification queue** name (for example `verification-failures`) or the approved default queue on the disposable profile — document the choice.
- No other deliberately failing jobs left queued from §3.

### 6.2 Dispatch exactly one identifiable job

```bash
php artisan tinker --execute="
\$queue = 'verification-failures';
dispatch((new App\Jobs\Verification\SyntheticVerificationFailureJob)->onQueue(\$queue));
\$redis = Illuminate\Support\Facades\Redis::connection('queue');
\$logicalKey = 'queues:'.\$queue;
\$raw = \$redis->lindex(\$logicalKey, -1);
\$payload = json_decode(\$raw, true);
echo 'uuid='.(\$payload['uuid'] ?? 'MISSING').' queue='.\$queue.PHP_EOL;
"
```

Record the **payload UUID** and queue name.

### 6.3 Bounded worker invocation

Run **one** worker process with documented options consistent with the installed Laravel worker (example — adjust queue name):

```bash
php artisan queue:work redis --queue=verification-failures --tries=1 --timeout=60 --max-jobs=1
```

**Expected:** One attempt, exception logged (redact), process exits after one job. Confirm the **exact payload UUID** is absent from the queue list (decode payloads; do not rely on empty list alone if other traffic exists).

### 6.4 PostgreSQL verification

Query by job UUID (parameterize; redact exception and payload in evidence):

```sql
SELECT id, uuid, queue, connection, failed_at
FROM failed_jobs
WHERE uuid = :payload_uuid;
```

**Expected:** Exactly **one** row; `uuid` matches the captured payload UUID. Redact `exception` and `payload` columns in stored evidence.

### 6.5 Cleanup

Delete only the synthetic `failed_jobs` row(s) and any leftover Redis keys tied to the captured UUID. No flush commands.

---

## 7. Cleanup

Delete **only** keys matching your `rutabaja-verify-*` probe patterns using `DEL` or application APIs. No flush commands.

---

## S0-T06 coverage boundary

S0-T06 asserts the production-style configuration automatically, without connecting: four database and prefix pairs, the five source queues on the queue connection, routing, and a worker timeout shorter than `retry_after` (`tests/Feature/ProductionQueueTopologyTest.php`, `tests/Feature/RedisConfigurationProbeTest.php`). Automated tests refuse to resolve Redis at all ([testing-and-quality-gates.md §5.5](testing-and-quality-gates.md#55-test-harness-and-postgresql-only-test-group-s0-t06)). Live separation, the S0-T06 AC-08 manual (Redis) part, remains §2 (key placement per database and prefix) and §3 (queue placement) of this procedure. No Redis test group exists.

## Related

- [postgresql-operator-verification.md](postgresql-operator-verification.md) — table inventory including `failed_jobs`
- [local-environment.md](local-environment.md) · VER-04 manual (Redis) · VER-03 / VER-13 manual (PostgreSQL)