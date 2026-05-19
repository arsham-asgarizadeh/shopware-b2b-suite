# Admin Extension

## How Shopware Discovers Admin Modules

Shopware scans plugin directories for `src/Resources/app/administration/main.js`. This entry point must import all module registrations. The plugin's `composer.json` `type: shopware-platform-plugin` tells Shopware's build pipeline to include it.

## Module Registration Pattern

Each module follows the same structure:

```javascript
// index.js — registers the module
import './page/my-list';
import './page/my-detail';

const { Module } = Shopware;

Module.register('b2b-company-management', {
    type: 'plugin',
    entity: 'b2b_company',
    routes: {
        list: { component: 'b2b-company-list', path: 'list' },
        detail: { component: 'b2b-company-detail', path: 'detail/:id' },
    },
    navigation: [{
        label: 'b2b-company-management.general.mainMenuItemGeneral',
        path: 'b2b.company.management.list',
        parent: 'sw-customer',
    }],
});
```

## Repository Factory

Use `this.repositoryFactory.create('entity_name')` to get a typed repository. The returned object uses Shopware's DAL over the Admin API (`/api/search/entity_name`).

```javascript
const repo = this.repositoryFactory.create('b2b_company');
const criteria = new Criteria();
criteria.addAssociation('employees');

const companies = await repo.search(criteria, Shopware.Context.api);
```

## Snippets / Translations

Snippet files live at:
```
src/Resources/snippet/
├── en_GB/b2b.en_GB.json
└── de_DE/b2b.de_DE.json
```

Shopware merges these into the global snippet tree. Use `this.$tc('key')` in templates and `this.$tc('key')` in JavaScript (same as Shopware's own components).

## Modules in This Plugin

| Module | Navigation parent | Purpose |
|---|---|---|
| `b2b-company-management` | Customers | Company list + detail with employee grid |
| `b2b-pricing-management` | Catalogue | Pricing rule list with filter by type |
| `b2b-erp-sync-overview` | Orders | ERP health status + sync log + manual trigger |
| `b2b-queue-monitor` | Settings | Scheduled task status + interval display |

## Building Administration Assets

In a full Shopware project, after installing the plugin:

```bash
# Development (watch mode)
./bin/build-administration.sh

# Or via Shopware CLI
php bin/console bundle:dump
npm run --prefix vendor/shopware/administration/Resources/app/administration build
```

For development iteration, Shopware's hot-reload server works with plugin modules automatically.
