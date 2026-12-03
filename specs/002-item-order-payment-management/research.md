# Phase 0 Research: Item, Order, and Payment Management

## Preserve existing authentication boundaries

**Decision**: Use existing `auth:sanctum` API authentication and session-backed normal-user
authentication for order operations. Use `auth:management` plus Spatie permission middleware
for dashboard operations.

**Rationale**: This preserves separate identities and existing authentication contracts.

**Alternatives considered**: A new API guard or shared role model was rejected because it would
mix normal users and management accounts.

## Backed enums for status values

**Decision**: Implement string-backed PHP enums for order and payment statuses, with service-layer
transition checks.

**Rationale**: Enums keep database casts, validation, and domain behavior consistent.

**Alternatives considered**: Plain string constants were considered but provide weaker transition
guarantees.

## Private and public storage

**Decision**: Store public item images on the existing public disk when public catalog images are
required. Store payment slips on the private local disk and expose them only through authorized
streams or responses.

**Rationale**: Catalog images remain accessible while payment slips remain protected.

**Alternatives considered**: Direct public URLs for slips were rejected.

## Server-calculated order totals

**Decision**: Create orders inside a database transaction, load active item records, validate
positive quantities, calculate line subtotals and totals, and snapshot item names and prices.

**Rationale**: This prevents frontend tampering and preserves order history.

**Alternatives considered**: Trusting submitted totals was rejected.

## Payment attempt history

**Decision**: Store every payment attempt in `payments`. A rejected attempt remains unchanged as
history, and an eligible resubmission creates a new pending row for the same order. Serialize
submission per order and ensure at most one pending attempt exists at any time.

**Rationale**: This preserves rejection details, prevents concurrent duplicate pending attempts,
and supports resubmission without unrelated payment records or partial payments.

**Alternatives considered**: Reusing or overwriting the rejected row loses rejection history.

## Centralized status transitions

**Decision**: Implement a service that exposes cancellation, submission, approval, rejection,
processing, and delivered transitions and rejects invalid states.

**Rationale**: Centralized rules keep API and dashboard behavior consistent.

**Alternatives considered**: Controller-only checks would duplicate rules.

## Policies plus route permissions

**Decision**: Dashboard routes use permissions. Order and payment policies or scoped queries enforce
ownership and management access. Private-slip routes require equivalent instance authorization.

**Rationale**: Route middleware blocks unauthorized operations; instance checks prevent cross-user
access.

## Stable JSON contracts and validation

**Decision**: Keep the existing Laravel JSON resource conventions: a single resource is wrapped
under `data`, paginated resource collections expose `data`, `links`, and `meta`, and validation
failures use HTTP 422 with `message` and field-keyed `errors`. Document the resource fields,
pagination keys, status codes, and validation shape in the REST contract.

**Rationale**: Laravel resources and paginator responses are already used by the commerce API, and
the React client reads JSON messages and field errors. Documenting these existing shapes gives the
React and Flutter clients a stable contract without introducing a second response abstraction.

**Alternatives considered**: A new envelope or custom pagination/error format was rejected because
it would unnecessarily change existing API behavior. Existing authentication endpoint response
structures are explicitly retained.

## React CORS and authentication compatibility

**Decision**: Keep the existing credentialed Sanctum flow and configure the React origin through
`FRONTEND_URL`, with that host also present in `SANCTUM_STATEFUL_DOMAINS` for browser session
authentication. Preserve the existing credential-enabled CORS policy for `api/*` and the CSRF
cookie endpoint, including preflight support; use exact configured origins rather than a wildcard.
Document production host, HTTPS, and cookie-domain settings as deployment configuration only.

**Rationale**: The existing React API client sends credentials, obtains the Sanctum CSRF cookie,
and forwards the CSRF header. Its current auth behavior must continue to work. Flutter uses the
same API contract but is not subject to browser CORS enforcement; no Flutter UI change is in scope.

**Alternatives considered**: Replacing cookie/session auth with token auth, changing login or
registration payloads, or opening credentialed CORS to arbitrary origins was rejected.

## Public item-image URLs and fallback

**Decision**: Continue storing the optional item image key on the existing `public` Laravel disk.
Generate the absolute URL from that disk only when the stored object exists; otherwise return an
absolute URL to a new static placeholder at `backend/public/images/item-placeholder.svg`. Use the
same existence check and placeholder for Blade item list, detail, and form previews. Keep payment
slips on private storage.
Retain the existing image upload type and size validation and leave the stored key unchanged when
an edit omits a replacement.

**Rationale**: The public catalog is available without authentication, so its images must be
browser-accessible. The existing public disk and `APP_URL` configuration provide URLs compatible
with React and Flutter. A static fallback avoids broken image rendering and does not expose a
filesystem path.

**Alternatives considered**: Returning `null`, emitting a storage path, or using an authenticated
image route was rejected because clients need a usable URL for public item browsing. Publicly
serving payment slips was rejected because slips remain private.

## Image reliability verification

**Decision**: Add focused tests for the uploaded image URL, absent-image fallback, unavailable
stored-object fallback, dashboard image rendering, image validation, and image preservation when
editing without a replacement. Include a deployment check for the storage symlink and configured
`APP_URL`.

**Rationale**: Storage fakes can verify URL generation and missing-object behavior deterministically;
an end-to-end deployment check confirms the public URL resolves through the configured web server.

**Alternatives considered**: Testing only that an upload exists on disk was rejected because it
does not prove the generated browser URL or missing-image behavior is usable.

## Item category

**Decision**: Store each item's category as a required free-form string of 1–100 characters. Do
not introduce a category entity, table, CRUD interface, or routes. Existing rows without a category
are backfilled as `Uncategorized`; create and edit requests require an explicit category. Expose
category in admin forms/list/detail views and the public item resource.

**Rationale**: The existing React Shop category filter needs a category value from each active item,
while the feature does not require independent category management.

## Persistent cart and checkout

**Decision**: Add one persistent cart per authenticated normal user. Cart item quantities are
positive integers; cart line details and totals are calculated from current item records. Checkout
accepts delivery details only, reads the authenticated user's cart, revalidates item activity and
prices, creates the order and item snapshots, and clears the cart inside one transaction. Order,
snapshots, and cart clearing commit together only after order creation succeeds.

**Rationale**: Server-owned cart and pricing prevent cross-user access and client-total tampering.
Transactional order creation keeps order snapshots and cart state consistent when validation or
persistence fails.

**Alternatives considered**: Treating localStorage as authoritative, trusting client totals, or
clearing the cart before order creation succeeds were rejected.

## Original React customer-screen integration

**Decision**: Replace only the existing React Shop page's mock-backed catalog with requests to
`GET /api/items`, while restoring the exact pre-integration Shop layout, card structure, categories,
spacing, styles, responsive behavior, and interactions. Map API items into the existing card shape
and derive category filter options from all active API items. Follow each response's `links.next`
until there are no remaining pages before presenting the complete catalog to the existing category
and search controls; preserve the original Shop's client-side filtering behavior without adding
pagination controls. Map the API description and other available fields into the card while
retaining its established structure and styles. Do not add a React item-detail page or route; the
Laravel item-detail API remains available to other API clients. Use the existing
`VITE_API_BASE_URL` configuration and credentialed request convention without changing the auth
client. Read the `data` envelope and pagination metadata, show loading/empty/retryable-error states
in the existing style, and use `image_url` only in the existing product-image area. Connect the
card action to the persistent API cart without changing its visual behavior.

The existing Cart screen reads and mutates API cart state, including quantity changes, removal, and
clear-cart. The checkout step collects delivery details and sends no prices or totals; it uses the
checkout endpoint and continues with the returned order in the existing KPay flow. The Orders
screen reads the authenticated user's orders and maps API resources into its existing design. Do
not add a new item-detail page/route, cart redesign, or unrelated screen changes.

**Rationale**: The current `/shop` route is the existing catalog entry point. The original design
has category and search controls but no pagination UI, and its current catalog is small. Consuming
all API pages internally keeps those controls complete while retaining the established Shop
experience and honoring the server-paginated contract. The original card action adds items to the
persistent authenticated API cart. The Cart screen, checkout step, payment flow, and Orders screen
use their existing designs and authenticated API state; checkout delivery fields are added as a
step in the existing flow without adding a separate page or route. If catalog size later makes full
client-side filtering unsuitable, server-side category/search support should be considered as a
separately scoped change.

**Alternatives considered**: Leaving mock products as a catalog fallback was rejected because it
could hide API failures and violate the real-data requirement. Adding UI pagination was rejected
because it would change the original Shop experience. Rebuilding the Shop page or removing its
existing card action was rejected because the current design and behavior are explicit
compatibility requirements.

## React integration validation

**Decision**: The React workspace provides ESLint and Vite build scripts, and focused adapter tests
use Node's built-in test runner without adding a third-party frontend test framework. Validate with
those commands plus browser scenarios against a running Laravel backend. Include a direct
cross-origin request from the configured React origin to verify
credentialed CORS, confirm a dashboard-created active item and category appear in the existing
Shop design, exercise authenticated cart persistence and checkout, then verify the created order
appears in existing order/payment screens.

**Rationale**: A live browser check verifies the real API, environment configuration, image
delivery, response parsing, cart ownership and persistence, transactional checkout, and user-visible
states without adding test dependencies or changing authentication infrastructure.

**Alternatives considered**: Adding a new frontend test framework solely for this feature was
rejected in favor of the repository's existing checks and focused real-backend validation.
