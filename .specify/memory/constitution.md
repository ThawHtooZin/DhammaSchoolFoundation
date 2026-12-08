<!--
Sync Impact Report:
- Version change: 1.6.0 -> 2.0.0
- Modified principles: II. Laravel Blade Admin and Visual Consistency (replaced TailAdmin and green-led visual requirements with the approved Tailwind CSS Swiss Modernist direction)
- Added sections: none
- Removed sections: none
- Follow-up TODOs: RATIFICATION_DATE remains unknown and requires the project's original adoption date.

**Amendment rationale**: Authorize the requested complete redesign of the authenticated admin
experience with Tailwind CSS and a Swiss Modernist visual system. Preserve DSF identity as a
restrained accent and retain all authentication, authorization, client-scope, and Flutter
requirements.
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
The admin dashboard MUST be implemented in Laravel Blade and use the project's existing Tailwind
CSS build pipeline. Its visual direction MUST follow Swiss Modernist principles: disciplined grids
and alignment, clear typographic hierarchy, restrained decoration, purposeful spacing, and readable
contrast. The palette MUST favor neutral paper/off-white, white, charcoal, and gray; DSF green
`#126B36` MAY be used as a restrained identity accent. Public website and mobile UI MUST remain unchanged unless an approved feature explicitly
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

### VI. Flutter Mobile Clean Architecture
When Flutter application work is within an approved feature scope, its code MUST use feature-first
Clean Architecture with Presentation, Domain, and Data layers. Dependencies MUST point from
Presentation to Domain and from Data to Domain; Domain MUST NOT depend on Flutter widgets, Dio,
Firebase, JSON serialization, HTTP clients, or other external frameworks. Presentation MUST contain
pages, widgets, UI state, and presentation-specific behavior. Domain MUST contain entities,
repository contracts, use cases, and business rules. Data MUST contain remote and local data
sources, API models, DTO conversion, and repository implementations. Pages and widgets MUST NOT
call APIs, Dio, Firebase, databases, or data sources directly, and business logic MUST NOT reside
in widgets.

Flutter code MUST be organized by business feature, not only by technical type. The recommended
top-level organization is:

```text
lib/
├── app/
├── config/
├── core/
├── routing/
├── shared/
└── features/
    ├── auth/
    ├── home/
    ├── activities/
    ├── announcements/
    ├── learn/
    ├── media/
    ├── management_guidebooks/
    ├── shop/
    ├── cart/
    ├── checkout/
    ├── payments/
    ├── orders/
    ├── account/
    └── about/
```

API-backed features SHOULD use `data/datasources`, `data/models`, `data/repositories`,
`domain/entities`, `domain/repositories`, `domain/usecases`, and
`presentation/pages`, `presentation/providers`, and `presentation/widgets` within each feature.
This keeps feature responsibilities together while maintaining the layer boundaries. Code MUST
only be placed in `core` or `shared` when it is genuinely reusable by multiple features.

The application MUST use `go_router` as its only application-level navigation system. All
application routes MUST be registered through a central router or route modules composed by it.
Raw `Navigator.push` and `Navigator.pop` MUST NOT be used for application-level route navigation.
The router MUST centrally handle public, authentication, protected, and guest-only routes;
authentication redirects; deep links; and route parameters.

Riverpod SHOULD be the primary state-management and dependency-injection solution. The project
MUST use one consistent primary state-management approach. Riverpod providers or notifiers SHOULD
manage API-driven and authentication state, feature workflows, loading, success, empty, and error
states, and dependency injection. `setState` MAY manage small local UI state such as password
visibility, expansion state, temporary selections, or animation state.

Dio SHOULD be used for HTTP communication in data-layer remote data sources. Widgets and pages
MUST access remote data through presentation and domain abstractions, not through Dio directly.

## Technology and Scope Constraints

- The admin dashboard MUST use Laravel Blade, Tailwind CSS, and the project's existing Laravel
  frontend toolchain.
- The admin visual system MUST follow Swiss Modernist principles, using a restrained neutral palette
  with DSF green `#126B36` available as a limited identity accent.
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
- Approved Flutter application changes MUST comply with Principle VI. This architecture guidance
  does not independently authorize changes to mobile UI; the affected surfaces and acceptance
  criteria MUST be included in the approved feature scope.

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
- For approved Flutter changes, verify feature and layer boundaries, central `go_router` routing,
  consistent state management, and that UI code does not access data sources directly.
- Prefer the smallest complete change that satisfies the requirement and preserves existing
  architecture.

## Governance

This constitution supersedes conflicting development conventions. Amendments require a documented
change describing the affected principle or section, the rationale, and any migration impact.
Constitution versions use semantic versioning: a MAJOR change removes or redefines non-negotiable
principles; a MINOR change adds or materially expands a principle or section; a PATCH change
clarifies wording without changing governance intent.

All implementation plans and reviews MUST verify compliance with authentication preservation,
authorization, scope boundaries, visual requirements, architecture reuse, Flutter architecture
when applicable, testing, and review gates. Violations require either a constitution amendment or a
revised implementation.

**Version**: 2.0.0 | **Ratified**: TODO(RATIFICATION_DATE): set the original adoption date |
**Last Amended**: 2026-12-08
