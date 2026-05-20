# Queue Architecture

## Overview

The B2B Suite uses **Symfony Messenger** with **Redis Streams** as the transport layer. All async work is modelled as immutable message objects dispatched to named transports. The queue worker runs as a dedicated Docker container.

```
Producer (event subscriber / scheduled task / API endpoint)
    │
    ▼
Redis Stream (b2b_erp_sync | b2b_inventory)
    │
    ▼
Consumer (queue-worker container)
    │
    ├─ success  → message acknowledged, audit log updated
    └─ failure  → retry up to 3× (exponential backoff)
                    └─ exhausted → b2b_failed stream (dead-letter)
```

---

## Transports

Configured in `src/Resources/config/packages/messenger.yaml`:

| Transport | Stream | Purpose | Max Retries | Initial Delay |
|---|---|---|---|---|
| `b2b_erp_sync` | `b2b_erp_sync` | Order → ERP synchronisation | 3 | 1 s (×2 backoff, max 30 s) |
| `b2b_inventory` | `b2b_inventory` | Inventory import from ERP | 3 | 5 s (×2 backoff, max 60 s) |
| `b2b_failed` | `b2b_failed` | Dead-letter for exhausted retries | — | — |

The `b2b_failed` transport is a permanent holding area. Messages there require manual intervention via the Symfony CLI.

---

## Message Classes

### `SyncOrderToErpMessage`

Dispatched by `OrderPlacedSubscriber` when a new order is written to the DAL.

```php
final readonly class SyncOrderToErpMessage
{
    public function __construct(
        public string $orderId,
        public string $companyId,
    ) {}
}
```

**Handler**: `SyncOrderToErpHandler`
- Checks idempotency via `b2b_erp_sync_log` before doing any work
- Writes audit log entries (pending → success / failed)
- Re-throws exceptions so Messenger retries the message

### `ImportInventoryMessage`

Dispatched by `ErpSyncTaskHandler` (every 15 min) and `InventoryUpdateTaskHandler` (every hour).

```php
final readonly class ImportInventoryMessage
{
    public function __construct(
        public \DateTimeImmutable $since,
        public bool $fullSync = false,
    ) {}
}
```

**Handler**: `ImportInventoryHandler`
- Idempotent by nature (re-importing the same stock level is a no-op)
- Logs start / completion / failure to the `b2b_erp` Monolog channel

---

## Scheduled Tasks

| Task | Interval | Action |
|---|---|---|
| `ErpSyncTask` | 15 min | Dispatches `ImportInventoryMessage(since: -15min)` |
| `InventoryUpdateTask` | 1 hour | Dispatches `ImportInventoryMessage(since: -1h, fullSync: true)` |
| `CleanupTask` | 24 hours | Deletes `b2b_erp_sync_log` rows older than 90 days with `status=success` |

Retry logic is handled natively by Messenger — there is no custom retry scheduled task.

---

## Sync Audit Log

Every ERP order sync attempt is recorded in `b2b_erp_sync_log`:

| Column | Type | Description |
|---|---|---|
| `id` | BINARY(16) | Log row UUID |
| `entity_type` | VARCHAR(100) | Always `'order'` for ERP order sync |
| `entity_id` | BINARY(16) | The order UUID |
| `status` | ENUM | `pending` → `success` or `failed` |
| `attempt_count` | TINYINT | Increments on each handler invocation |
| `error_message` | TEXT | Last error string, if failed |
| `response_data` | JSON | ERP API response on success |
| `synced_at` | DATETIME(3) | Timestamp of successful sync |

**Idempotency**: `SyncOrderToErpHandler` checks for a `success` row before processing. If found, the message is acknowledged without calling the ERP API. This prevents duplicate syncs on Messenger at-least-once redelivery.

The **ERP Sync Overview** admin module reads this table to display sync status per order.

---

## Dead-Letter Queue

When a message exhausts all retries, Messenger routes it to the `b2b_failed` transport.

```bash
# View failed messages
php bin/console messenger:failed:show --transport=b2b_failed

# Retry a specific message
php bin/console messenger:failed:retry --transport=b2b_failed <id>

# Retry all
php bin/console messenger:failed:retry --transport=b2b_failed
```

---

## Running the Queue Worker

```bash
# Via Docker (recommended)
make queue

# Manually
docker compose run --rm php-fpm php bin/console messenger:consume \
    b2b_erp_sync b2b_inventory \
    --with-all-middlewares \
    --time-limit=3600 \
    --memory-limit=256M \
    -vv
```

The `queue-worker` service in `docker-compose.yml` runs this automatically with `restart: unless-stopped`.

---

## Logging

All queue activity is written to the `b2b_erp` Monolog channel (configured in `src/Resources/config/packages/monolog.yaml`):

- **File**: `var/logs/b2b_erp.log` — rotating, 14 days, DEBUG level
- **Stderr**: JSON format, WARNING level — suitable for container log collectors (Fluentd, CloudWatch, etc.)

Log context fields: `orderId`, `logId`, `durationMs`, `error`.
