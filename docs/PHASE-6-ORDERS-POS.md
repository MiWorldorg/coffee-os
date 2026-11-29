# Phase 6 — Orders and Point of Sale

## Scope
- Add order item snapshots to the existing orders table through a nullable JSON migration.
- Add authenticated/admin JSON endpoints for paginated order history, order creation, and status updates.
- Calculate order totals on the server from current product prices; never trust client-submitted prices.
- Keep existing Blade order routes and controllers available during migration.

## API
- `GET /admin/coffeeos-orders` — paginated order history with user.
- `POST /admin/coffeeos-orders` — create an order from product IDs and quantities.
- `PATCH /admin/coffeeos-orders/{order}/status` — set pending/completed status (0/1).

## Data notes
The legacy schema stores `total_price` as an integer. This implementation stores the total in minor currency units (multiply decimal product price by 100) and stores item name/unit-price/quantity snapshots in JSON. Confirm the application's currency and legacy amount conventions before production use.

## Deferred
- Runtime/build and database migration verification (intentionally postponed).
- Receipt printing, refunds, tax/discount rules, inventory decrement, payment processing, and richer status workflow.
