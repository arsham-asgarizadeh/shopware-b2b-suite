# Architecture

## Overview

The B2B Suite is a Shopware 6 plugin structured around isolated business domains. Each domain owns its entities, services, repositories, and exceptions. Domains communicate only through Symfony events and Messenger messages — never via direct cross-domain service injection.

```
┌─────────────────────────────────────────────────────────────┐
│                     Shopware 6 Plugin                       │
│                                                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────────┐  │
│  │   Company    │  │   Pricing    │  │       ERP        │  │
│  │  (Phase 1)   │  │  (Phase 1)   │  │    (Phase 1)     │  │
│  └──────────────┘  └──────────────┘  └──────────────────┘  │
│                                                             │
│  ┌──────────────────────────────────────────────────────┐   │
│  │            Quote Domain  (Phase 2 — inactive)        │   │
│  └──────────────────────────────────────────────────────┘   │
│                                                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────────┐  │
│  │  Admin API   │  │  Store API   │  │ Event Subscribers│  │
│  │  (thin glue) │  │  (thin glue) │  │  (thin glue)     │  │
│  └──────────────┘  └──────────────┘  └──────────────────┘  │
└─────────────────────────────────────────────────────────────┘
```

---

## Phase 1 / Phase 2 Boundary

**Phase 1 (active)**:
- Company management (entities, service, permission model, admin module)
- ERP synchronisation (HTTP client, sync service, audit log, async queue)
- Queue processing (Symfony Messenger, Redis streams, dead-letter transport)
- Admin UI (company management, pricing rules, ERP sync overview, queue monitor)
- API layer (admin: company + ERP endpoints; store-api: pricing calculation)
- Logging (dedicated `b2b_erp` Monolog channel)

**Phase 2 (deferred — files exist, not wired)**:
- Quote management (create, submit, approve, convert to order)
- Store-API quote endpoints
- Credit limit enforcement
- Advanced B2B approval workflows

Quote domain PHP files remain in `src/Quote/` for reference. They pass PHPStan Level 8 but are excluded from DI registration (`services/quote.xml` not imported) and routing (QuoteController not in `routes.xml`).

---

## ERP Sync Flow

```
New order created (DAL write)
    │
    ▼
OrderPlacedSubscriber::onOrderWritten()
    │   resolves companyId via CompanyRepository
    │   dispatches SyncOrderToErpMessage
    ▼
Redis Stream: b2b_erp_sync
    │
    ▼
SyncOrderToErpHandler::__invoke()
    │
    ├─ idempotency check (ErpSyncLogService::hasSuccessfulEntry)
    │   already synced? → log INFO, return
    │
    ├─ find or create audit log entry (ErpSyncLogService)
    │
    ├─ ErpSyncService::syncOrder()
    │       └─ OrderExportService::buildPayload()  (loads order via DAL)
    │       └─ HttpErpClient::exportOrder()        (POST to ERP API)
    │
    ├─ success → ErpSyncLogService::markSuccess()
    │            log INFO with duration
    │
    └─ failure → ErpSyncLogService::markFailed()
                 log ERROR
                 re-throw exception
                     │
                     ▼
                Messenger retry (×3, exponential backoff)
                     │
                 exhausted
                     ▼
                b2b_failed transport (dead-letter)
```

---

## Domain Architecture

### Company

```
CompanyEntity / CompanyDefinition / CompanyCollection
CompanyRepository          — DAL wrapper with domain queries (findByCustomerId, findById+employees)
CompanyService             — createCompany(), getCompany(), deactivateCompany(), activateCompany()
PermissionService          — hasPermission(), assertPermission() against role JSON
Aggregate/Employee         — EmployeeEntity, EmployeeDefinition, EmployeeCollection
Aggregate/Role             — RoleEntity (permissions as []string), RoleDefinition (JsonField)
Event/CompanyCreatedEvent  — dispatched on creation (ShopwareEvent)
Event/CompanyStatusChangedEvent — dispatched on activate/deactivate
Exception/*                — ShopwareHttpException subclasses (404, 409, 403)
```

### ERP

```
Client/ErpClientInterface  — exportOrder(), fetchInventoryUpdates(), isHealthy()
Client/HttpErpClient       — Symfony HttpClient implementation; env: ERP_BASE_URL, ERP_API_KEY
OrderExportService         — buildPayload(): loads order+lineItems from DAL, maps to ERP format
InventoryImportService     — import(): fetches updates from ERP, updates product stock via DAL
ErpSyncService             — syncOrder(): orchestrates payload build + HTTP export
ErpSyncLogService          — audit trail: createPending, markSuccess, markFailed, incrementAttempt
ErpSyncLogEntry            — value object for DB row reads
Message/SyncOrderToErpMessage    — readonly, orderId + companyId
Message/ImportInventoryMessage   — readonly, since DateTimeImmutable + fullSync bool
MessageHandler/SyncOrderToErpHandler   — idempotent, logs all state transitions, re-throws
MessageHandler/ImportInventoryHandler  — logs start/completion/failure, re-throws
ScheduledTask/ErpSyncTask             — 15 min interval
ScheduledTask/InventoryUpdateTask      — 1 hour interval
ScheduledTask/CleanupTask              — 24 hour interval (deletes old success logs)
```

### Pricing

```
PricingRuleEntity / PricingRuleDefinition / PricingRuleCollection
PricingRuleRepository      — findBestRuleForProduct() with date/quantity filtering, priority sort
DynamicPricingCalculator   — stateless; match(ruleType): fixed|percentage|quantity → price
CustomerPricingService     — getPrice(): repository lookup + calculator
QuantityDiscountService    — getQuantityTiers(): all quantity rules for a product+company
```

---

## DAL Conventions

- Every domain has its own `*Repository` wrapper class. It hides `Criteria` construction and provides typed return types (`?CompanyEntity`, `QuoteCollection`, etc.)
- Collections always carry typed generics: `@extends EntityCollection<CompanyEntity>` — this gives PHPStan Level 8 `->first()` returning `?CompanyEntity`, not `?Entity`
- Associations are loaded explicitly and intentionally — never loaded by default
- Admin list endpoints use paginated `Criteria` (page + limit from the listing mixin)
- `@var` annotations are used before `->search()->first()` to satisfy PHPStan where the generic cannot be inferred

---

## Dependency Injection

Each domain has its own sub-XML file imported by the root `services.xml`:

```
services.xml
├── services/company.xml       — CompanyDefinition, EmployeeDefinition, RoleDefinition,
│                                CompanyRepository, CompanyService, PermissionService
├── services/pricing.xml       — PricingRuleDefinition, PricingRuleRepository,
│                                DynamicPricingCalculator, CustomerPricingService,
│                                QuantityDiscountService
├── services/erp.xml           — HttpErpClient → ErpClientInterface alias,
│                                OrderExportService, InventoryImportService, ErpSyncService,
│                                ErpSyncLogService, SyncOrderToErpHandler, ImportInventoryHandler
├── services/subscribers.xml   — OrderPlacedSubscriber, CustomerLoginSubscriber,
│                                ProductWrittenSubscriber
├── services/api.xml           — CompanyController, ErpSyncController, PricingController
└── services/scheduled_tasks.xml — ErpSyncTask+Handler, InventoryUpdateTask+Handler, CleanupTask+Handler
```

All services use constructor injection only. Autowire and autoconfigure are explicitly disabled (`defaults autowire="false" autoconfigure="false"`).

The `ErpClientInterface` is registered as an alias pointing to `HttpErpClient`. To swap the ERP adapter (e.g. SOAP, mock), change one XML line without touching any PHP.

---

## Logging

A dedicated Monolog channel `b2b_erp` is registered via `src/Resources/config/packages/monolog.yaml`. The service ID `monolog.logger.b2b_erp` is injected into:

- `SyncOrderToErpHandler` — logs sync start, success (with duration), failure
- `ImportInventoryHandler` — logs import start, completion (with duration), failure
- `OrderPlacedSubscriber` — logs WARNING when company cannot be resolved for an order

Log levels: INFO for normal operations, WARNING for recoverable issues, ERROR for failures.

---

## Extension Points

- **Custom pricing strategy**: implement a new `ruleType` in `DynamicPricingCalculator::calculate()`
- **Custom ERP adapter**: implement `ErpClientInterface`, change the alias in `services/erp.xml`
- **Additional queue transports**: add to `messenger.yaml`, add routing for new message class

---

## Code Quality

| Tool | Config | Standard |
|---|---|---|
| PHPStan | `phpstan.neon` | Level 8, strict rules, Symfony extension |
| ECS | `ecs.php` | PSR-12 + STRICT + CLEAN_CODE, no debug functions |
| PHPUnit | `phpunit.xml` | Unit + Integration suites, PHPUnit 11 attributes |
