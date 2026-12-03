<!--
Sync Impact Report:
- Version change: 1.4.0 -> 1.5.0
- Modified principles: II. Laravel Blade Admin and Visual Consistency (preserve the original Shop,
 Cart, checkout/payment, and Orders designs while integrating ecommerce APIs); V. Review, Testing,
 and Incremental Delivery (make the bounded customer ecommerce integration explicit)
- Added sections: none
- Removed constraints: the prior restriction against persistent customer carts and backend cart
 APIs is replaced by a bounded approval for the existing customer cart/checkout/order flow; UI
 redesign, admin cart management, and unrelated client changes remain prohibited
- Follow-up TODOs: RATIFICATION_DATE requires the project's actual adoption date.

**Amendment rationale**: The approved item/order/payment feature is expanded to require
authenticated persistent carts and server-validated checkout, with API integration across existing
Shop, Cart, checkout/payment, and Orders screens while preserving their designs.

**Migration impact**: Add customer cart persistence and authenticated cart/checkout APIs, and
connect the existing Shop, Cart, checkout/payment, and Orders screens to those APIs without
redesigning them. The existing card action becomes a persistent-cart action. No admin cart
management, new item-detail page/route, unrelated React screen changes, Flutter UI changes, or
authentication behavior changes are allowed. Existing item/order/payment administration remains
unchanged.
-->

# Dhamma School Foundation Constitution

## Core Principles

### I. Authentication Preservation (NON-NEGOTIABLE)
Existing frontend login and registration flows and the existing backend API authentication
MUST remain intact. Implementation MUST NOT rewrite, replace, bypass, or duplicate authentication.
Admin dashboard authorization MUST remain separate from normal user-facing authentication and
features. Any authentication-adjacent change requires compatibility verification for both the
public frontend login/register flow and backend API authentication contracts.

### II. Laravel Blade Admin and Visual Consistency
The admin dashboard MUST be implemented in Laravel Blade using the TailAdmin Laravel visual style.
Dashboard views MUST use deep DSF green `#126B36`, white cards, light grey backgrounds, and subtle
shadows. Public website and mobile UI MUST remain unchanged unless an approved feature explicitly
identifies the affected client surfaces and acceptance criteria. For this feature, changes are
limited to preserving and connecting the existing React Shop, Cart, checkout/payment, and Orders
designs to the item, cart, checkout, order, and payment APIs. Existing layout, cards, category
controls, spacing, responsiveness, and interaction patterns MUST remain consistent. No new
item-detail page/route or visual redesign is permitted. Unrelated React screens and Flutter UI
MUST NOT change. Cart behavior MUST use the approved persistent customer-cart API; cart management
MUST NOT be added to the admin dashboard.

### III. Permission-Based Authorization
Spatie Laravel Permission MUST provide the role and permission model for admin authorization.
Permissions MUST be the source of truth for authorization decisions. Every dashboard route MUST
be protected by permission middleware.

The sidebar, buttons, and actions MUST be hidden when the signed-in user lacks the corresponding
permission. Hidden UI MUST NOT be treated as security: server-side middleware and authorization
checks MUST independently enforce every protected operation. Roles MUST be custom groups of
permissions, and role implementation MUST use permission assignment rather than embedding
role-specific authorization logic in controllers or views.

### IV. Architecture and Data Reuse
Existing database tables and architecture MUST be reused where possible. New tables or migrations
are permitted only when existing models, relationships, or schema cannot satisfy the requirement.
Changes MUST preserve existing application behavior and avoid unnecessary rewrites.

### V. Review, Testing, and Incremental Delivery
Every implementation MUST be reviewed before application files are changed. Existing tests MUST be
run before and after implementation, and relevant new tests MUST cover changed behavior. Delivery
MUST preserve and continue admin account management, including Users, Roles, and Permissions.
Backend REST APIs required by the existing React website and Flutter mobile app are core project
capabilities and MUST be included when required by approved feature scope. Adding backend APIs
alone does not expand public website or mobile UI surfaces. Public website and mobile UI MUST
remain unchanged unless separately requested and explicitly bounded by the approved feature. The
feature MUST preserve all client surfaces and behavior outside that declared boundary.

## Technology and Scope Constraints

- The admin dashboard MUST use Laravel Blade, TailAdmin Laravel components and patterns, and the
  project's existing Laravel frontend toolchain.
- The visual palette MUST include deep DSF green `#126B36`, white cards, light grey backgrounds,
  and subtle shadows.
- Authorization MUST use Laravel middleware and Spatie Laravel Permission.
- Permissions MUST be the source of truth for admin authorization.
- Every dashboard route MUST use permission middleware.
- Sidebar links, buttons, and actions MUST be hidden when the signed-in user lacks the
  corresponding permission.
- Hidden UI MUST never replace server-side route or action authorization.
- Admin dashboard authorization MUST remain separate from normal user-facing features.
- Public website and mobile app changes are out of scope unless explicitly approved and bounded by
  a feature. This feature permits backend-supported integration of the existing React Shop, Cart,
  checkout/payment, and Orders screens while preserving their current designs. Unrelated React
  screens and Flutter UI remain out of scope; no new item-detail page/route or admin cart
  management is permitted.
- Feature implementation MUST include backend REST APIs required by the existing React website and
  Flutter mobile app when those APIs are part of approved feature requirements. Such API work MUST
  NOT modify public website or mobile UI unless separately requested and specifically scoped.
  Existing authentication behavior MUST remain unchanged. For this feature, authenticated cart and
  checkout APIs and their explicitly identified existing React customer screens are in scope.

## Development Workflow and Quality Gates

- Complete an implementation review before changing application source, route, component, test,
  deployment, or database artifacts.
- Run the existing test suite before implementation and after implementation.
- Add focused tests for new authorization, route protection, role-permission behavior, and
  account-management behavior when those behaviors change.
- Verify every dashboard route is permission-protected and that sidebar and action visibility
  match the signed-in user's permissions.
- Verify authentication compatibility, route middleware, sidebar permissions, responsive Blade
  views, and that public/mobile changes remain within the explicitly approved feature surface.
- Prefer the smallest complete change that satisfies the requirement and preserves existing
  architecture.

## Governance

This constitution supersedes conflicting development conventions. Amendments require a documented
change describing the affected principle or section, the rationale, and any migration impact.
Constitution versions use semantic versioning: a MAJOR change removes or redefines non-negotiable
principles; a MINOR change adds or materially expands a principle or section; a PATCH change
clarifies wording without changing governance intent.

All implementation plans and reviews MUST verify compliance with authentication preservation,
authorization, scope boundaries, visual requirements, architecture reuse, testing, and review gates.
Violations require either a constitution amendment or a revised implementation.

**Version**: 1.5.0 | **Ratified**: TODO(RATIFICATION_DATE): set the original adoption date |
**Last Amended**: 2026-12-03
