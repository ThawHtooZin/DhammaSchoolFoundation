# Data Model

## Item

**Table**: `items`

| Field | Type | Rules |
|---|---|---|
| id | bigint, PK | generated |
| name | string | required, max 255 |
| category | string | required, max 100; free-form item label |
| description | text | required, max 5000 characters |
| price | unsigned integer | required, positive integer MMK amount |
| image | string, nullable | storage key on the configured public disk; never a raw filesystem path in API or view output |
| is_active | boolean | default true |
| timestamps | timestamps | required |

**Relationships**: Has many order items and cart items.

**Rules**: Public APIs expose active items only. Category is a simple string attribute, not a
separate entity; category tables, CRUD, and routes are out of scope. Existing rows without a
category are backfilled to `Uncategorized`. Management operations are create, view, update,
activate, and deactivate; no delete operation is exposed. Item changes do not modify historical
order-item snapshots. Uploaded images use the existing `public` disk and its browser-accessible
URL. `image_url` is derived at response/render time and is not persisted; if the key is empty or
the object is unavailable, the API and dashboard use an absolute URL to the public placeholder.
Edits without a replacement upload preserve the current storage key.

## Order

**Table**: `orders`

| Field | Type | Rules |
|---|---|---|
| id | bigint, PK | generated |
| user_id | bigint FK | references users |
| order_number | string, unique | server-generated |
| delivery_name | string | required |
| phone | string | required |
| address | text | required |
| township | string | required |
| subtotal | unsigned integer | server-calculated |
| total_amount | unsigned integer | equals subtotal |
| status | string | order status enum |
| rejection_reason | text, nullable | set on rejection |
| delivered_at | timestamp, nullable | set on delivery |
| timestamps | timestamps | required |

**Relationships**: Belongs to User; has many order items and payments.

**Status transitions**:
- `pending_payment` -> `payment_submitted` or `cancelled`
- `payment_submitted` -> `payment_approved`, `payment_rejected`, or `cancelled`
- `payment_rejected` -> `payment_submitted`
- `payment_approved` -> `processing`
- `processing` -> `delivered`

Every other transition is rejected.

## OrderItem

**Table**: `order_items`

| Field | Type | Rules |
|---|---|---|
| id | bigint, PK | generated |
| order_id | bigint FK | references orders |
| item_id | bigint FK | references items |
| item_name | string | snapshot at order creation |
| unit_price | unsigned integer | snapshot at order creation |
| quantity | unsigned integer | positive |
| subtotal | unsigned integer | unit_price * quantity |
| timestamps | timestamps | project convention |

**Relationships**: Belongs to Order and Item.

## Payment

**Table**: `payments`

| Field | Type | Rules |
|---|---|---|
| id | bigint, PK | generated |
| order_id | bigint FK | references orders |
| payment_method_id | bigint FK | references payment_methods |
| amount | unsigned integer | equals order total |
| slip_image | string | private storage path |
| status | string | pending, approved, or rejected |
| reviewed_by | bigint FK, nullable | management account |
| reviewed_at | timestamp, nullable | review time |
| rejection_reason | text, nullable | required when rejected |
| timestamps | timestamps | required |

**Relationships**: Belongs to Order and PaymentMethod; belongs to reviewer ManagementAccount.

**Rules**: At most one payment attempt per order may be pending at a time. A rejected attempt
remains as a separate historical record; resubmission creates a new pending payment row for that
order and never overwrites the rejected row. Approval and rejection require a pending attempt and
authorized management access.

## PaymentMethod

**Table**: `payment_methods`

| Field | Type | Rules |
|---|---|---|
| id | bigint, PK | generated |
| name | string | required |
| account_name | string | required |
| account_number | string | required |
| instructions | text | required |
| is_active | boolean | default true |
| timestamps | timestamps | required |

**Rules**: Public APIs expose active methods only. Management operations are create, view, update,
activate, and deactivate; no delete operation is exposed. Updating or deactivating a method does
not rewrite the payment-method reference or payment history of existing payments.

## Cart

**Table**: `carts`

| Field | Type | Rules |
|---|---|---|
| id | bigint, PK | generated |
| user_id | bigint FK, unique | references one normal user; at most one active cart per user |
| timestamps | timestamps | required |

**Relationships**: Belongs to User; has many cart items.

**Rules**: The cart row is retained as the user's active cart when it is cleared or checked out.
Only authenticated normal users may read or mutate their own cart. Cart totals are derived from
current item prices and quantities and are never trusted from the client.

## CartItem

**Table**: `cart_items`

| Field | Type | Rules |
|---|---|---|
| id | bigint, PK | generated |
| cart_id | bigint FK | references carts |
| item_id | bigint FK | references items |
| quantity | unsigned integer | required positive integer |
| timestamps | timestamps | required |

**Relationships**: Belongs to Cart and Item.

**Rules**: A cart contains at most one row per item (`cart_id`, `item_id` unique). Only active
items may be added. Adding an item already present increases its quantity by the requested amount;
updating quantity replaces the quantity with the requested positive integer. Response fields for
name, category, image URL, active state, unit price, and subtotal are derived from the current related item.
Checkout rejects inactive/missing items and leaves the cart unchanged on failure.

## Foreign Key Summary

- `carts.user_id` -> `users.id` (unique)
- `cart_items.cart_id` -> `carts.id`
- `cart_items.item_id` -> `items.id`
- `orders.user_id` -> `users.id`
- `order_items.order_id` -> `orders.id`
- `order_items.item_id` -> `items.id`
- `payments.order_id` -> `orders.id`
- `payments.payment_method_id` -> `payment_methods.id`
- `payments.reviewed_by` -> `management_accounts.id`
