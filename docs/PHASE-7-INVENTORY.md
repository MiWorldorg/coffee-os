# Phase 7 — Inventory Management

## Delivered in this phase
- Add product stock quantity and per-product low-stock threshold fields.
- Add a stock movement ledger with product/user references, movement type, quantity delta, before/after values, reason, and timestamps.
- Add admin-protected paginated inventory and stock movement endpoints.
- Add stock adjustment operations for received stock, usage/waste, and exact stock-count corrections.
- Reject adjustments that would make stock negative.
- Add a Svelte inventory screen with on-hand totals, low-stock indicators, adjustment form, and recent movement history.
- Integrate POS checkout with inventory: product rows are locked in a database transaction, stock availability is checked on the server, quantities are decremented atomically, and sale movements are recorded alongside order creation.

## API
- `GET /admin/coffeeos-inventory` — paginated stock levels.
- `GET /admin/coffeeos-inventory/movements` — paginated movement history.
- `POST /admin/coffeeos-inventory/{product}/adjust` — receive, use, or set stock count.

Adjustment payload:
```json
{
  "type": "received",
  "quantity": 12,
  "reason": "Supplier delivery"
}
```

Allowed movement types are `received`, `used`, and `adjustment`. POS checkout writes `sale` movements internally.

## Important behavior
- Existing products receive a starting stock quantity of zero when the migration runs. Stock must be received or counted in the Inventory screen before those products can be sold through the new POS checkout.
- The default low-stock threshold is 5 units per product.
- Stock decrements and order creation occur in the same database transaction. If stock is insufficient, neither the order nor its movements are committed.
- This phase tracks product-level stock only. Ingredient recipes, unit conversions, supplier purchasing, and automatic recipe consumption are not included.

## Verification deferred
As requested, runtime/build, migration execution, concurrency, and end-to-end checks remain deferred to the project-wide verification phase. Do not treat this branch as production verified.
