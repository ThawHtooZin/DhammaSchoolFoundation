# Feature Specification: Item, Order, and Payment Management

**Feature Branch**: `002-item-order-payment-management`

**Created**: 2026-12-03

**Status**: Draft

**Input**: Extend the existing item, order, payment, and payment-method feature into a complete
ecommerce flow with authenticated persistent carts and checkout. Connect the Laravel API to the
existing React Shop, Cart, payment/checkout, and Orders screens while preserving their original
designs, interactions, and authentication conventions. Do not add a new item-detail page or
redesign the frontend.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Browse and Purchase Items (Priority: P1)

A normal user browses active sale items in the original Shop, adds items to a persistent cart,
reviews the server-calculated cart, provides delivery details at checkout, creates an order, and
continues to the existing KPay payment flow.

**Why this priority**: This is the primary end-to-end customer flow and delivers the core
business value of the feature.

**Independent Test**: An authenticated user can browse active items in the original Shop, add and
update cart items, load the same cart after a page reload, check out with delivery details, and
reach the existing payment flow. Verify prices and totals are server-derived, order snapshots are
created, and the cart is cleared only after checkout succeeds.

**Acceptance Scenarios**:

1. **Given** active items exist, **When** an existing client requests the item list or an item,
   **Then** only active items are returned in the documented response structure with current public
   details and a usable image URL or fallback placeholder.
2. **Given** an authenticated user adds an active item, **When** the item is added or its quantity
    is changed, **Then** only positive integer quantities are accepted and the cart shows current
    item name, category, image, database price, quantity, and recalculated subtotal.
3. **Given** the user has items in the cart, **When** the user reloads the page or accesses the cart
    again, **Then** the same user's cart contents remain available and no other user's cart is
    disclosed.
4. **Given** a user attempts to add an inactive item or alter submitted price data, **When** the
    cart request is processed, **Then** the inactive item is rejected and all displayed prices and
    totals are derived from current database values.
5. **Given** an authenticated user has a non-empty cart, **When** the user checks out with delivery
    name, phone, address, and township, **Then** the system creates an order and its item snapshots
    atomically, recalculates the total, clears the cart only after successful creation, and continues
    to the existing order/payment flow.
6. **Given** a cart is empty or contains an item that has become inactive, **When** checkout is
    submitted, **Then** no order is created and the cart is not cleared.
7. **Given** an order in an eligible payment state, **When** the user submits a valid KPay slip,
    **Then** the payment is stored and the order changes to `payment_submitted`.
8. **Given** a rejected payment, **When** the user submits a replacement slip, **Then** the
    rejected attempt remains unchanged, a new pending attempt is created for the same order, and
    the order returns to `payment_submitted`.
9. **Given** an existing client sends an invalid commerce request or requests a paginated
   collection, **When** the API responds, **Then** validation errors and pagination metadata use
   the documented JSON structures.
10. **Given** active items exist, **When** a user opens the original React Shop page, **Then** the
   page fetches the active item collection on load and renders each item's name, category,
   description, MMK price, and usable image in the original product-card design rather than local
   mock items.
11. **Given** the active item collection is empty, loading, or unavailable, **When** the user opens or
   reloads the Shop page, **Then** the page shows the matching loading, empty, or user-friendly
   error state and allows retry after an error.
12. **Given** the item collection has multiple pages, **When** the Shop loads, **Then** the client
    follows the API pagination contract internally so the existing category and search controls
    cover the complete active catalog without adding pagination UI.
13. **Given** active items have one or more categories, **When** a user selects an existing category
   filter, **Then** only active items in that category appear; selecting the existing all-items
   option restores the full active collection and category labels remain in the original style.
14. **Given** the Shop page is integrated with the item and cart APIs, **When** a user browses the
     Shop, **Then** the original Shop layout, cards, category controls, spacing, responsive behavior,
     and visual styling remain, and no item-detail page or route is added.
15. **Given** an item image fails to load, **When** it is displayed in Shop or Cart, **Then** a
     usable fallback image is shown without a broken-image icon.
16. **Given** an authenticated user selects the original product-card action, **When** the cart
     operation succeeds, **Then** the item is added to that user's persistent cart without changing
     the existing card layout or adding new item-detail navigation.
17. **Given** the API cart is cleared, updated, or unavailable, **When** the existing Cart screen
     loads, **Then** it shows the matching empty, updated, or retryable error state in its existing
     visual style and does not present mock cart contents as real data.
18. **Given** an order has been created, **When** the existing Orders screen loads, **Then** it
     shows only the authenticated user's real orders and their API-provided item snapshots/statuses
     using its existing design.
19. **Given** checkout succeeds, **When** the user continues to payment, **Then** active payment
     methods, the server-calculated order total, slip upload, and eligible rejected-payment
     resubmission are available in the existing payment flow.
---

### User Story 2 - Track and Manage a User's Orders (Priority: P1)

A normal user views only their own order history and order details, cancels an eligible order
before payment approval, and understands why a payment was rejected.

**Why this priority**: Users need reliable ownership isolation and a clear view of order progress
after purchase.

**Independent Test**: An authenticated user can list and open only their own orders, cancel only
eligible orders, and receive a clear rejection reason for rejected payments.

**Acceptance Scenarios**:

1. **Given** a user has multiple orders, **When** the user opens order history, **Then** only that
   user's orders are shown.
2. **Given** a user attempts to open another user's order, **When** the request is authorized,
   **Then** access is denied.
3. **Given** an own order that has not been approved, **When** the user cancels it, **Then** the
   order changes to `cancelled` and no later status transition is permitted as part of the normal
   approval flow.
4. **Given** an own rejected payment, **When** the user views the order, **Then** the rejection
   reason is visible and the user is offered an eligible resubmission flow.

---

### User Story 3 - Review Payments and Update Orders (Priority: P1)

An authorized management account reviews submitted payments, views authorized slip images,
approves or rejects payments with a reason, and advances eligible orders through processing and
delivery.

**Why this priority**: Management review is required to convert submitted payments into fulfilled
orders while preserving an auditable decision record.

**Independent Test**: A management account with payment and order permissions can filter orders,
open an order, view its slip, approve or reject the payment, and mark eligible orders as
processing or delivered.

**Acceptance Scenarios**:

1. **Given** an authorized management account with order viewing access, **When** it opens the
   order list, **Then** it can filter by status and search by order number or user information.
2. **Given** a payment with `pending` review status, **When** an authorized reviewer approves it,
   **Then** the payment is approved, the order becomes `payment_approved`, and the reviewer and
   review time are recorded.
3. **Given** a payment with `pending` review status, **When** an authorized reviewer rejects it,
   **Then** a required rejection reason is stored, the payment is rejected, and the order becomes
   `payment_rejected`.
4. **Given** an approved order, **When** an authorized account marks it as processing, **Then** the
   status becomes `processing`; an eligible processing order may later become `delivered`.
5. **Given** an unauthorized management account or normal user, **When** it requests a management
   review action or slip, **Then** the request is denied.

---

### User Story 4 - Manage Sale Items (Priority: P2)

An authorized management account creates, views, searches, edits, activates, and deactivates sale
items through the dashboard while public users see only active items.

**Why this priority**: Staff need to maintain the catalog used by the order workflow.

**Independent Test**: A management account with item permissions can create, view, update,
activate, and deactivate items, while inactive items remain outside the public item API.

**Acceptance Scenarios**:

1. **Given** an authorized management account, **When** it creates or edits an item, **Then**
   required item fields including category are validated and one optional image is handled safely.
2. **Given** an existing item is edited without changing its category, **When** the update is
   saved, **Then** its category remains unchanged.
3. **Given** an active item, **When** an authorized account deactivates it, **Then** it disappears
   from public item availability without changing existing order history.
4. Item management provides create, view, update, activate, and deactivate operations only; no
   delete operation is exposed.
5. **Given** an unauthorized management account, **When** it requests item management actions,
   **Then** server-side authorization denies the request.
6. **Given** an item image is available, absent, or unavailable in storage, **When** an authorized
   management account opens the item list or detail page, **Then** a valid image or fallback
   placeholder is displayed without a broken image.
7. **Given** an item already has an image, **When** an authorized account edits the item without
   uploading a replacement, **Then** the existing image remains available.
8. **Given** an authorized account creates or activates an item in the dashboard, **When** a user
   opens or refreshes the React Shop page, **Then** the active item appears through the real API
   with its category and other card fields, without a frontend mock-data change.

---

### User Story 5 - Manage Payment Methods (Priority: P2)

An authorized management account maintains the KPay payment details shown to users, including
account name, account number, instructions, and active state.

**Why this priority**: Users need current, authorized transfer instructions without changing
external payment integrations.

**Independent Test**: An authorized management account can create, edit, and activate or
deactivate payment methods, and customers see only active methods.

**Acceptance Scenarios**:

1. **Given** active and inactive payment methods exist, **When** a user requests payment details,
   **Then** only active methods are returned.
2. **Given** an authorized management account, **When** it creates or updates a payment method,
   **Then** required detail fields are validated and the result is visible as configured.
3. Payment-method management provides create, view, update, activate, and deactivate operations
   only; no delete operation is exposed.

### Edge Cases

- An item is renamed or deactivated after an order is created; the order retains the original item
  name and unit price.
- An order contains a mixture of active and inactive items; the creation request is rejected
  because every item must be active.
- A payment slip upload has an unsupported type, exceeds the accepted size limit, or is missing;
  the request is rejected without creating or changing a payment state.
- A normal user attempts to approve a payment, reject a payment, change an order status, or view
  another user's slip; the request is denied.
- A reviewer attempts to approve or reject a payment that is not pending or to approve a payment
  whose amount differs from the order total; the operation is rejected.
- A management account lacks one of the required module permissions; navigation and action controls
  are hidden and direct route access is denied.
- A rejected payment can be replaced once eligible, while the prior rejection and reason remain
  useful payment history.
- A user has no cart yet; the cart API creates exactly one active cart for that authenticated user.
- Two requests add the same item concurrently; the cart retains a single cart-item row and the
  quantity reflects both accepted additions.
- A cart item is deactivated or its price changes after it is added; checkout rejects inactive
  items and recalculates prices from current database values.
- A user sends a zero, negative, fractional, or non-numeric cart quantity; the request is rejected
  without corrupting the existing cart.
- Checkout is attempted with an empty cart or with an order-creation failure; no order is partially
  persisted and the cart remains available.
- A checkout succeeds but a subsequent payment-slip upload fails; the created order remains
  available for later payment submission and the cart is not recreated or charged twice.
- A normal user attempts to read, modify, or clear another user's cart; the request is denied.
- A user submits client-calculated prices or totals that differ from current item prices; the
  server ignores them and returns recalculated values.
- A user attempts to cancel an order after payment approval, processing, delivery, rejection, or
  cancellation; the cancellation is rejected unless the order is still eligible.
- Invalid status transitions, such as delivered to processing or payment-rejected to processing,
  are rejected.
- An item has no image or its stored image is unavailable; API responses and dashboard pages show
  a usable placeholder rather than a raw path or broken image.
- A React request originates from a configured frontend origin and requires a CORS preflight; the
  required API methods and headers are allowed without changing existing authentication behavior.
- The React item-list API request is slow, fails, or returns an empty page; the user sees the
  corresponding loading, empty, or retryable error state.
- An item image URL returns an image error after the API response; the React list displays its
  fallback image without repeatedly retrying the failed URL.
- The React item-list API request is slow, fails, or returns an empty page; the user sees the
  corresponding loading, empty, or retryable error state.
- A requested image upload has an unsupported type or exceeds its size limit; it is rejected and
  any existing item image is preserved.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: System MUST preserve existing normal-user authentication and registration behavior
  and the existing API authentication mechanism.
- **FR-002**: System MUST preserve separate management-account authentication and dashboard guard
  behavior and must not assign dashboard roles or permissions to normal users.
- **FR-003**: System MUST create sale items with name, required category, description, price in
  whole MMK units, optional single image, active state, and timestamps. Category MUST be a simple
  string from 1 to 100 characters.
- **FR-004**: System MUST expose only active items through public/authenticated item browsing.
- **FR-005**: Management accounts MUST be able to create, view, search, edit, activate, and
  deactivate items according to assigned permissions. Create and edit forms MUST require category
  and preserve the saved category when it is not changed.
- **FR-006**: Item management MUST expose only create, view, update, activate, and deactivate
  operations; it MUST NOT expose a delete operation. Deactivation and updates MUST preserve
  referenced order history.
- **FR-007**: System MUST create an order belonging to exactly one normal user with a unique order
  number, delivery name, phone, address, township, subtotal, total amount, status, optional
  rejection reason, optional delivered timestamp, and timestamps.
- **FR-008**: System MUST store MMK amounts as integers and require the order total amount to equal
  the server-calculated order-item subtotal.
- **FR-009**: System MUST create orders initially in `pending_payment` status and reject invalid or
  arbitrary status transitions.
- **FR-010**: System MUST allow a normal user to create only orders for themselves, view only their
  own orders, and cancel only eligible own orders.
- **FR-011**: Management accounts MUST be able to view, search, and filter orders according to
  assigned permissions.
- **FR-012**: System MUST create order items containing order and item references, item-name and
  unit-price snapshots, quantity, line subtotal, and required timestamps.
- **FR-013**: System MUST calculate each line subtotal as unit price multiplied by quantity and
  calculate the order total only from server-side item prices and submitted quantities.
- **FR-014**: System MUST require at least one order item and positive integer quantities and MUST
  reject inactive items during order creation.
- **FR-015**: System MUST preserve order-item snapshots so later item renaming, deactivation, or
  price changes do not alter order history.
- **FR-016**: System MUST allow only one current pending payment attempt per order and preserve
  prior payment attempts as separate records when a payment is rejected and resubmitted.
- **FR-017**: System MUST store payment information including order, payment method, amount,
  uploaded slip, payment status, optional reviewer, review timestamp, and optional rejection
  reason.
- **FR-018**: Payment status MUST be consistently represented as `pending`, `approved`, or
  `rejected`.
- **FR-019**: Payment amount MUST equal the related order total.
- **FR-020**: System MUST store uploaded KPay slips in private application-controlled storage and
  must not expose private file paths directly.
- **FR-021**: System MUST validate uploaded slip file type and size and MUST allow only the
  authenticated owner or authorized management accounts to view the slip.
- **FR-022**: Only authorized management accounts MUST approve or reject payments and normal users
  MUST NOT change payment status or order status directly.
- **FR-023**: Payment approval MUST require a pending valid payment, record the reviewer and review
  timestamp, and change the related order status to `payment_approved`.
- **FR-024**: Payment rejection MUST require a rejection reason, record the reviewer and review
  timestamp, and change the related order status to `payment_rejected`.
- **FR-025**: A rejected payment MAY be resubmitted with a new valid slip by creating a new pending
  payment attempt for the same order without overwriting or deleting the rejected attempt. No
  second current pending attempt may exist for that order.
- **FR-026**: System MUST allow approved orders to transition to `processing`, and processing
  orders to transition to `delivered` only after authorization.
- **FR-027**: System MUST prevent users from canceling approved, processing, delivered, rejected,
  or already cancelled orders and MUST permit cancellation only before payment approval.
- **FR-028**: Management staff MUST be able to manage payment methods containing name, account
  name, account number, instructions, and active state.
- **FR-029**: Users MUST see only active payment methods during the payment process.
- **FR-030**: Payment-method management MUST expose only create, view, update, activate, and
  deactivate operations; it MUST NOT expose a delete operation. Existing payment references MUST
  remain intact when a payment method is deactivated or updated.
- **FR-031**: System MUST provide API operations for active item listing and viewing, own-order
  creation and viewing, own-order cancellation, slip upload and resubmission, and active payment
  methods.
- **FR-032**: System MUST keep existing public login, registration, and API authentication endpoints
  unchanged and MUST not introduce authentication for normal users that replaces existing behavior.
- **FR-033**: Management dashboard routes MUST use the management guard and required permission
  middleware for all viewing and mutating operations.
- **FR-034**: Dashboard navigation, buttons, and actions MUST be hidden when the signed-in
  management account lacks the corresponding permission, while server-side enforcement remains
  mandatory.
- **FR-035**: New permission capabilities MUST be added to the predefined application permission
  catalog and synchronized from code or seeders, using stable technical keys and friendly dashboard
  labels.
- **FR-036**: The dashboard permissions for this feature MUST include item view/create/update/
  activate, order view/filter/payment review/status update, and payment-method view/create/update/
  activate capabilities.
- **FR-037**: System MUST provide paginated item and order lists, item-name search, order-status
  filtering, and practical order-number or user search.
- **FR-038**: The item dashboard MUST show item category, image, price, and active state and provide
  create, edit, and activate/deactivate operations. Item forms MUST require category. Item list and
  detail pages MUST show a usable image or fallback placeholder rather than a broken image or raw
  filesystem path.
- **FR-039**: The order dashboard MUST show order number, user, total, payment status, order status,
  created date, delivery details, item snapshots, payment details, slip access, and eligible review
  and status actions.
- **FR-040**: The payment-method dashboard MUST list, create, view, update, activate, and deactivate
  payment methods and MUST NOT expose a delete operation.
- **FR-041**: System MUST use transactions for order creation with order items and for payment
  review operations where applicable.
- **FR-042**: System MUST validate required item categories as strings of at most 100 characters,
  delivery name, phone, address, township, item quantities, integer MMK amounts, payment data, and
  uploaded image file type and size.
- **FR-043**: System MUST use server-side ownership checks and management authorization to prevent
  cross-user access and unauthorized review or status changes.
- **FR-044**: The feature MUST provide customer carts through the existing React Shop and Cart
  experience and authenticated backend APIs; it MUST NOT add cart management to the admin
  dashboard. The feature MUST NOT introduce Activity Log or activity-logging functionality,
  inventory or stock tracking, variants,
  multiple item images, discounts, coupons, taxes, delivery fees, automated or AI-based payment
  approval, OCR, fraud detection, external payment integrations, refunds, partial payments, or
  subscription payments. The React integration MUST preserve the existing Shop, Cart, payment,
  and Orders designs and must not add an item-detail page or route, generic API-table UI, or
  unrelated screen changes. Flutter UI and unrelated React screens MUST remain unchanged.
- **FR-045**: Commerce API resource responses MUST use stable, documented JSON structures. A
  successful resource response MUST provide the resource under `data`; a paginated collection
  MUST provide `data`, `links`, and `meta`, with `current_page`, `per_page`, `last_page`, and
  `total` pagination values. Validation failures MUST return HTTP 422 with a human-readable
  `message` and field-keyed `errors`. Existing authentication endpoints retain their current
  response structures.
- **FR-046**: The active item list and active item detail API operations MUST return current public
  item fields, including category and a valid absolute, browser-usable `image_url`; inactive items
  MUST remain unavailable.
- **FR-047**: CORS configuration MUST allow the configured existing React frontend origin to
  perform the required API requests, methods, headers, preflight requests, and existing
  authentication credential behavior. CORS configuration MUST NOT change existing login,
  registration, or API authentication behavior.
- **FR-048**: System MUST store uploaded item images on the configured Laravel storage disk and
  provide a valid absolute browser-accessible image URL or authorized image route in API and
  dashboard output. It MUST NOT expose a raw private filesystem path.
- **FR-049**: When an item has no image or its stored image is unavailable, the public item API
  response and admin item list/detail pages MUST use a valid fallback placeholder and MUST NOT
  render a broken image.
- **FR-050**: System MUST validate item image type and size, support only one image per item, and
  preserve the existing image when an item is edited without a replacement upload.
- **FR-051**: The existing React Shop screen MUST fetch active items from the existing Laravel item
  API when the page loads or reloads. It MUST NOT display local mock item records as catalog
  results or use mock data as a success-shaped fallback when the API fails.
- **FR-052**: The existing Shop cards MUST display each returned item's name, category, description,
  integer-MMK price, and image in the original card layout. If the returned image cannot be loaded
  by the browser, the page MUST display a usable fallback image.
- **FR-053**: The existing Shop screen MUST show distinct loading, no-active-items, and
  user-friendly API-error states in its established visual style; API errors MUST provide a retry
  action.
- **FR-054**: The existing Shop screen MUST read items from the documented `data` envelope and
  honor the documented pagination links and metadata without exposing the API response structure
  directly in the UI.
- **FR-055**: The existing Shop category labels, filter controls, spacing, styles, responsive
  behavior, and card actions MUST remain unchanged. Category filter options MUST be populated from
  the active API items while retaining the existing all-items option; selecting a category MUST
  show only matching API items.
- **FR-056**: The existing Shop item-card action MUST add the selected active API item and quantity
  to the authenticated user's persistent cart while preserving the original card design and
  interaction. Cart contents MUST be loaded from and persisted by the API, not treated as
  localStorage/mock cart state.
- **FR-057**: The Shop integration MUST preserve the existing `VITE_API_BASE_URL`, credentialed
  request, authentication, and configured-CORS conventions without changing login, registration,
  logout, or API authentication behavior.
- **FR-058**: An active item created or activated through the existing admin dashboard MUST appear
  in the original React Shop design with its category and other item fields through the live API
  after a fresh load. Deactivated items MUST disappear from the Shop list.
- **FR-059**: The React integration MUST NOT add an item-detail page or route and MUST NOT change
  unrelated React screens.
- **FR-060**: Category MUST remain a simple item attribute. The feature MUST NOT add category
  tables, category CRUD, category routes, or a separate category-management system.
- **FR-061**: System MUST provide one persistent active cart per authenticated normal user and MUST
  prevent access to another user's cart.
- **FR-062**: Cart operations MUST allow adding active items, viewing the cart, updating positive
  integer quantities, removing one item, and clearing the cart. Adding an inactive or missing item
  MUST be rejected.
- **FR-063**: Cart line items MUST expose the current item name, category, usable `image_url`,
  integer-MMK unit price, quantity, and recalculated line subtotal. Cart subtotal MUST be
  recalculated from current database prices; submitted frontend prices and totals MUST NOT be
  trusted.
- **FR-064**: The authenticated cart API MUST support `GET /api/cart`, `POST /api/cart/items`,
  `PATCH /api/cart/items/{item}`, `DELETE /api/cart/items/{item}`, and `DELETE /api/cart`, using the
  existing normal-user API authentication convention and documented JSON response/error envelopes.
- **FR-065**: System MUST provide authenticated `POST /api/checkout`. It MUST reject an empty cart,
  validate current item activity, collect delivery name, phone, address, and township, recalculate
  totals using current database prices, and create the order and all order-item snapshots in one
  database transaction.
- **FR-066**: Checkout MUST clear the user's cart only after order and item snapshots have been
  created successfully, within the same transaction so they commit atomically. Any validation or
  persistence failure MUST leave the cart intact and MUST NOT leave a partial order.
- **FR-067**: The existing React Cart screen MUST fetch and mutate the authenticated API cart,
  display current item name/category/image/price/quantity/subtotal and server cart total, and
  preserve its existing layout and interaction style. It MUST show empty, loading, and
  user-friendly error/retry states without substituting mock contents.
- **FR-068**: The existing React checkout/payment flow MUST collect delivery name, phone, address,
  and township, submit checkout without client-supplied prices/totals, and show validation errors
  clearly. After successful checkout it MUST continue to the existing order/payment flow using the
  returned order.
- **FR-069**: The existing React Orders screen MUST load the authenticated user's orders from the
  API, map server order/item/payment fields to the existing UI shape, and retain its existing
  visual design and filters. It MUST NOT display local demo/mock orders as real orders.
- **FR-070**: Successful checkout MUST make the new order visible in the existing Orders screen
  and available to the existing KPay payment flow; active payment methods, order total, slip upload,
  and rejected-attempt resubmission MUST continue to use existing payment behavior.
- **FR-071**: The React Shop, Cart, checkout/payment, and Orders screens MUST use the existing
  frontend API base URL, credentialed request, CORS, and authentication conventions. Existing
  login, registration, logout, API authentication, dashboard behavior, and unrelated screens MUST
  remain unchanged.

### Key Entities *(include if feature involves data)*

- **Item**: A simple sale product with name, required category string, description, integer MMK
  price, optional image, active state, and timestamps.
- **Order**: A single user's purchase request with delivery details, server-calculated totals,
  order status, unique order number, and fulfillment timestamps.
- **Order Item**: A snapshot of an item's name and price at order creation, associated with an
  order and quantity.
- **Payment**: A KPay slip submission for one order, including amount, status, review metadata, and
  replacement history where supported.
- **Payment Method**: A dashboard-managed transfer account detail shown to users, including name,
  account name and number, instructions, and active state.
- **Cart**: The authenticated normal user's one active persistent selection of sale items and
  positive quantities, with totals derived from current item data.
- **Cart Item**: A cart's reference to one item and quantity; current item name, category, image,
  price, and subtotal are presented from current item data rather than trusted client snapshots.
- **Normal User**: The existing normal account type that creates and owns orders.
- **Management Account**: A separate dashboard account authorized through management guard,
  roles, and permissions.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 95% of first-time test users can create a valid order and submit a payment slip
  without assistance in a timed usability test.
- **SC-002**: 100% of order creation tests confirm that totals equal server-calculated item
  subtotals and that no submitted frontend total is trusted.
- **SC-003**: 100% of tested cross-user order and slip access attempts are denied.
- **SC-004**: 100% of payment approvals and rejections are recorded with reviewer and review time,
  and 100% of rejections include a reason.
- **SC-005**: 100% of invalid status transitions and invalid payment-review attempts are rejected
  by server-side domain rules.
- **SC-006**: 100% of active-item API tests return only active items, and 100% of inactive,
  renamed, or changed-price item cases preserve the existing order history.
- **SC-007**: Unauthorized dashboard routes and actions are denied in 100% of tested
  permission-negative cases.
- **SC-008**: Authorized management test users can search and filter order lists and complete
  review or status actions in under 2 minutes per order.
- **SC-009**: Invalid payment uploads are rejected in 100% of tested unsupported-type, oversized,
  missing-file, or invalid-data cases.
- **SC-010**: Existing public login, registration, API authentication, and management-account
  authentication pass all pre-existing compatibility tests unchanged.
- **SC-011**: React Shop users see documented API fields and usable image URLs
  without relying on undocumented response shapes or constructing URLs from storage paths.
- **SC-012**: Every tested paginated API collection provides the documented pagination metadata,
  and every tested validation failure provides the documented message and field-level errors.
- **SC-013**: Requests from each configured React frontend origin can complete required CORS
  preflight and API calls while existing authentication compatibility tests continue to pass.
- **SC-014**: For items with an available image, no image, or an unavailable stored image, tests
  confirm the API, admin pages, and React item list display a valid image or fallback
  without a broken image.
- **SC-015**: 100% of active items created or activated in the admin dashboard appear in the
  original React Shop cards with the API-provided name, category, description, price, and image or
  fallback after a fresh load; deactivated items do not appear.
- **SC-016**: The existing React Shop category filter returns only items matching the selected
  category and returns all active items when the all-items option is selected.
- **SC-017**: The original Shop layout, card structure, visual styling, responsive behavior, and
  existing item-card action remain unchanged while all displayed catalog items originate from the
  live API.
- **SC-018**: The React Shop screen correctly displays loading, empty, API-error, retry, full
  multi-page catalog loading, and image-fallback states without adding pagination UI.
- **SC-019**: No new React item-detail page or route, Activity Log, or unrelated React screen change
  is present.
- **SC-020**: Existing React login/register behavior, existing API authentication, dashboard
  behavior, and unrelated React screens remain unchanged in compatibility validation.
- **SC-021**: 100% of tested authenticated users can add, view, update, remove, and clear their own
  persistent cart; no tested user can read or mutate another user's cart.
- **SC-022**: 100% of tested invalid, zero, negative, or fractional cart quantities and inactive
  item additions are rejected without corrupting existing cart contents.
- **SC-023**: 100% of tested cart line prices, subtotals, and cart totals match current server item
  prices and quantities regardless of submitted client price or total values.
- **SC-024**: 100% of successful checkout tests atomically commit one order, matching item
  snapshots, the server-calculated total, and an emptied cart.
- **SC-025**: 100% of empty-cart, inactive-item, validation, and persistence-failure checkout tests
  create no partial order and preserve the cart.
- **SC-026**: 100% of successful checkout orders appear in the existing Orders screen and can
  continue through the existing active-method and KPay slip flow.
- **SC-027**: The existing Cart, checkout/payment, Orders, and Shop layouts and interactions remain
  visually consistent with their pre-integration designs while rendering real API-backed data.
- **SC-028**: Cart, checkout, and order screens show clear loading, empty, validation/error, retry,
  and success outcomes without presenting mock data as real customer state.

## Assumptions

- The existing project database and authentication architecture are retained.
- Standard integer-MMK amounts, positive quantities, and whole-unit prices are sufficient for first
  delivery.
- A private application storage location is used for uploaded slip images, with authorized
  download or viewing routes.
- One active payment record is maintained per order; rejected payments may be replaced by a new
  payment attempt while preserving prior history.
- Payment uploads accept common image file formats with an application-defined maximum size.
- The existing React Shop route is the only React item screen changed by this feature; no new
  frontend item-detail route or page is added.
- Category is free-form text from 1 to 100 characters, and existing items without a value are
  assigned `Uncategorized` during migration so the required constraint can be applied.
- React category options are derived from returned active item categories while preserving the
  existing all-items option, labels, controls, and styles.
- The existing Shop card action, Cart screen, payment screen, and Orders screen are the UI source
  of truth. Their existing structures and styles are retained while cart, checkout, and order data
  move to the authenticated API; delivery collection is a step in the existing Cart/checkout/
  payment flow rather than a new standalone page or route, and no new visual design is introduced.
- Cart persistence is available to authenticated normal users through the existing API
  authentication convention. A guest must authenticate using the existing flow before accessing
  the persistent cart or checking out; authentication behavior is not modified.
- A single cart row represents the user's active cart; removing all cart items or successfully
  checking out leaves an empty active cart available for later use.
- Adding an item already in the cart increases its quantity by the requested positive integer;
  quantity updates set the requested positive integer. Clearing cart items does not delete the
  user's cart record.
- A checkout creates the order from the server's current item prices and active status, then
  returns the created order for the existing payment and order-history flow.
- The frontend workspace currently contains no Flutter source; Flutter UI is out of scope for this
  delivery.
- The existing frontend API base URL and Vite proxy configuration are reused; credentialed
  cross-origin validation uses the configured React origin.
- The React workspace uses its lint/build scripts and Node's built-in test runner for focused
  commerce adapter tests; browser-based integration validation supplements those checks without a
  third-party test framework.
- Item images use the configured Laravel storage disk. API and dashboard consumers receive a
  valid absolute URL or authorized route rather than a filesystem path.
- Management account, role, and permission synchronization already exist or are extended by this
  feature's catalog and seeder updates.
- No stock, tax, fee, discount, external payment, or fulfillment integration is required in this
  feature.
- Status transitions are the standard rules listed in this specification and are not configurable
  through public API fields.
