# shopware-b2b-suite

> Enterprise-grade Shopware 6 B2B plugin — company accounts, custom pricing, ERP synchronisation, async queue processing, and a full administration UI.

---

## Problem Statement

Standard Shopware 6 is built for B2C commerce. B2B buyers need company accounts with multiple employees, role-based permissions, negotiated pricing per company, and reliable order synchronisation with external ERP systems. This plugin provides that infrastructure as a self-contained, upgrade-safe extension.

---

## Phase 1 Features

| Domain | What it provides |
|---|---|
| **Company** | Company accounts with employees and role-based permissions; status lifecycle (active / inactive) |
| **Pricing** | Company-specific pricing rules (fixed price, % discount, quantity tiers); priority-ordered rule matching |
| **ERP Sync** | Async order export to ERP via HTTP; inventory import from ERP; idempotent handlers with audit log |
| **Queue** | Symfony Messenger + Redis Streams; retry with exponential backoff; dead-letter transport |
| **Admin UI** | 4 Vue.js modules (company management, pricing rules, ERP sync overview, queue monitor) |
| **Logging** | Dedicated `b2b_erp` Monolog channel; rotating file + JSON stderr |

**Phase 2 (planned)**: Quote management, quote-to-order conversion, credit limit enforcement, advanced approval workflows.

---

## Architecture

```
src/
├── B2BSuite.php                  Plugin bootstrap (migrations on install/update)
├── Company/                      Company, Employee, Role domains
│   ├── Aggregate/Employee/
│   ├── Aggregate/Role/
│   ├── Event/                    CompanyCreatedEvent, CompanyStatusChangedEvent
│   └── Exception/                ShopwareHttpException subclasses
├── Pricing/                      PricingRule domain + calculator
├── Erp/                          ERP client, sync service, audit log, messages, handlers, tasks
│   ├── Client/                   ErpClientInterface + HttpErpClient
│   ├── Message/                  SyncOrderToErpMessage, ImportInventoryMessage
│   ├── MessageHandler/           SyncOrderToErpHandler (idempotent), ImportInventoryHandler
│   └── ScheduledTask/            ErpSyncTask, InventoryUpdateTask, CleanupTask
├── Quote/                        (Phase 2 — files present, not wired)
├── EventSubscriber/              OrderPlacedSubscriber, CustomerLoginSubscriber, ProductWrittenSubscriber
├── Api/
│   ├── Admin/                    CompanyController, ErpSyncController
│   ├── Store/                    PricingController
│   └── Dto/                      Request DTOs with Symfony Validator constraints
└── Resources/
    ├── config/
    │   ├── packages/             messenger.yaml, monolog.yaml
    │   └── services/             per-domain DI XML files
    └── app/administration/       Vue.js admin modules
```

Key decisions — see [docs/architecture.md](docs/architecture.md).

---

## Queue Architecture

```
New order written
    ↓
OrderPlacedSubscriber
    ↓  dispatches SyncOrderToErpMessage
Redis Stream: b2b_erp_sync
    ↓
SyncOrderToErpHandler
    ├─ idempotency check → skip if already synced
    ├─ audit log: pending
    ├─ ErpSyncService → HttpErpClient → ERP API
    ├─ success → audit log: success
    └─ failure → audit log: failed → re-throw → Messenger retry ×3 → dead-letter
```

Full queue documentation: [docs/queues.md](docs/queues.md).

---

## Requirements

- PHP 8.4+
- Shopware 6.6.x
- Redis 7.2+
- MySQL 8.0+

---

## Docker Setup

```bash
cp .env.example .env
make docker-up
```

| Service | Port | Description |
|---|---|---|
| nginx | 8081 | Plugin status page (standalone dev) |
| MySQL | 3307 | Database |
| Redis | 6379 | Queue transport + cache |
| Mailpit UI | 8025 | Email capture |
| queue-worker | — | Consumes `b2b_erp_sync` + `b2b_inventory` |

Check container health:
```bash
docker compose ps
```

---

## Local Development

```bash
make install        # composer install
make test           # full quality check (stan + cs + phpunit)
make stan           # PHPStan level 8
make cs             # ECS code style check
make fix            # ECS auto-fix
make queue          # start queue worker
make shell          # bash into php-fpm container
```

---

## Installing into a Shopware Project

```bash
# Copy plugin into Shopware project
cp -r shopware-b2b-suite /path/to/shopware/custom/plugins/B2BSuite

# Install and activate
php bin/console plugin:install --activate B2BSuite

# Run migrations
php bin/console database:migrate --all B2BSuite
```

---

## API Reference

### Admin API

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/b2b/company` | List companies (see DAL search) |
| GET | `/api/b2b/company/{id}` | Get company detail |
| POST | `/api/b2b/company` | Create company |
| POST | `/api/b2b/company/{id}/activate` | Activate company |
| POST | `/api/b2b/company/{id}/deactivate` | Deactivate company |
| GET | `/api/b2b/erp/health` | ERP connection health check |
| POST | `/api/b2b/erp/sync/order/{id}` | Manually trigger order sync |
| POST | `/api/b2b/erp/sync/inventory` | Manually trigger inventory import |

### Store API

| Method | Endpoint | Description |
|---|---|---|
| POST | `/store-api/b2b/pricing/calculate` | Calculate B2B price for product + company + quantity |

---

## Testing

```bash
# Unit tests only
make test-unit

# All suites
make test

# Coverage report
make test-coverage
```

29+ unit tests covering: company service, pricing calculator, ERP sync handler (idempotency, retry, re-throw), order placed subscriber, HTTP ERP client, quote converter.

PHPStan Level 8 · ECS PSR-12 + STRICT · PHPUnit 11 with `#[DataProvider]` attributes.

---

## Environment Variables

| Variable | Default | Description |
|---|---|---|
| `APP_ENV` | `dev` | Symfony environment |
| `DATABASE_URL` | `mysql://shopware:shopware@mysql:3306/shopware` | MySQL connection |
| `MESSENGER_TRANSPORT_DSN` | `redis://redis:6379/messages` | Redis for async queues |
| `ERP_BASE_URL` | `https://erp.example.com/api/v1` | ERP system base URL |
| `ERP_API_KEY` | — | ERP API authentication key |
| `MAILER_DSN` | `smtp://mailpit:1025` | SMTP for outgoing email |

---

## Monitoring

**ERP Sync Overview** (`Admin → Orders → ERP Sync`):
- Live ERP health indicator (polls every 30 s)
- Sync audit log with status badges (success / failed / pending)
- Manual inventory sync trigger

**Queue Monitor** (`Admin → Settings → Queue Monitor`):
- All registered scheduled tasks with next/last execution time
- Status badges (scheduled / running / failed / inactive)
- Manual refresh

**Dead-letter queue** (via CLI):
```bash
php bin/console messenger:failed:show --transport=b2b_failed
php bin/console messenger:failed:retry --transport=b2b_failed
```

---

## Phase 2 Roadmap

- Quote management (create → submit → approve → convert to order)
- Quote Store-API endpoints
- Credit limit enforcement on checkout
- B2B approval workflow (manager approval for orders above threshold)
- CSV price import for bulk pricing rules
- Audit log for all B2B data changes
- OpenAPI specification (NelmioApiDocBundle)

---

## Documentation

- [Architecture](docs/architecture.md) — domain structure, ERP sync flow, DI patterns, extension points
- [Queue Architecture](docs/queues.md) — transports, retry strategy, dead-letter queue, audit log
- [Admin Extension](docs/admin-extension.md) — Vue.js module patterns, repositoryFactory, snippets
