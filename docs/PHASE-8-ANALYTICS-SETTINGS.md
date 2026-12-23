# Phase 8 — Analytics and Business Settings

## Delivered

### Analytics
- Added an authenticated/admin-protected `GET /admin/coffeeos-analytics` endpoint.
- Supports `7d`, `30d`, `90d`, and `12m` reporting windows.
- Calculates revenue, order count, average order value, units sold, daily/monthly revenue series, and top products from the new CoffeeOS order records and their item snapshots.
- Added a Svelte analytics screen with range selection, KPI summaries, revenue trend, and top-product table.

### Business settings
- Added the `coffeeos_settings` table and Eloquent model.
- Added protected `GET /admin/coffeeos-settings` and `PUT /admin/coffeeos-settings` endpoints.
- Added a Svelte settings screen for business name, ISO 4217 currency code, timezone, and receipt footer.
- Saved business name and currency are loaded into the workspace; currency changes affect UI formatting only.

## API notes

- Analytics reads `orders.total_price` as minor currency units and divides by 100, consistent with the current CoffeeOS checkout implementation.
- Top-product revenue is calculated from each order item's stored `line_total` snapshot.
- Revenue currently includes all order statuses. This is intentional for the initial report but should be reviewed against the intended business definition before release.
- Historical rows in the legacy `sales` table are not included; the legacy analytics controller remains separate until migration/reconciliation is planned.
- The settings currency does not convert historical values or change the stored amount representation. Existing order amounts are not rewritten.
- The timezone is persisted as a business preference; it does not yet change the Laravel application's global timezone or database timestamp storage.
- Settings are currently a single workspace-wide row, appropriate for the current single-café model.

## Vue migration decision

Vue dependencies are retained. The legacy Blade application layout still loads `resources/js/app.js`, which mounts Vue, and existing authentication/application views have not been migrated and runtime-verified. Removing Vue in this phase would risk breaking those pages. Vue retirement is moved to the verification/release phase after a full reference audit and screen migration.

## Verification deferred

Per the project workflow, migrations, endpoint behavior, currency reconciliation, authorization, production build, and end-to-end checks have not been run in this phase. Do not treat this branch as production verified.
