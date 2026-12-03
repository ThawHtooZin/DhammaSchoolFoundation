# Implementation Plan: Item, Order, and Payment Management

**Branch**: `002-item-order-payment-management` | **Date**: 2026-12-03 | **Spec**: [spec.md](./spec.md)

## Summary

Implement a complete ecommerce flow on the existing Laravel item/order/payment backend: active
catalog browsing, authenticated persistent cart operations, transactional checkout, user-owned
order history, and KPay slip review. Items include a required free-form category. Keep stable REST
contracts and connect the original React Shop, Cart, checkout/payment, and Orders screens without
redesigning their layouts. The Shop client follows API pagination links internally and adds no
pagination UI. The Blade/TailAdmin dashboard retains item/order/payment administration and gains
no cart management. Preserve existing authentication, keep Flutter UI and unrelated React screens
unchanged, serve item images through public URLs with reliable fallbacks, and keep payment slips
private.

## Technical Context

**Language/Version**: PHP 8.3

**Primary Dependencies**: Laravel 13.17, Laravel Sanctum 4, Spatie Laravel Permission 8.5,
Laravel Blade, existing TailAdmin-derived layout, React 19.3.1, React Router 7.18.7, Vite 8.3.6,
and existing ESLint configuration

**Storage**: Relational database with Eloquent migrations; item images on the existing public
Laravel disk, payment slips on private application storage, and a static public placeholder asset

**Testing**: Run existing Laravel and React checks before and after implementation; PHPUnit 12
through Laravel feature and unit test conventions, React ESLint and Vite production build, focused
adapter tests through Node's built-in test runner, and live browser integration scenarios against
the real Laravel API. No third-party frontend test framework is introduced.

**Target Platform**: Linux/macOS-hosted Laravel web application and existing React browser client

**Project Type**: Existing Laravel backend with REST-style JSON API and Blade dashboard, plus
targeted integration of the existing React Shop, Cart, checkout/payment, and Orders screens

**Performance Goals**: Paginated catalog and order lists; N+1-safe relationship loading

**Constraints**: Connect the original React Shop, Cart, checkout/payment, and Orders designs to the
real API without redesigning them; collect delivery details within the existing flow without
adding a standalone checkout page or route. Do not add an item-detail page or route. Cart and
checkout state must use authenticated APIs, not local mock state. No Flutter UI, unrelated React
screens, authentication behavior changes, Activity Log, admin cart management,
category-management system, inventory, tax, discounts, delivery fees, partial payments, external
payment provider, OCR, AI approval, or fraud detection.

**Scale/Scope**: Seven primary commerce entities including carts and cart items, public catalog
and authenticated cart/checkout/order/payment API operations, management dashboard routes,
required item-category support, integrations across four existing React customer screens, and
focused API, dashboard, and browser validation

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Gate | Status | Notes |
|---|---|---|
| Authentication preservation | Pass | Existing `web` normal-user and `management` account guards remain separate. |
| Blade/TailAdmin layout | Pass | Management views extend the existing admin layout and DSF palette. |
| Permission authorization | Pass | Dashboard routes use the management guard and permission middleware; UI checks hide unauthorized controls. |
| Architecture reuse | Pass | Reuses models, routes, permission catalog, seeder, Blade layout, and storage conventions. |
| Scope boundaries | Pass after amendment | The original Shop, Cart, checkout/payment, and Orders designs are in scope for API integration; no detail route, standalone checkout route, Flutter UI, or unrelated React changes are included. |
| Customer cart and checkout | Pass after amendment | Authenticated persistent carts and server-validated checkout are explicitly in scope for the existing customer screens; no admin cart management or new visual redesign is introduced. |
| API compatibility | Pass | Reuse existing routes, Laravel resources, pagination, validation, Sanctum, `VITE_API_BASE_URL`, credentialed requests, and configured CORS conventions; auth behavior is unchanged. |
| Testing and review | Pass | Focused API, storage/image, dashboard, authorization, authentication-compatibility, React lint/build, and live browser integration validation cover changed behavior. |

### Post-Design Re-check

The design remains compliant after data and contract modeling:

- Existing normal-user and management authentication boundaries are unchanged.
- Existing login, registration, Sanctum guards, and authentication response bodies are unchanged.
- API resource and pagination envelopes are documented; validation failures retain Laravel's
  field-keyed 422 response shape.
- React CORS uses the configured frontend origin and credential behavior; Flutter consumes the
  same API contract without a Flutter UI change. React cross-origin browser validation uses the
  configured origin and credentials.
- The original React Shop layout, cards, category controls, labels, spacing, responsive behavior,
  and existing card action are preserved while active item records come from the API. Category
  options derive from the complete active catalog after following the API's pagination links.
  Existing category filtering and search operate over that catalog; no pagination controls or
  React item-detail page/route are added.
- The existing React Cart, checkout/payment, and Orders screens retain their visual design while
  using authenticated API data. A single persistent cart belongs to each normal user; cart
  mutations and checkout use current server-side item activity/prices. Checkout creates the order
  and item snapshots, then clears cart contents in the same transaction so all changes commit
  atomically.
- The existing payment screen continues with the created order, active payment methods, private
  slip submission, and rejected-payment resubmission. Existing authentication behavior remains
  unchanged, and no cart management is added to the admin dashboard.
- Item images use the configured public disk and absolute URLs. Missing or unavailable images use
  a public placeholder in API and Blade output, with a client fallback for browser load errors;
  private payment slips remain protected.
- Dashboard routes and views remain Blade/TailAdmin-based.
- Every management operation has a stable permission capability.
- The implementation adds only required commerce entities and no Activity Log, Flutter UI,
  unrelated React UI, or out-of-scope integrations. Customer cart and checkout behavior are
  included only through the approved existing React screens and authenticated APIs.
- Data creation and payment review use transactions and focused authorization tests.

## Project Structure

### Documentation

```text
specs/002-item-order-payment-management/
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/
└── tasks.md
```

### Source Code

```text
backend/
├── app/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/Admin/
│   │   ├── Controllers/Api/
│   │   └── Requests/
│   ├── Models/
│   ├── Policies/
│   └── Services/
│       ├── CartService.php
│       └── CheckoutService.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/images/item-placeholder.svg
├── resources/views/admin/
├── routes/
└── tests/Feature/                 # API, admin, storage, and compatibility tests

frontend/
├── public/images/item-placeholder.svg
├── src/
│   ├── components/ItemImage.jsx
│   ├── pages/ShopPage.jsx
│   ├── pages/CartPage.jsx
│   ├── pages/PaymentPage.jsx
│   ├── pages/OrdersPage.jsx
│   ├── services/itemsApi.js
│   ├── services/commerceApi.js
│   ├── services/cartApi.js
│   ├── services/ordersApi.js
│   ├── services/paymentsApi.js
│   ├── shop/                        # Existing card and order data adapters
│   └── App.jsx
└── test/commerceMappers.test.js
    └── App.jsx
```

**Structure Decision**: Extend the existing single Laravel application in `backend/` using
models, enums, services, policies, form requests, API/dashboard controllers, Blade views,
migrations, and feature tests that follow current conventions. Keep existing API resource
envelopes and Laravel paginator/error conventions, document their field shapes, and do not modify
Flutter or unrelated React surfaces. Add a required 1–100 character item-category field without a
separate category entity or management system. Add one persistent cart per authenticated normal
user and authenticated cart/checkout APIs following the existing Sanctum conventions. The server
owns cart pricing, validates active items, creates checkout orders and item snapshots
transactionally, then clears cart contents before commit so the order and cart state change
atomically. Connect the
original React Shop, Cart, checkout/payment, and Orders screens through the configured API client
while preserving their existing designs and interactions; delivery collection is a step in the
existing cart/checkout flow, not a new route or visual page. The Shop follows all catalog pages
internally without pagination UI. Store only an item image storage key; derive its public URL from
the configured disk at response/render time and use an absolute placeholder URL when the stored
object is absent. Add a frontend-local image fallback for browser load errors. Do not add a React
item-detail page/route, admin cart management, or unrelated client changes.

## Complexity Tracking

Constitution II and V, as amended to v1.5.0, permit the explicitly bounded integration of the
existing Shop, Cart, checkout/payment, and Orders screens and the persistent cart/checkout APIs.
Authentication and admin authorization remain unchanged; cart administration, standalone
checkout/item-detail pages, and visual redesign are excluded.
