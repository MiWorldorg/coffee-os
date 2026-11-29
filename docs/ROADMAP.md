# CoffeeOS Revival Roadmap

CoffeeOS is being revived as a Laravel application with an integrated Svelte 5 and Tailwind CSS frontend. Laravel remains responsible for routing, authentication, validation, business rules, persistence, and server-side security. Svelte provides the interactive application interface and is compiled by Vite.

## Principles

- Preserve working Laravel functionality and existing data structures where practical.
- Migrate Vue screens incrementally; do not remove Vue until equivalent Svelte screens are verified.
- Keep business rules and authorization on the Laravel server.
- Prefer same-origin Laravel session authentication for the integrated application, subject to an authentication audit.
- Upgrade dependencies in controlled, testable steps.
- Keep the existing default branch stable; develop on feature branches and use pull requests.

## Phases

### Phase 1 — Discovery and stabilization
- Audit Laravel, PHP, Composer dependencies, Node dependencies, Vite, Tailwind, routes, authentication, migrations, models, controllers, frontend entry points, and tests.
- Establish a reproducible local setup and baseline checks.
- Record known risks and migration dependencies.
- Do not make broad dependency upgrades or remove Vue during discovery.
- Exit criteria: a reviewed technical inventory, reproducible baseline, and prioritized remediation list.

### Phase 2 — Integrated Svelte foundation
- [x] Select a Svelte 5 / Vite 5 integration path compatible with the Laravel Vite plugin upgrade.
- [x] Add the Svelte Vite plugin while retaining Vue temporarily for unmigrated screens.
- [x] Configure Tailwind CSS 3.4 to scan Svelte components and remove the unrelated duplicate `tailwind` package from the manifest.
- [x] Add a Blade shell, Svelte entry point, and initial CoffeeOS preview screen.
- [x] Regenerate and commit `package-lock.json` from the updated manifest.
- [x] Add GitHub Actions frontend verification and pass dependency installation plus the production build.
- [ ] Verify the protected preview route and existing Vue pages in a running Laravel environment.
- Exit criteria: a minimal Svelte screen loads through Laravel in development and production builds.

**Status:** Foundation code, synchronized npm lockfile, and successful CI production build are on `feat/phase-2-svelte-foundation`. Laravel runtime/authentication checks remain outstanding.

### Phase 3 — CoffeeOS design system and application shell
- [x] Establish visual palette, typography defaults, surfaces, borders, and responsive behavior.
- [x] Build the navigation shell, café switcher, overview heading, KPI cards, sample chart, product list, orders table, and responsive sidebar.
- [x] Add preview banner, navigation state, order-table filtering, and mobile sidebar toggle.
- [ ] Extract and expand reusable primitives as module migrations progress.
- Exit criteria: a responsive shell that establishes the shared UI direction; further primitives will be extracted during module work.

**Status:** Initial design-system shell is implemented on `feat/phase-3-design-system`. The dashboard is illustrative and intentionally not connected to live business data.

### Phase 4 — Dashboard data
- [x] Add a Laravel-backed dashboard summary endpoint.
- [x] Connect dashboard KPIs to persisted data.
- [ ] Verify dashboard metrics and existing authentication in a running environment.
- Exit criteria: dashboard metrics verified against business records.

### Phase 5 — Product catalog
- [x] Migrate product listing, search, create, update, delete, and image upload to Svelte.
- [ ] Verify product CRUD, storage URLs, and validation in a running environment.
- Exit criteria: product catalog verified against the existing database.

### Phase 6 — POS and order management
- [x] Add POS catalog selection, cart quantities, and server-side order creation.
- [x] Add order item snapshots, order history, pagination, and status updates.
- [ ] Verify order totals, currency conventions, and end-to-end checkout.
- Exit criteria: verified order lifecycle and sales history.

### Phase 7 — Inventory management
- [x] Add product stock quantities and low-stock thresholds.
- [x] Add stock movement history and adjustment workflows.
- [x] Deduct stock atomically during POS checkout and reject insufficient stock.
- [ ] Verify migrations, concurrency behavior, and stock/order reconciliation.
- Exit criteria: inventory movements reconcile with POS orders.

### Phase 8 — Analytics and business settings
- [x] Add order-based analytics for revenue, order count, average order value, units sold, daily/monthly trend, and top products.
- [x] Add persisted business name, currency, timezone, and receipt-footer settings.
- [x] Add protected Laravel APIs and Svelte screens for analytics and settings.
- [ ] Verify reporting against reconciled order records and confirm the currency convention.
- [ ] Migrate remaining Vue screens and remove Vue dependencies only after confirming no remaining references.
- Exit criteria: analytics/settings verified and all remaining Vue entry points inventoried before retirement.

**Status:** Analytics and settings implementation is on `feat/phase-8-analytics-settings`. Vue retirement is intentionally deferred: the legacy Blade application layout still loads `resources/js/app.js`, which mounts Vue, and legacy auth/application views have not yet been migrated or verified. Removing Vue now would risk breaking existing pages.

### Phase 9 — Verification, Vue retirement, and release readiness
- Migrate or retire remaining Vue-dependent legacy screens after a complete usage audit.
- Run migrations, automated tests, production build, authorization checks, accessibility checks, and end-to-end workflows.
- Complete security, performance, backup, deployment, and documentation checks.
- Prepare release notes, demo data, and v1.0.0.
- Exit criteria: Svelte is the sole application frontend, verification passes, and production deployment is repeatable.

### Phase 9 — Release readiness
- Complete security, accessibility, performance, backup, deployment, and documentation checks.
- Prepare release notes, demo data, and v1.0.0.
- Exit criteria: repeatable production deployment and documented release.

## Current status

- Repository: `MiWorldorg/coffee-os`
- Default branch: `master`
- Phase 1: initial audit and architecture documentation committed.
- Phase 2: integrated Svelte/Vite foundation and frontend CI build committed; Laravel runtime verification pending.
- Phase 3: initial responsive design-system shell committed.
- Phase 4: dashboard data integration implemented.
- Phase 5: Svelte product catalog implemented.
- Phase 6: POS and order management implemented.
- Phase 7: inventory management and POS stock deduction implemented on `feat/phase-7-inventory`.
- Phase 8: order-based analytics and persisted business settings implemented on `feat/phase-8-analytics-settings`; Vue retirement remains deferred pending a full legacy-screen migration.
- Verification across the Laravel runtime, database migrations, and end-to-end workflows remains deferred.

See [Phase 1 Audit](PHASE-1-AUDIT.md), [Architecture](ARCHITECTURE.md), and [Phase 7 Inventory](PHASE-7-INVENTORY.md).
