---
description: "Implementation tasks for item, order, payment, cart, and checkout management"
---

# Tasks: Item, Order, Payment, Cart, and Checkout

**Input**: Design documents from `specs/002-item-order-payment-management/`

**Prerequisites**: `plan.md`, `spec.md`, `research.md`, `data-model.md`,
`contracts/rest-api.md`, and `quickstart.md`

**Tests**: Backend tests are included for the API, authorization, persistence, transaction, image,
and management requirements. Focused frontend adapter tests use Node's built-in test runner;
validate UI integration with frontend lint/build and the live browser scenarios in `quickstart.md`.

**Organization**: Tasks are grouped by the five user stories in `spec.md`, in priority order.
Every task is unchecked and uses the required checklist format; completed code may satisfy tasks
after verification.

## Format: `- [ ] T### [P?] [US?] Description`

- **[P]**: Tasks can run in parallel because they use separate files and have no unfinished
  prerequisites.
- **[Story]**: User-story label from `spec.md` (`US1`–`US5`).
- Paths are repository-relative.

## Phase 1: Setup

**Purpose**: Record backend and frontend validation baselines before implementation.

- [X] T001 [P] Run the existing Laravel test suite from `backend/` using `backend/composer.json` and record baseline failures without changing unrelated code
- [X] T002 [P] Run the existing frontend lint and production build from `frontend/` using `frontend/package.json` and record baseline failures without changing unrelated code

---

## Phase 2: Foundational

**Purpose**: Establish shared management permissions before dashboard stories.

- [X] T003 Add or extend permission-catalog tests for item, order, and payment-method capabilities in `backend/tests/Feature/Admin/PermissionCatalogTest.php`
- [X] T004 Add stable item, order, and payment-method permission keys and dashboard labels in `backend/app/Support/PermissionCatalog.php` and synchronize them through `backend/database/seeders/AdminAccessSeeder.php` (depends on T003)

**Checkpoint**: Existing Laravel, Sanctum, management guards, filesystem disks, and frontend toolchains are reused; shared dashboard capabilities are ready.

---

## Phase 3: User Story 1 - Browse and Purchase Items (Priority: P1) 🎯 MVP

**Goal**: Let a normal user browse the active catalog, use a persistent server-priced cart,
checkout transactionally, and continue through the existing KPay flow in the original React
designs.

**Independent Test**: Create an active categorized item and payment method, then verify the
existing Shop displays the live item and its card action adds it to the authenticated cart. Update
and reload the cart, checkout with delivery details, verify the server total/order snapshots and
atomic cart clearing, then submit and resubmit a KPay slip while preserving rejected history.

### Tests for User Story 1

- [X] T005 [P] [US1] Test active item list/detail, category response, pagination metadata, image URL/fallback, invalid `per_page`, and `Uncategorized` migration backfill in `backend/tests/Feature/Api/ItemApiTest.php` and `backend/tests/Feature/ItemCategoryMigrationTest.php`
- [X] T006 [P] [US1] Test authenticated cart creation/ownership, active-item addition, duplicate and concurrent additions preserving one row and combined quantity, positive quantity validation, forged-price rejection, current-price totals, update, removal, and clear in `backend/tests/Feature/Api/CartApiTest.php`
- [X] T007 [P] [US1] Test checkout delivery validation, empty/inactive cart rejection, server-priced snapshots, transaction rollback, cart retention on failure, and atomic cart clearing on success in `backend/tests/Feature/Api/CheckoutTest.php`
- [X] T008 [P] [US1] Test order creation from active items, positive quantities, server-calculated totals, immutable snapshots, payment-slip validation/private storage, and rejected-payment resubmission in `backend/tests/Feature/Api/OrderCreationTest.php` and `backend/tests/Feature/Api/PaymentSubmissionTest.php`
- [X] T009 [P] [US1] Test JSON resource/error envelopes, configured-origin credentialed CORS preflight, and unchanged authentication boundaries in `backend/tests/Feature/Api/ApiResponseContractTest.php`, `backend/tests/Feature/Api/CommerceCorsTest.php`, and `backend/tests/Feature/CommerceAuthenticationBoundaryTest.php`

### Implementation for User Story 1

- [X] T010 [P] [US1] Add required `category` as a string with maximum length 100 and backfill existing missing values as `Uncategorized` in `backend/database/migrations/2026_12_03_230000_add_category_to_items_table.php`
- [X] T011 [P] [US1] Create `orders` and `order_items` persistence with a server-generated unique order number, user foreign key, required delivery fields, server-calculated unsigned-integer MMK totals, valid status, item references, item-name/unit-price snapshots, positive quantity, `unit_price * quantity` subtotal, and required timestamps in `backend/database/migrations/2026_12_03_210002_create_orders_and_order_items_tables.php`
- [X] T012 [P] [US1] Create payment-method persistence with required `name`, `account_name`, `account_number`, and `instructions` fields, `is_active` defaulting to true, and required timestamps in `backend/database/migrations/2026_12_03_210001_create_payment_methods_table.php`
- [X] T013 [US1] Create payment persistence with order and payment-method references, amount equal to the order total, private slip storage key, status `pending`, `approved`, or `rejected`, nullable reviewer/review time, rejection reason required for rejected attempts, and required timestamps in `backend/database/migrations/2026_12_03_210003_create_payments_table.php` (depends on T011 and T012)
- [X] T014 [P] [US1] Define order statuses `pending_payment`, `payment_submitted`, `payment_approved`, `payment_rejected`, `processing`, `delivered`, and `cancelled`, plus payment statuses `pending`, `approved`, and `rejected` in `backend/app/Enums/OrderStatus.php` and `backend/app/Enums/PaymentStatus.php`
- [X] T015 [US1] Add Item relationships, category, image URL fallback behavior, and factory data while preserving data-model constraints: `name` required/max 255; `category` required/max 100; `description` required/max 5000 characters; `price` positive integer MMK; `image` nullable public-disk storage key; `is_active` default true; timestamps required in `backend/app/Models/Item.php` and `backend/database/factories/ItemFactory.php` (depends on T010)
- [X] T016 [US1] Implement Order and OrderItem relationships, casts, and factories: order number server-generated/unique; delivery name, phone, address, and township required; subtotal server-calculated; total equals subtotal; order-item name and unit price snapshotted at creation; quantity positive; subtotal equals `unit_price * quantity`; timestamps required/project convention in `backend/app/Models/Order.php`, `backend/app/Models/OrderItem.php`, `backend/database/factories/OrderFactory.php`, and `backend/database/factories/OrderItemFactory.php` (depends on T011 and T014)
- [X] T017 [US1] Implement Payment and PaymentMethod relationships, status casts, factories, required payment-method fields, private slip key handling, at most one pending payment attempt per order, and required timestamps in `backend/app/Models/Payment.php`, `backend/app/Models/PaymentMethod.php`, `backend/database/factories/PaymentFactory.php`, and `backend/database/factories/PaymentMethodFactory.php` (depends on T012–T014)
- [X] T018 [US1] Implement public active-item list/detail resources with category and absolute `image_url`, paginated `data`/`links`/`meta` envelopes, `per_page` default 15/max 50, no inactive item exposure, and exact-origin credentialed CORS/preflight compatibility without changing authentication in `backend/app/Http/Controllers/Api/ItemController.php`, `backend/app/Http/Resources/ItemResource.php`, `backend/routes/api.php`, `backend/config/cors.php`, `backend/config/sanctum.php`, and `backend/.env.example` (depends on T015)
- [X] T019 [US1] Expose only active payment methods through the authenticated customer API with the documented resource envelope in `backend/app/Http/Controllers/Api/PaymentMethodController.php`, `backend/app/Http/Resources/PaymentMethodResource.php`, and `backend/routes/api.php` (depends on T017 and T018)
- [X] T020 [US1] Validate required delivery details, a non-empty item list, active items, and positive integer quantities; create orders transactionally from current database prices and immutable item snapshots in `backend/app/Http/Requests/Api/StoreOrderRequest.php`, `backend/app/Services/OrderCreationService.php`, `backend/app/Http/Controllers/Api/OrderController.php`, `backend/app/Http/Resources/OrderResource.php`, and `backend/routes/api.php` (depends on T016 and T019)
- [X] T021 [US1] Validate payment amount equals the order total, payment method is active, and slip type/size; store slips privately, serialize submissions per order, and create a new pending attempt on eligible resubmission without mutating rejected attempts in `backend/app/Http/Requests/Api/SubmitPaymentRequest.php`, `backend/app/Services/PaymentSubmissionService.php`, `backend/app/Services/PaymentSlipService.php`, `backend/app/Http/Controllers/Api/OrderController.php`, `backend/app/Http/Resources/PaymentResource.php`, and `backend/routes/api.php` (depends on T017 and T020)
- [X] T022 [US1] Create `carts` and `cart_items` persistence and models: `carts.user_id` is a unique bigint foreign key referencing one normal user (at most one active cart per user); `cart_items.cart_id` references carts and `item_id` references items with the pair unique; `quantity` is an unsigned integer and required positive integer; timestamps are required; cart rows are retained when cleared/checked out in `backend/database/migrations/2026_12_03_232200_create_carts_table.php`, `backend/database/migrations/2026_12_03_232201_create_cart_items_table.php`, `backend/app/Models/Cart.php`, `backend/app/Models/CartItem.php`, `backend/database/factories/CartFactory.php`, and `backend/database/factories/CartItemFactory.php` (depends on T015)
- [X] T023 [US1] Implement the five authenticated cart endpoints `GET /api/cart`, `POST /api/cart/items`, `PATCH /api/cart/items/{item}`, `DELETE /api/cart/items/{item}`, and `DELETE /api/cart`; scope catalog item IDs to the current user's cart, accept active items only, validate `quantity` as an unsigned integer and required positive integer, recalculate current name/category/image/unit price/line subtotal/cart subtotal, and increment an existing line on repeated or concurrent add in `backend/app/Http/Requests/Api/StoreCartItemRequest.php`, `backend/app/Http/Requests/Api/UpdateCartItemRequest.php`, `backend/app/Http/Resources/CartResource.php`, `backend/app/Services/CartService.php`, `backend/app/Http/Controllers/Api/CartController.php`, and `backend/routes/api.php` (depends on T006 and T022)
- [X] T024 [US1] Implement authenticated `POST /api/checkout` accepting only delivery name, phone, address, and township; read the current user's cart, reject empty/inactive carts, recalculate prices, create order and item snapshots, clear cart items before transaction commit, and return the created order resource only after commit in `backend/app/Http/Requests/Api/CheckoutRequest.php`, `backend/app/Services/CheckoutService.php`, `backend/app/Http/Controllers/Api/CheckoutController.php`, and `backend/routes/api.php` (depends on T007, T020, and T023)
- [X] T025 [US1] Implement the credentialed item API client using `VITE_API_BASE_URL`, validate `data`/`links`/`meta`, and follow every `links.next` page without mock-data success fallbacks in `frontend/src/services/itemsApi.js` (depends on T018)
- [X] T026 [US1] Map API item ID, name, category, description, MMK price, and `image_url` to the existing Shop product shape and derive category options from loaded active items in `frontend/src/shop/products.js` (depends on T025)
- [X] T027 [US1] Connect only the existing Shop screen to live item data; preserve original categories, search, product cards, styling, spacing, responsive behavior, and card interaction while showing loading/empty/retryable-error states and the image fallback in `frontend/src/pages/ShopPage.jsx`, `frontend/src/components/ItemImage.jsx`, and `frontend/public/images/item-placeholder.svg` (depends on T025 and T026)
- [X] T028 [US1] Implement authenticated cart API methods using existing API-base, credentials, response-envelope, and validation-error conventions in `frontend/src/services/cartApi.js` (depends on T023)
- [X] T029 [US1] Replace local cart authority with API cart state and connect the existing Shop card action to add selected items while preserving its existing presentation in `frontend/src/shop/ShopProvider.jsx` and `frontend/src/pages/ShopPage.jsx` (depends on T027 and T028)
- [X] T030 [US1] Connect the existing Cart screen to fetch, update, remove, and clear the API cart; map current item name/category/image/price/quantity/subtotal and preserve existing loading/empty/error/retry presentation in `frontend/src/pages/CartPage.jsx` (depends on T028)
- [X] T031 [US1] Add delivery name, phone, address, and township collection as a step in the existing Cart/checkout/payment flow; submit no client prices/totals, show field validation errors, and continue with the returned order without a new page or route in `frontend/src/pages/CartPage.jsx` and `frontend/src/pages/PaymentPage.jsx` (depends on T024 and T030)
- [X] T032 [US1] Connect the existing KPay screen to active payment methods, the server order total, slip upload, and eligible rejected-payment resubmission while preserving rejected history and existing visual design in `frontend/src/services/paymentsApi.js` and `frontend/src/pages/PaymentPage.jsx` (depends on T019, T021, and T031)

**Checkpoint**: Shop-to-cart-to-checkout-to-KPay is independently testable with current server
prices, persistent owner-scoped cart state, transactional order snapshots, and no visual redesign.

---

## Phase 4: User Story 2 - Track and Manage a User's Orders (Priority: P1)

**Goal**: Let each normal user view and cancel only eligible orders they own and understand
payment rejection details in the existing Orders design.

**Independent Test**: Authenticate two users, confirm each sees only their own paginated orders,
deny cross-user order access, allow cancellation only in `pending_payment` or
`payment_submitted`, and show the rejection reason and eligible resubmission for an owned rejected
payment.

### Tests for User Story 2

- [X] T033 [P] [US2] Test order-list/detail ownership, rejection-reason visibility, and cancellation eligibility/denial in `backend/tests/Feature/Api/OrderOwnershipTest.php` and `backend/tests/Feature/Api/OrderCancellationTest.php`

### Implementation for User Story 2

- [X] T034 [US2] Implement paginated current-user order history, owned order detail with eager-loaded item/payment resources, and cancellation only for `pending_payment` or `payment_submitted` orders in `backend/app/Policies/OrderPolicy.php`, `backend/app/Http/Controllers/Api/OrderController.php`, `backend/app/Http/Resources/OrderResource.php`, and `backend/routes/api.php` (depends on T020, T021, and T033)
- [X] T035 [US2] Implement the authenticated orders API client and replace mock order state in the existing Orders screen with owner-scoped paginated API data mapped to its existing cards/details/filters in `frontend/src/services/ordersApi.js` and `frontend/src/pages/OrdersPage.jsx` (depends on T034)

**Checkpoint**: Order history and cancellation work independently with user ownership enforced by
the server and no demo orders shown as real.

---

## Phase 5: User Story 3 - Review Payments and Update Orders (Priority: P1)

**Goal**: Allow permission-authorized management accounts to inspect orders and private slips,
review pending payments, and advance valid order states.

**Independent Test**: A manager with required permissions can find an order, access its authorized
private slip, approve or reject only a pending payment, record reviewer/time/reason, and transition
an approved order through processing to delivered; unauthorized accounts are denied.

### Tests for User Story 3

- [X] T036 [P] [US3] Test payment approval/rejection, reviewer/time recording, required rejection reason, invalid transitions, and permission denials in `backend/tests/Feature/Admin/PaymentReviewTest.php`
- [X] T037 [P] [US3] Test order dashboard search/status filters, processing/delivery transitions, and authorized private-slip access in `backend/tests/Feature/Admin/OrderDashboardTest.php`, `backend/tests/Feature/Admin/OrderStatusTest.php`, and `backend/tests/Feature/Api/PaymentSlipAuthorizationTest.php`

### Implementation for User Story 3

- [X] T038 [US3] Implement authorized `payment_approved -> processing -> delivered` transitions with request validation and management controller behavior in `backend/app/Services/OrderStatusService.php`, `backend/app/Http/Requests/Admin/UpdateOrderStatusRequest.php`, and `backend/app/Http/Controllers/Admin/OrderController.php` (depends on T014 and T037)
- [X] T039 [US3] Implement transactional approval/rejection of pending payments with reviewer, review time, and required rejection reason in `backend/app/Services/PaymentReviewService.php`, `backend/app/Http/Requests/Admin/RejectPaymentRequest.php`, and `backend/app/Http/Controllers/Admin/PaymentReviewController.php` (depends on T017 and T036)
- [X] T040 [US3] Stream private payment slips only to the order owner or permission-authorized management accounts without exposing private paths in `backend/app/Http/Controllers/Admin/PaymentSlipController.php`, `backend/app/Services/PaymentSlipService.php`, and `backend/routes/web.php` (depends on T021 and T037)
- [X] T041 [US3] Render searchable/filterable order lists and order detail with user, totals, statuses, delivery details, item snapshots, payments, authorized slip access, and permission-gated actions in `backend/resources/views/admin/orders/index.blade.php` and `backend/resources/views/admin/orders/show.blade.php` (depends on T038–T040)
- [X] T042 [US3] Register management-guard order, review, status, and slip routes with their required permission middleware and no delete operations in `backend/routes/web.php` (depends on T038–T041)

**Checkpoint**: Authorized payment review and fulfillment work end-to-end while unauthorized
routes and private-slip access remain denied.

---

## Phase 6: User Story 4 - Manage Sale Items (Priority: P2)

**Goal**: Let authorized management accounts create, view, search, update, activate, and deactivate
items with required categories and reliable images.

**Independent Test**: A manager creates and edits an item with required category, sees a valid
image or fallback in list/detail/forms, preserves an image when no replacement is uploaded, and
confirms deactivation removes the item from the public API and original Shop.

### Tests for User Story 4

- [X] T043 [P] [US4] Test required category validation/persistence, admin category rendering, image upload validation, image preservation without replacement, and available/missing-image placeholders in `backend/tests/Feature/Admin/ItemManagementTest.php`
- [X] T044 [P] [US4] Test item permission enforcement, activate/deactivate behavior, and absence of item delete routes/actions in `backend/tests/Feature/Admin/ItemDeactivationTest.php` and `backend/tests/Feature/Admin/AdminAuthorizationTest.php`

### Implementation for User Story 4

- [X] T045 [US4] Require category as a string of 1–100 characters in item create/update requests; preserve the saved category when unchanged and validate one optional image using the accepted type/size rules in `backend/app/Http/Requests/Admin/StoreItemRequest.php` and `backend/app/Http/Requests/Admin/UpdateItemRequest.php` (depends on T043)
- [X] T046 [US4] Implement authorized item list/search/pagination, create/update, public-disk image storage, image preservation without replacement, and activate/deactivate actions only in `backend/app/Http/Controllers/Admin/ItemController.php` and `backend/app/Http/Requests/Admin/UpdateItemStatusRequest.php` (depends on T015 and T045)
- [X] T047 [US4] Render item category, price, status, and valid public image/placeholder in item list, detail, and create/edit form while omitting delete controls in `backend/resources/views/admin/items/index.blade.php`, `backend/resources/views/admin/items/show.blade.php`, and `backend/resources/views/admin/items/partials/form.blade.php` (depends on T046)
- [X] T048 [US4] Register item view/create/update/activate routes under the management guard and required permissions, with no delete route, in `backend/routes/web.php` (depends on T042, T046, and T047)

**Checkpoint**: Authorized item management preserves category and image data, exposes no delete
operation, and dashboard-created active items appear in the existing React Shop.

---

## Phase 7: User Story 5 - Manage Payment Methods (Priority: P2)

**Goal**: Let authorized management accounts maintain KPay instructions while customers see active
methods only and existing payment history remains intact.

**Independent Test**: A manager creates, views, updates, activates, and deactivates payment
methods; customers receive only active methods; prior payments retain their method reference; no
delete operation is exposed.

### Tests for User Story 5

- [X] T049 [P] [US5] Test authorized payment-method list/detail/create/update/activate/deactivate behavior, required field validation, preserved payment references, and absence of delete operations in `backend/tests/Feature/Admin/PaymentMethodManagementTest.php`
- [X] T050 [P] [US5] Test that the customer payment-method API returns only active methods in the documented resource envelope in `backend/tests/Feature/Api/PaymentMethodApiTest.php`

### Implementation for User Story 5

- [X] T051 [US5] Validate required payment-method name, account name, account number, and instructions and validate active-state changes in `backend/app/Http/Requests/Admin/StorePaymentMethodRequest.php`, `backend/app/Http/Requests/Admin/UpdatePaymentMethodRequest.php`, and `backend/app/Http/Requests/Admin/UpdatePaymentMethodStatusRequest.php` (depends on T049)
- [X] T052 [US5] Implement permission-authorized payment-method list/detail/create/update/activate/deactivate actions only, preserving existing payment references and omitting delete routes, in `backend/app/Http/Controllers/Admin/PaymentMethodController.php` and `backend/routes/web.php` (depends on T047 and T051)
- [X] T053 [US5] Render payment-method list, detail, and create/edit forms with permission-gated actions and no delete controls in `backend/resources/views/admin/payment-methods/index.blade.php`, `backend/resources/views/admin/payment-methods/show.blade.php`, and `backend/resources/views/admin/payment-methods/partials/form.blade.php` (depends on T051)

**Checkpoint**: Payment methods can be safely maintained by authorized staff and consumed
through the active-only customer API.

---

## Phase 8: Polish & Cross-Cutting Validation

**Purpose**: Verify the integrated feature, compatibility boundaries, and delivery documentation.

- [X] T054 Update the validation guide and design artifacts for the final implementation in `specs/002-item-order-payment-management/research.md`, `specs/002-item-order-payment-management/data-model.md`, `specs/002-item-order-payment-management/contracts/rest-api.md`, and `specs/002-item-order-payment-management/quickstart.md`
- [X] T055 Run focused backend feature tests and the full `php artisan test` suite from `backend/` using `backend/composer.json`
- [X] T056 Run frontend lint and production build from `frontend/` using `frontend/package.json`
- [X] T057 Run the live browser scenarios in `specs/002-item-order-payment-management/quickstart.md`, including dashboard item → Shop → persistent Cart → checkout → Orders/KPay, ownership/failure cases, image fallbacks, and configured-origin credentialed CORS
- [X] T058 Verify existing login/register/API authentication and dashboard behavior remain unchanged; confirm no Activity Log, admin cart management, item-detail page/route, standalone checkout route, cart redesign, or unrelated React changes in `backend/routes/api.php`, `backend/routes/web.php`, and `frontend/src/App.jsx`

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: T001 and T002 have no dependencies and can run in parallel.
- **Foundational (Phase 2)**: T003 permission tests precede T004 permission-catalog/seeder changes.
- **User Story 1 (Phase 3)**: Depends on Setup and Foundational. Its API tests precede implementation; schema/models precede services and endpoints; the existing Shop/cart/checkout/payment screens follow their API clients.
- **User Story 2 (Phase 4)**: Depends on US1 order creation and payment resources; adds owner-scoped history, details, cancellation, and Orders UI integration.
- **User Story 3 (Phase 5)**: Depends on US1 order/payment persistence and the shared permission catalog; it is independent of the customer order-history UI.
- **User Story 4 (Phase 6)**: Depends on the US1 item schema/model/API; the final dashboard-to-Shop flow is checked in Phase 8.
- **User Story 5 (Phase 7)**: Depends on US1 payment-method persistence/API and the permission catalog. The `backend/routes/web.php` change follows US3 and US4 route changes.
- **Polish (Phase 8)**: Depends on all five desired user stories; T054 aligns docs before T055–T058 validation.

### User Story Dependencies

- **US1 (P1)**: Starts after Setup and Foundational; no dependency on another user story.
- **US2 (P1)**: Depends on US1 order creation and payment resources.
- **US3 (P1)**: Depends on US1 order/payment entities and the shared permission catalog; independent of US2's user-facing order-history work.
- **US4 (P2)**: Depends on US1 item schema/API; dashboard-created items complete the live Shop acceptance.
- **US5 (P2)**: Depends on US1 payment-method schema/API and the shared permission catalog; route edits are sequenced after US3 and US4.

### Within Each User Story

- Write and run focused backend tests before implementing their behavior.
- Complete schema and model prerequisites before services and endpoints.
- Keep shared `backend/routes/api.php` edits sequential within US1.
- Keep `backend/routes/web.php` edits sequential across US3, US4, and US5.
- Complete API client and adapter prerequisites before integrating the corresponding React screen.
- Checkout uses the existing Cart/Payment flow; do not add a standalone checkout page/route.

### Parallel Opportunities

- **Setup**: T001 and T002 can run together.
- **US1 tests**: T005–T009 target separate test files and can be authored in parallel.
- **US1 schema**: T010–T012 and T014 touch independent files; T013 follows T011/T012; T015 follows T010; T016 follows T011/T014; T017 follows T012–T014.
- **US1 frontend**: T025 can proceed alongside backend work; T026 follows T025; T028 follows T023; T027 and T030 use separate screens after their API prerequisites.
- **US2**: T033 is independent test work; its API implementation precedes Orders UI integration.
- **US3**: T036 and T037 can run in parallel; T038/T039 use separate services before shared views/routes.
- **US4**: T043 and T044 can run in parallel; request/controller work precedes views and routes.
- **US5**: T049 and T050 can run in parallel; `web.php` work follows US4 route changes.
- **Polish**: T055 and T056 can run in parallel; T057/T058 follow implementation and the documentation update.

## Parallel Examples

### User Story 1

```text
Run item API/category migration tests: T005
Run cart API tests: T006
Run checkout transaction tests: T007
Run order/payment submission tests: T008
Run response/CORS/authentication-boundary tests: T009
```

### User Story 3

```text
Run payment review tests: T036
Run order dashboard/status/slip-authorization tests: T037
Implement order status transitions: T038
Implement payment review transitions: T039
```

### User Story 4 and User Story 5

```text
Run category/image tests: T043
Run item permission/deactivation tests: T044
Run payment-method management tests: T049
Run active payment-method API tests: T050
```

## Implementation Strategy

### MVP First

1. Complete baseline and shared permission-catalog work (T001–T004).
2. Complete User Story 1 (T005–T032) and verify active item browsing, persistent cart, checkout, server totals/snapshots, and the existing KPay handoff independently.
3. Add User Story 2 for order history/ownership and User Story 3 for management payment review.
4. Add User Stories 4 and 5 for dashboard catalog and payment-method management.
5. Complete Phase 8 regression, browser, lint, build, and backend test validation before claiming the full feature.

### Incremental Delivery

1. Deliver US1 as the complete customer browsing/cart/checkout/payment submission increment.
2. Add US2 order-history ownership and cancellation.
3. Add US3 management payment review and fulfillment.
4. Add US4 item management and dashboard-to-Shop integration.
5. Add US5 payment-method administration.
6. Complete Phase 8 cross-cutting validation.

## Notes

- Every task uses the required `- [ ] T### [P?] [US?] ...` checklist shape and includes concrete repository file paths.
- `[P]` marks only independent work in separate files; route edits are sequenced where stories share route files.
- The Cart and checkout are customer features; no cart management is added to the admin dashboard.
- No tasks add Activity Log, delete operations, category CRUD, a React item-detail page/route, a standalone checkout page/route, Flutter UI, or unrelated React changes.
- Preserve existing authentication and management authorization conventions throughout implementation.
