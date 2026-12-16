# REST API and Dashboard Contracts

## Compatibility principles

- Keep the existing `/api` route structure and `auth:sanctum` convention for normal-user
  commerce operations.
- Do not change registration, login, logout, `/api/user`, authentication guards, or authentication
  response structures.
- Keep successful Laravel resource responses under `data`. A single resource response has the
  shape `{"data": {...}}`. Resource collections use `data`; paginated collections also include
  Laravel `links` and `meta`.
- Paginated collections MUST expose `meta.current_page`, `meta.per_page`, `meta.last_page`, and
  `meta.total`. Other Laravel pagination keys may be present.
- Validation failures MUST use HTTP 422 and a JSON object with a human-readable `message` and a
  field-keyed `errors` object whose values are arrays of messages.
- Existing field names and types are part of the client contract. Additive fields are compatible;
  renaming or removing fields or changing their types requires an explicitly versioned migration.

## Resource fields

### Item

`GET /api/items` and `GET /api/items/{item}` return active items only.

| Field | Type | Contract |
|---|---|---|
| `id` | integer | Item identifier |
| `name` | string | Public item name |
| `category` | string | Required plain-text category, 1–100 characters |
| `description` | string | Public item description |
| `price` | integer | Whole MMK amount |
| `image_url` | absolute URL string | Public uploaded image URL, or absolute placeholder URL if absent/unavailable |
| `is_active` | boolean | Always true in public item responses |

`GET /api/items` accepts `page` and `per_page`; `per_page` defaults to 15 and is limited to 1–50.
Items are ordered by name. Its response is a paginated resource collection. An inactive item
requested by ID is not found.

### Order and nested resources

Order list and detail responses contain the following fields. `items` and `payments` are included
for API routes that load the respective relations.

| Field | Type |
|---|---|
| `id`, `user_id` | integer |
| `order_number`, `delivery_name`, `phone`, `address`, `township` | string |
| `subtotal`, `total_amount` | integer MMK amounts |
| `status` | string enum |
| `rejection_reason` | string or null |
| `delivered_at`, `created_at` | ISO-8601 string or null |
| `items` | array of order-item resources |
| `payments` | array of payment resources |

Each order-item resource contains `id`, `item_id`, `item_name`, `category`, `unit_price`, `quantity`,
and `subtotal`. `category` is read from the related item for the existing Orders filters; the
order's item name and unit-price snapshots remain unchanged. Each payment resource contains
`id`, `amount`, `status`, `rejection_reason`,
`reviewed_at`, `payment_method`, and `slip_url`. The slip URL remains protected by owner or
authorized-management access; it does not make the underlying file public.

### Payment method

Payment-method resources contain `id`, `name`, `account_name`, `phone_number`, and `available`. The phone number is the transfer destination. The resource also provides provider and logo information.
The customer API lists active payment methods only.

### Cart

Cart endpoints require the existing `auth:sanctum` normal-user authentication. Every response is
scoped to the authenticated user and uses the existing JSON envelope conventions.

`GET /api/cart` and successful cart mutations return the current cart under `data`, with:

| Field | Type |
|---|---|
| `id` | integer |
| `items` | array of cart-line resources |
| `subtotal` | integer MMK amount recalculated from current item prices |

Each cart-line resource contains `item_id`, `name`, `category`, absolute `image_url`, `is_active`,
integer `unit_price`, positive integer `quantity`, and integer `subtotal`. The server calculates
line and cart totals. Client-provided price/subtotal values are ignored or rejected and never used.

| Method and path | Request | Result |
|---|---|---|
| `GET /api/cart` | none | Current user's cart; creates an empty cart if none exists |
| `POST /api/cart/items` | `item_id`, positive integer `quantity` | Add quantity to the active item; adding an existing item increments its quantity |
| `PATCH /api/cart/items/{item}` | positive integer `quantity` | Set the quantity for the catalog item ID |
| `DELETE /api/cart/items/{item}` | none | Remove the catalog item ID from the current user's cart |
| `DELETE /api/cart` | none | Clear cart items and return the empty current cart |

For item-scoped cart operations, `{item}` is the catalog item's ID. The server resolves its
cart-item row only within the authenticated user's cart; a catalog item not in that cart is not
accessible through the route. Inactive or missing items cannot be added. Quantity must be a
positive integer; zero is not a removal operation. Removing an item uses the explicit DELETE item
endpoint.

### Checkout

`POST /api/checkout` requires `auth:sanctum` and accepts only delivery fields:
`delivery_name`, `phone`, `address`, and `township`. It does not accept a client order total,
item price, or item list. The service reads the authenticated user's cart and current active item
records, calculates line and order totals, and returns HTTP 201 with the created order resource
under `data`. One transaction creates the order and all item snapshots, then clears the cart before
commit. Empty carts, inactive items, invalid delivery details, and persistence failures create no
partial order and leave cart contents unchanged.

## Existing React customer-screen integration

The existing React Shop page requests `GET /api/items` on initial load. It reads each page's item
resources from `data` and follows `links.next` until the complete active catalog is loaded, using
`meta` to validate pagination progress. It does not add page controls to the original Shop UI or
substitute local mock items when the API is empty or unavailable. If any page fails, it shows the
existing retryable error state rather than treating a partial catalog as complete.

The existing Shop item cards map the `name`, `category`, `description`, whole-MMK `price`, and
`image_url` fields into the original product-card design. Its existing category controls and
all-items option remain; category options are derived from all loaded active API items, so category
filters and search continue to cover the full catalog. The original card action adds the selected
item to the authenticated user's persistent API cart. Loading, empty, and retryable error feedback
remain in the existing visual style. If an image fails to load in the browser, the React UI uses
its local fallback image. No React item-detail page or route is added.

The existing Cart screen reads the authenticated cart resource and uses the cart endpoints for
quantity updates, item removal, and clear-cart. It shows current item fields and API-calculated
subtotals without changing the existing cart layout. The existing checkout/payment flow collects
delivery fields and calls the checkout endpoint; after success it continues to the existing order
and KPay payment flow. The Orders screen loads only the authenticated user's orders and maps
server order/item/payment fields into its existing design. These screens must not substitute
localStorage or demo data for API cart/order state.

The Shop and customer-commerce screens use the existing `VITE_API_BASE_URL` setting and
credentialed request convention. The current default `/api` can use the existing Vite development
proxy; cross-origin validation must also exercise an absolute API base URL from the configured
React origin. Cart, checkout, order, and payment behavior use the documented authenticated API
contracts and existing screen designs.

## Existing and feature endpoints

| Method and path | Authentication | Success |
|---|---|---|
| `GET /api/items` | Public | Paginated active item collection |
| `GET /api/items/{item}` | Public | Active item resource; inactive item is not found |
| `GET /api/cart` | Existing `auth:sanctum` | Current user's cart resource |
| `POST /api/cart/items` | Existing `auth:sanctum` | Updated cart resource |
| `PATCH /api/cart/items/{item}` | Existing `auth:sanctum` | Updated cart resource |
| `DELETE /api/cart/items/{item}` | Existing `auth:sanctum` | Updated cart resource |
| `DELETE /api/cart` | Existing `auth:sanctum` | Empty cart resource |
| `POST /api/checkout` | Existing `auth:sanctum` | HTTP 201 and created order resource |
| `GET /api/payment-methods` | Existing `auth:sanctum` | Active payment-method collection |
| `POST /api/orders` | Existing `auth:sanctum` | HTTP 201 and order resource |
| `GET /api/orders` | Existing `auth:sanctum` | Paginated own-order collection |
| `GET /api/orders/{order}` | Existing `auth:sanctum` | Own order resource |
| `POST /api/orders/{order}/cancel` | Existing `auth:sanctum` | Message response |
| `POST /api/orders/{order}/payment` | Existing `auth:sanctum` | HTTP 201 and payment resource |
| `GET /api/orders/{order}/payments/{payment}/slip` | Existing `auth:sanctum` plus ownership/management authorization | Protected slip response |

Order creation accepts active item IDs and positive quantities with delivery name, phone, address,
and township. The server calculates totals and persists item snapshots. Payment submission accepts
the active payment-method ID, exact integer order amount, and validated slip image. Eligible
resubmission creates a new pending attempt and preserves the rejected attempt.
Order cancellation is available only to its owner while the order is `pending_payment` or
`payment_submitted`; rejected orders must use the payment resubmission flow and cannot be cancelled.

The existing `POST /api/orders` contract remains available. The React checkout journey uses
`POST /api/checkout` to create the order from the authenticated user's current server-side cart;
the checkout operation does not accept cart IDs, item prices, or totals from the client.

## Validation and authorization errors

Validation errors use HTTP 422:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field_name": ["A human-readable validation message."]
  }
}
```

Unauthenticated requests retain the existing API authentication response. Authenticated users
cannot access another user's order or slip, and unauthorized management operations remain denied.
The API MUST NOT include server filesystem paths or private slip paths in success or error output.

## React CORS and client configuration

The existing React client uses credentialed browser requests and the existing Sanctum CSRF-cookie
flow. Configure `FRONTEND_URL` to the exact deployed React origin and include its host in
`SANCTUM_STATEFUL_DOMAINS` using the existing configuration. The API CORS response must allow that
origin, required methods and headers, preflight requests, and credentials for `api/*` and
`sanctum/csrf-cookie`. Do not enable wildcard origins with credentials. Configure HTTPS and cookie
domain settings in deployment as required by the existing environment; do not change auth routes,
guards, or behavior. Flutter uses the same JSON API and absolute image URLs; browser CORS does not
apply to its native HTTP client.

The existing React client requires `Accept`, `Content-Type`, and `X-XSRF-TOKEN` request headers for
its JSON and credentialed CSRF flow. Preflight responses must permit these headers along with the
requested method. Item requests follow the same configured base URL and credential convention;
existing login, registration, and authentication requests are not changed.

## Dashboard contracts

All management pages and actions use `auth:management` and their existing permission middleware.
Item pages support searchable, paginated list, detail, create, update, activate, and deactivate
operations only. Payment-method pages support list, detail, create, update, activate, and
deactivate operations only. Neither area exposes delete routes or actions.

The item list, detail, and form preview use the public-disk URL when the stored object exists and
an absolute public placeholder URL when it does not. Payment slips remain private and use their
authorized stream/response route.

| Area | Route group | Permissions |
|---|---|---|
| Items | `/admin/items*` | `items.view`, `items.create`, `items.update`, `items.activate` |
| Orders | `/admin/orders*` | `orders.view`, `orders.filter`, `orders.approve-payment`, `orders.reject-payment`, `orders.update-status` |
| Payment methods | `/admin/payment-methods*` | `payment-methods.view`, `payment-methods.create`, `payment-methods.update`, `payment-methods.activate` |

## Authorization contract

- Normal users cannot call management routes.
- Management accounts cannot replace normal API ownership.
- Users cannot approve/reject payments or change order status directly.
- Item and payment-method management does not expose delete operations.
- Item deactivation and updates preserve order-item snapshots; payment-method changes preserve
  existing payment references.
- Slip viewing requires ownership or authorized management access.
- Blade controls use permission checks, while server-side middleware and policies remain
  authoritative.
