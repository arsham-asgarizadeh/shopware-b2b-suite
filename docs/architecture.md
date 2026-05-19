# Architecture

## Overview

The B2B Suite is structured as a multi-domain Shopware 6 plugin. Each business domain owns its entities, services, repositories, and exceptions. Domains communicate only through events and messages — never via direct cross-domain service injection.

```
src/
├── B2BSuite.php              # Plugin lifecycle
├── Company/                  # Company accounts domain
├── Pricing/                  # Pricing rules domain
├── Erp/                      # ERP integration domain
├── Quote/                    # Quote management domain
├── EventSubscriber/          # Cross-cutting event listeners
├── Api/                      # HTTP API controllers + DTOs
└── Resources/
    ├── config/               # DI + routing configuration
    └── app/administration/   # Vue.js admin modules
```

## Domain Boundaries

```
CustomerLogin → CustomerLoginSubscriber → reads Company domain (one-way)
OrderWritten  → OrderPlacedSubscriber   → dispatches SyncOrderToErpMessage
ProductWritten → ProductWrittenSubscriber → invalidates pricing cache
```

Domains are **not** allowed to inject each other's services directly. Cross-domain communication happens via:
- Symfony events (read-only notifications)
- Symfony Messenger messages (async commands)

## DAL Architecture

Each domain follows the Shopware aggregate pattern:

```
Domain/
├── FooEntity.php            # Hydrated entity with typed properties
├── FooDefinition.php        # Field registry + associations
├── FooCollection.php        # @extends EntityCollection<FooEntity>
├── FooRepository.php        # Typed wrapper, hides Criteria construction
└── Aggregate/
    └── Bar/
        ├── BarEntity.php
        ├── BarDefinition.php
        └── BarCollection.php
```

The `*Repository` wrapper classes:
- Provide type-safe return types (`?FooEntity`, `FooCollection`)
- Encapsulate `Criteria` construction
- Make unit testing trivial (mock at the repository boundary, not the DAL)

## Dependency Injection

Services are registered explicitly in per-domain XML files:

```
src/Resources/config/
├── services.xml              # Root — imports sub-files
├── services/company.xml
├── services/pricing.xml
├── services/erp.xml
├── services/quote.xml
├── services/subscribers.xml
├── services/api.xml
└── services/scheduled_tasks.xml
```

All services use constructor injection. No service locator pattern. Interfaces are aliased in XML so swapping implementations requires only one line change.

## Extension Points

To add a custom pricing strategy:
1. Implement `DynamicPricingCalculator` or extend `PricingRuleEntity`
2. Add a new `rule_type` value to the database migration
3. Add the match arm to `DynamicPricingCalculator::calculate()`

To swap the ERP client implementation:
1. Implement `ErpClientInterface`
2. Change the alias in `services/erp.xml` — all services remain untouched

## PHPStan Level 8

All collections carry `@extends EntityCollection<SpecificEntity>` generics, which means:
- `$collection->first()` returns `?SpecificEntity`, not `?Entity`
- `$collection->get($id)` returns `?SpecificEntity`

This eliminates the need for runtime type assertions in service methods.
