# Phase 6 — Orders and Point of Sale

## Delivered
- Added nullable JSON order-item snapshots to the existing orders table.
- Added an Eloquent array cast for order items.
- Added admin-protected paginated order history, order creation, and status update endpoints.
- Added a Svelte POS catalog, quantity controls, cart totals, and order submission.
- Added a Svelte order history with pagination and pending/completed status controls.
- Connected the POS and order screens to the Laravel endpoints.
- Preserved the existing Blade order routes and controllers.

## API
- `GET /admin/coffeeos-orders` — paginated order history with user and item snapshots.
- `POST /admin/coffeeos-orders` — create an order from product IDs and quantities.
- `PATCH /admin/coffeeos-orders/{order}/status` — set pending/completed status (0/1).

## Data and business-rule notes
The legacy schema stores `total_price` as an integer. The new order API stores totals in minor currency units (decimal product price × 100) and stores item name, unit price, quantity, and line total snapshots in JSON. The UI currently formats amounts as USD to match the existing dashboard preview. Confirm the actual currency and historical amount conventions before production use.

The current legacy status convention is retained: `0` = pending and `1` = completed. This phase does not introduce payment capture or inventory decrement.

## Deferred
- Runtime/build, database migration, and end-to-end verification (intentionally postponed until the project-wide verification phase).
- Receipt printing, refunds, tax/discount rules, inventory decrement, payment processing, and richer status workflows.
