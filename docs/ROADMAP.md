# CoffeeOS Revival Roadmap

CoffeeOS is being revived as a Laravel application with an integrated Svelte 5 and Tailwind CSS frontend. Laravel remains responsible for routing, authentication, validation, business rules, persistence, and server-side security. Svelte provides the interactive application interface and is compiled by Vite.

## Principles

- Preserve working Laravel functionality and existing data structures where practical.
- Keep Svelte as the sole interactive frontend; avoid reintroducing legacy frontend frameworks.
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
- [x] Correct top-product revenue aggregation to use the stored major-unit line totals.
- [x] Return the configured business currency from the analytics API.
- [x] Add a Svelte business-settings form and route the existing Customers navigation to its working legacy module.
- [x] Add feature tests for analytics calculations, currency, settings persistence, invalid reporting ranges, decimal POS prices, stock deduction, and insufficient-stock rollback.
- [x] Convert MySQL product prices to `DECIMAL(12,2)` so fractional prices are preserved; retain legacy whole-unit values and normalize legacy null prices.
- [ ] Verify reporting against reconciled production-like order records and confirm historical currency conventions.
- Exit criteria: analytics and settings behavior is verified against agreed business rules.

**Status:** Core analytics and settings implementation is complete; automated feature coverage has been added. MySQL staging and historical-data reconciliation remain open.

### Phase 9 — Verification and release readiness
- [x] Audit frontend references; remove the unused Vue app, example component, Vite plugin, and dependencies.
- [x] Make the Svelte workspace the authenticated admin dashboard entry point.
- [x] Add CI for frontend builds, Composer validation, PHP syntax, route registration, migrations, and automated tests.
- [x] Replace the Laravel starter README with CoffeeOS setup and deployment guidance.
- [x] Add the declared MIT license file.
- [x] Synchronize the phase branch with the latest `master` history.
- [x] Add feature tests for analytics revenue, currency selection, business settings, and range validation.
- [ ] Pass CI on the stabilized branch head, including the new feature tests.
- [ ] Complete MySQL staging migration and data reconciliation.
- [ ] Upgrade Laravel 9 to Laravel 13 in dedicated follow-up issue [#19](https://github.com/MiWorldorg/coffee-os/issues/19), including dependency compatibility and runtime migration.
- [ ] Verify POS, inventory concurrency, analytics/currency, settings, authorization, CSRF, and browser workflows.
- [ ] Complete accessibility, security, backup/restore, and deployment checks.
- [ ] Prepare release notes and a version tag only after sign-off.
- Exit criteria: CI is green, MySQL staging is verified, critical workflows pass, and production deployment is repeatable.

**Status:** Phase 9 implementation is on `chore/phase-9-release-readiness`. Vue has been removed from the application build; release approval remains blocked on CI and staging verification.

## Current status

- Repository: `MiWorldorg/coffee-os`
- Default branch: `master`
- Phases 1–8: implementation branches and documentation are available; changes remain subject to the stacked pull-request review sequence.
- Phase 9: release-readiness and stabilization implementation is on `chore/phase-9-release-readiness`; PR #18 remains a draft and unmerged.
- Vue application code and dependencies have been removed from the active frontend toolchain.
- Automated verification is being introduced; production readiness is not claimed until CI and MySQL staging checks pass.

See [Phase 1 Audit](PHASE-1-AUDIT.md), [Architecture](ARCHITECTURE.md), and [Phase 9 Release Readiness](PHASE-9-RELEASE-READINESS.md).
