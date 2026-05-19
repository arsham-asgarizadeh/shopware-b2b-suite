# shopware-b2b-suite

Enterprise-grade Shopware 6 B2B extension with advanced pricing, ERP integration, async queue processing, and a full administration UI — built to production standards.

---

## Features

| Domain | Capabilities |
|---|---|
| **Company Accounts** | Company entities, employee management, role-based permissions |
| **Advanced Pricing** | Customer-specific pricing, quantity discounts, dynamic pricing rules |
| **ERP Integration** | Async order export, inventory import, Redis-backed queue |
| **Quote System** | Request quotes, approval workflow, convert to orders |
| **Administration UI** | Four Vue.js modules: companies, pricing, ERP sync, queue monitor |
| **Scheduled Tasks** | ERP sync, inventory update, cleanup, retry failed jobs |

---

## Architecture

```
src/
├── B2BSuite.php                   Plugin bootstrap, lifecycle hooks
├── Company/                       Company accounts domain
│   ├── CompanyEntity.php
│   ├── CompanyDefinition.php
│   ├── CompanyCollection.php
│   ├── CompanyRepository.php
│   ├── CompanyService.php
│   ├── PermissionService.php
│   ├── Aggregate/Employee/        Employee sub-aggregate
│   ├── Aggregate/Role/            Role + permissions sub-aggregate
│   ├── Event/                     CompanyCreated, CompanyStatusChanged
│   └── Exception/                 HTTP-mapped domain exceptions
├── Pricing/                       Pricing rules domain
│   ├── PricingRuleDefinition.php
│   ├── PricingRuleRepository.php
│   ├── CustomerPricingService.php  Resolves best rule for product+company+qty
│   ├── QuantityDiscountService.php Returns tiered pricing tables
│   └── DynamicPricingCalculator.php Fixed / percentage / quantity strategies
├── Erp/                           ERP integration domain
│   ├── Client/ErpClientInterface.php  Swap implementations with one XML line
│   ├── Client/HttpErpClient.php
│   ├── Message/                   SyncOrderToErpMessage, ImportInventoryMessage
│   ├── MessageHandler/            #[AsMessageHandler] classes
│   ├── ScheduledTask/             4 tasks + handlers
│   ├── ErpSyncService.php
│   ├── OrderExportService.php
│   └── InventoryImportService.php
├── Quote/                         Quote management domain
│   ├── QuoteDefinition.php
│   ├── QuoteService.php           Status machine: draft→submitted→approved→converted
│   ├── QuoteToOrderConverter.php
│   └── Aggregate/QuoteItem/
├── EventSubscriber/               Cross-cutting listeners
│   ├── OrderPlacedSubscriber.php  → dispatches SyncOrderToErpMessage
│   ├── CustomerLoginSubscriber.php → attaches company context
│   └── ProductWrittenSubscriber.php → invalidates pricing cache
├── Api/
│   ├── Admin/                     CompanyController, ErpSyncController
│   ├── Store/                     QuoteController, PricingController
│   └── Dto/                       final readonly DTOs with Symfony Validator constraints
├── Migration/                     6 sequential migrations (b2b_* tables)
└── Resources/
    ├── config/services.xml        Root DI, imports per-domain sub-files
    ├── config/services/           company.xml, pricing.xml, erp.xml, quote.xml …
    ├── config/routes.xml          Auto-discovers #[Route] controllers
    └── app/administration/        Vue.js admin modules + en_GB/de_DE snippets
```

**Key architectural decisions:**

- Domain-specific repository wrappers → type-safe, mockable in tests
- `ErpClientInterface` alias in XML → swap HTTP→SOAP without touching any service
- `final readonly` messages and DTOs → PHP 8.4 immutability guarantees
- Scheduled tasks dispatch messages (not do work) → benefits from retry/dead-letter infra
- PHPStan level 8 + `@extends EntityCollection<T>` generics throughout
- Services XML split into domain files → no merge conflicts, explicit boundaries

---

## Requirements

- PHP 8.4+
- Shopware 6.6.x
- Redis 7+
- MySQL 8.0+

---

## Installation

### Into an existing Shopware project

```bash
# Add to your Shopware project
composer require b2b-suite/shopware-b2b-suite

# Install and activate the plugin
php bin/console plugin:refresh
php bin/console plugin:install --activate B2BSuite

# Run migrations
php bin/console database:migrate --all B2BSuite
```

### From source (development)

```bash
# Clone into your Shopware plugin directory
git clone https://github.com/arsham-asgarizadeh/shopware-b2b-suite \
    custom/plugins/B2BSuite

# Install dependencies
cd custom/plugins/B2BSuite
composer install

# Install and activate in Shopware
php bin/console plugin:install --activate B2BSuite
php bin/console database:migrate --all B2BSuite
php bin/console cache:clear
```

---

## Docker Setup

```bash
cp .env.example .env
# Edit .env with your ERP credentials

make docker-up
```

Services started:

| Service | URL / Port |
|---|---|
| Shopware (nginx) | http://localhost:8080 |
| MySQL | localhost:3306 |
| Redis | localhost:6379 |
| Mailpit (UI) | http://localhost:8025 |
| Queue worker | auto-started |

```bash
make docker-logs    # tail all container logs
make shell          # open a shell in the php-fpm container
make docker-down    # stop all services
```

---

## Queue Setup

The plugin uses two Redis stream transports. Start the consumer:

```bash
make queue
# or:
php bin/console messenger:consume b2b_erp_sync b2b_inventory --with-all-middlewares -vv
```

Add to your `config/packages/messenger.yaml` in the Shopware project:

```yaml
framework:
  messenger:
    transports:
      b2b_erp_sync:
        dsn: '%env(MESSENGER_TRANSPORT_DSN)%'
        retry_strategy: { max_retries: 3, delay: 1000, multiplier: 2 }
      b2b_inventory:
        dsn: '%env(MESSENGER_TRANSPORT_DSN)%'
        retry_strategy: { max_retries: 3, delay: 5000, multiplier: 2 }
    routing:
      'B2BSuite\Erp\Message\SyncOrderToErpMessage': b2b_erp_sync
      'B2BSuite\Erp\Message\ImportInventoryMessage': b2b_inventory
```

See [docs/queues.md](docs/queues.md) for retry strategy and monitoring details.

---

## Scheduled Tasks

| Task name | Interval | Action |
|---|---|---|
| `b2b_suite.erp_sync` | 15 min | Import inventory delta |
| `b2b_suite.inventory_update` | 1 hour | Full inventory sync |
| `b2b_suite.cleanup` | 24 hours | Delete old ERP sync logs (>90 days) |
| `b2b_suite.retry_failed_jobs` | 5 min | Re-queue failed ERP syncs (max 3 attempts) |

---

## Admin Modules

Four Vue.js modules are registered in the Shopware Administration:

**B2B Companies** (under Customers)
- Company list with status, registration number, VAT ID
- Company detail: edit info, view employees with role badge
- Create / deactivate companies

**B2B Pricing Rules** (under Catalogue)
- List all pricing rules sortable by priority
- Filter by rule type (fixed, percentage, quantity)

**ERP Sync** (under Orders)
- Live ERP health indicator (polls every 30 s)
- Sync log table with status labels
- "Sync Inventory Now" button

**Queue Monitor** (under Settings)
- Scheduled task list with status, interval, next/last run
- Refresh button

Build admin assets in a Shopware project:
```bash
./bin/build-administration.sh
```

See [docs/admin-extension.md](docs/admin-extension.md) for module registration details.

---

## Developer Commands

```bash
make install          # composer install
make test             # run all tests
make test-unit        # run Unit suite only
make test-coverage    # generate HTML coverage report
make stan             # PHPStan level 8
make cs               # ECS check
make fix              # ECS fix
make ci               # stan + cs + test-unit (CI gate)
make migrate          # run plugin migrations
```

---

## API Reference

### Admin API

```
GET  /api/b2b/company              List companies (wrapper; use /api/search/b2b_company for full criteria)
GET  /api/b2b/company/{id}         Company detail
POST /api/b2b/company              Create company
POST /api/b2b/company/{id}/deactivate
POST /api/b2b/company/{id}/activate

GET  /api/b2b/erp/health           ERP health check
POST /api/b2b/erp/sync/order/{id}  Dispatch order sync message
POST /api/b2b/erp/sync/inventory   Dispatch full inventory sync
```

### Store API

```
POST /store-api/b2b/quote              Create quote
POST /store-api/b2b/quote/{id}/items   Add item to quote
POST /store-api/b2b/quote/{id}/submit  Submit quote for approval
POST /store-api/b2b/quote/{id}/convert Convert approved quote to order

POST /store-api/b2b/pricing/calculate  Calculate B2B price for product+company+quantity
```

---

## Environment Variables

| Variable | Description | Example |
|---|---|---|
| `DATABASE_URL` | MySQL DSN | `mysql://shopware:shopware@mysql:3306/shopware` |
| `MESSENGER_TRANSPORT_DSN` | Redis DSN for Messenger | `redis://redis:6379/messages` |
| `ERP_BASE_URL` | ERP API base URL | `https://erp.example.com/api/v1` |
| `ERP_API_KEY` | ERP API key | `your-api-key` |
| `MAILER_DSN` | SMTP DSN | `smtp://mailpit:1025` |

---

## Future Improvements

- **Storefront integration** — B2B login widget, company switcher, quote request form in product pages
- **Credit limit enforcement** — block checkout when order would exceed company credit limit
- **Approval workflows** — multi-step quote approval with configurable approver roles
- **ERP adapter abstraction** — tagged service collection pattern so multiple ERP connectors can be registered
- **Budget management** — per-employee purchase budgets with approval gates
- **CSV price import** — bulk-import pricing rules from ERP-generated spreadsheets
- **Audit log** — immutable log of all company/quote/pricing changes for compliance
- **OpenAPI spec** — generate API documentation from controller attributes

---

## Documentation

- [Architecture](docs/architecture.md) — domain structure, DAL patterns, DI design
- [Queue Processing](docs/queues.md) — transports, retry strategy, monitoring
- [Admin Extension](docs/admin-extension.md) — Vue.js module registration, snippets, build
