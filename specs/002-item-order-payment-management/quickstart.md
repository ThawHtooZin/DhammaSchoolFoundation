# Quickstart Validation

## Prerequisites

Run commands from `backend/`.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan db:seed
php artisan storage:link
```

The PHPUnit configuration uses an in-memory SQLite database.

Set `APP_URL` to the Laravel backend origin and `FRONTEND_URL` to the exact React origin. For
cookie-authenticated React requests, include the React host in `SANCTUM_STATEFUL_DOMAINS` and
configure the existing session cookie domain/HTTPS settings for the deployment. Do not change
login, registration, guards, or authentication behavior. `storage:link` exposes only the public
disk; payment slips remain private.

## React integration setup

Use the existing API environment setting and the Vite proxy defaults for ordinary local
development. To validate credentialed CORS directly rather than through the same-origin proxy, set
the frontend API base to the backend origin and configure `FRONTEND_URL` to the exact browser
origin:

```text
Backend: APP_URL=http://127.0.0.1:8001
Backend: FRONTEND_URL=http://127.0.0.1:5173
Frontend: VITE_API_BASE_URL=http://127.0.0.1:8001/api
```

Add the React host and port to `SANCTUM_STATEFUL_DOMAINS` when validating the existing
cookie-authenticated flow. Keep the API base setting in the existing frontend environment
configuration; do not edit the auth client or login/register behavior.

In separate terminals, serve the Laravel backend on port 8001 and run the existing frontend:

```bash
# From backend/
php artisan serve --host=127.0.0.1 --port=8001

# From frontend/
npm run dev -- --host 127.0.0.1
```

Run the frontend's existing quality checks after implementation:

```bash
# From frontend/
npm test
npm run lint
npm run build
```

The frontend adapter checks use Node's built-in test runner and need no added test framework. Use
the browser integration scenarios below against the running backend in addition to those checks.

## Backend automated checks

Run the automated feature checks after migrations:

```bash
php artisan test tests/Feature/Api/ItemApiTest.php \
    tests/Feature/Api/ApiResponseContractTest.php \
    tests/Feature/Api/CommerceCorsTest.php \
    tests/Feature/Admin/ItemManagementTest.php
php artisan test
```

## Validation Scenarios

### Active item API

1. Create one active and one inactive item with required categories.
2. Call `GET /api/items`.
3. Confirm only the active item is returned.
4. Confirm `GET /api/items/{inactive-id}` is not found.
5. Confirm the response has `data`, `links`, and `meta`, including `current_page`, `per_page`,
   `last_page`, and `total`.
6. Confirm each item includes its category and has an absolute `image_url` pointing to the uploaded
   image or placeholder.

### Item category

1. Create an item in the admin dashboard and confirm a category is required.
2. Submit an empty category and a category longer than 100 characters; confirm both are rejected.
3. Edit an item without changing its category and confirm the saved category is preserved.
4. Confirm category appears in the admin list/detail views and public item resource.
5. Confirm existing items without a category are assigned `Uncategorized` during migration.

### Item-image reliability

1. Upload a valid image and confirm its public-disk URL resolves to the image through the web
   server.
2. Open the admin item list, detail, and edit pages and confirm the image preview resolves.
3. Test an item with no image and an item whose stored object is unavailable; confirm the API and
   each admin view use the absolute placeholder URL.
4. Submit an invalid image type or oversized image through the admin form and confirm validation
   errors are shown without replacing or removing the existing image.
5. Edit an item without uploading a replacement and confirm its existing image remains available.

### JSON validation and CORS

1. Submit an invalid commerce request with `Accept: application/json`.
2. Confirm HTTP 422 includes a human-readable `message` and field-keyed `errors`.
3. Send an OPTIONS preflight to an API endpoint with `Origin` set to the configured
   `FRONTEND_URL`, `Access-Control-Request-Method`, and requested headers.
4. Confirm the response allows that exact origin, credentials, the requested method and headers;
   verify a normal credentialed React request still uses the existing Sanctum CSRF-cookie flow.
5. Confirm `/api/login`, `/api/register`, and existing API auth tests remain unchanged and passing.

### Original React Shop integration

1. Create and activate an item through the admin dashboard, then open the existing React `/shop`
   page.
2. Confirm the page requests the configured `GET /api/items` endpoint and displays the newly
   created item's name, category, description, MMK price, and API-provided image URL or fallback
   within the original card design. Confirm no local mock item is displayed.
3. Create enough active items to span multiple API pages. Confirm the Shop follows each response's
   `links.next` and `meta` values until all active items are loaded, without adding pagination
   controls or omitting/duplicating items in the original UI.
4. Confirm the existing category controls and search include items from every API page, filter to
   matching items, and restore all items when the existing all-items option is selected.
5. Confirm the loading state while the request is pending, the empty state when no active items
   exist, and a user-friendly retryable error when the API is unavailable.
6. Confirm an item with no image receives the API placeholder and a browser image-load failure
   switches to the React-local fallback without a broken-image icon or retry loop.
7. Use the existing item-card action and confirm the API-backed item appears in the authenticated
   persistent cart without changing the card design or interaction.
8. Confirm the Shop layout, cards, category controls, search, spacing, styling, and responsive
   behavior match the pre-integration design. Confirm there is no added pagination UI, React
   item-detail page, or route.
9. Deactivate an item and confirm it disappears after a fresh list load.
10. With the absolute API base URL configured, load the React app from the exact `FRONTEND_URL`
   origin and confirm the credentialed item request succeeds with no CORS/preflight errors.
11. Confirm the existing React login/register behavior and all unrelated screens and dashboard
    behavior remain unchanged.

### Persistent cart API and React Cart

1. Authenticate two normal users through the existing authentication flow. Call `GET /api/cart`
   for each and confirm each receives only their own empty cart.
2. Add an active item using `POST /api/cart/items` with an item ID and positive quantity. Confirm
   `data` contains the current item name, category, image URL, unit price, quantity, line subtotal,
   and recalculated cart subtotal.
3. Add the same item again and confirm its existing row quantity increments. Confirm client-sent
   price and subtotal values are not trusted.
4. Update quantity with `PATCH /api/cart/items/{item}`; confirm zero, negative, fractional, and
   non-numeric values return HTTP 422 and do not alter the cart.
5. Confirm inactive/missing items cannot be added. Delete one item, clear the cart, and verify
   `GET /api/cart` returns an empty cart.
6. Reload the existing React Cart screen and confirm server cart contents persist. Update
   quantities, remove an item, and clear the cart; confirm the existing layout is retained and
   loading/empty/error states use its current visual style.
7. As the second user, attempt to access or mutate the first user's cart item. Confirm the request
   is denied and the first user's cart remains unchanged.

### Transactional checkout and existing payment/order flow

1. Add active items to a user's cart and submit `POST /api/checkout` with delivery name, phone,
   address, and township. Do not send prices, totals, cart IDs, or an item list.
2. Confirm HTTP 201 returns the created order resource, with server-calculated total and immutable
   item name/unit-price snapshots, and that cart contents are cleared only after success.
3. Attempt checkout with an empty cart, an inactive item, invalid delivery fields, and a simulated
   persistence failure. Confirm no partial order exists and cart contents remain on failure.
4. In the existing React cart/checkout flow, submit delivery details and verify validation errors
   appear clearly. Confirm successful checkout continues into the existing order/payment flow
   without a new item-detail page or route.
5. Confirm the new order appears in the existing Orders screen for its owner only, with current
   order/item/status data and no mock orders presented as real.
6. Confirm the existing KPay flow shows active payment methods and server order total, accepts a
   valid slip, and allows eligible resubmission after rejection without deleting rejected history.

### Order creation

1. Authenticate a normal user through existing `/api/login`.
2. Call `POST /api/orders` with active item IDs, positive quantities, and delivery details.
3. Confirm totals equal server-calculated item subtotals.
4. Confirm order-item name and unit-price snapshots preserve their creation values.

### Ownership

1. Create an order as user A.
2. Authenticate user B and request user A's order.
3. Confirm access is denied.
4. Confirm user A can cancel only while the order is eligible.

### Payment submission

1. Create an active payment method.
2. Upload a valid slip with the exact order total.
3. Confirm the payment is pending and the order is `payment_submitted`.
4. Reject it with a reason, then resubmit a replacement slip.
5. Confirm the rejected attempt remains unchanged, a new pending attempt exists for the same order,
   no second pending attempt exists, and the order returns to `payment_submitted`.

### Payment review

1. Authenticate a management account with payment-review permissions.
2. Approve or reject a pending payment.
3. Confirm reviewer, review time, and status updates.
4. Move eligible orders to processing and delivered.
5. Confirm invalid transitions are rejected.

### Authorization

1. Give a management account only `items.view`.
2. Confirm item viewing works and item mutations are hidden and denied.
3. Repeat for order and payment-method permissions.

### Regression

```bash
php artisan test
```

Confirm existing login, registration, API authentication, management authentication, normal-user
management, role management, and permission behavior remain passing.

Feature tests cover the API response shapes, pagination, validation errors, configured-origin CORS
preflight, item image URL/fallback behavior, image preservation, order creation and
payment submission/resubmission, ownership, private-slip access, management review, status
transitions, payment-method visibility, and permissions. Run the focused tests and full suite
before delivery. React integration is validated through the live-browser scenarios and the
existing lint/build scripts.
