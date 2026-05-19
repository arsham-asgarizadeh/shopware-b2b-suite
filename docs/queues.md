# Queue Processing

## Transport Configuration

The plugin uses two dedicated Redis stream transports:

| Transport | Purpose | Message type |
|---|---|---|
| `b2b_erp_sync` | Order export to ERP | `SyncOrderToErpMessage` |
| `b2b_inventory` | Inventory import from ERP | `ImportInventoryMessage` |

Both are backed by Redis (configured via `MESSENGER_TRANSPORT_DSN`).

## Running the Queue Worker

```bash
# Start consuming both transports
php bin/console messenger:consume b2b_erp_sync b2b_inventory --with-all-middlewares -vv

# Or via Make
make queue
```

In Docker the `queue-worker` service runs this command automatically with `--time-limit=3600` so the worker restarts hourly (preventing PHP memory leaks).

## Retry Strategy

Failed messages are retried automatically by Symfony Messenger. Configure retry in `config/packages/messenger.yaml`:

```yaml
framework:
  messenger:
    transports:
      b2b_erp_sync:
        dsn: '%env(MESSENGER_TRANSPORT_DSN)%'
        retry_strategy:
          max_retries: 3
          delay: 1000        # ms
          multiplier: 2      # exponential backoff: 1s, 2s, 4s
          max_delay: 30000   # cap at 30s
      b2b_inventory:
        dsn: '%env(MESSENGER_TRANSPORT_DSN)%'
        retry_strategy:
          max_retries: 3
          delay: 5000
          multiplier: 2
```

After 3 failed retries, messages land in the dead-letter transport (if configured).

## Scheduled Tasks

All scheduled tasks dispatch messages rather than doing work directly — this means they benefit from the same retry infrastructure.

| Task | Interval | Dispatches |
|---|---|---|
| `ErpSyncTask` | 15 min | `ImportInventoryMessage(since: -15m)` |
| `InventoryUpdateTask` | 1 hour | `ImportInventoryMessage(since: -1h, fullSync: true)` |
| `CleanupTask` | 24 hours | Deletes old `b2b_erp_sync_log` rows directly |
| `RetryFailedJobsTask` | 5 min | Re-dispatches `b2b_erp_sync_log` rows with `status=failed, attempts<3` |

## Monitoring

Use the **Queue Monitor** admin module (under Settings) to see:
- Current status of each scheduled task
- Next scheduled run time
- Last execution time

For deep queue inspection use Redis CLI:
```bash
redis-cli xlen b2b_erp_sync    # pending message count
redis-cli xinfo stream b2b_erp_sync
```
