<!--
Sync Impact Report:
- Version change: 1.0.0 -> 1.1.0
- Modified principles: I. Authentication Preservation (expanded compatibility wording);
  II. Laravel Blade Admin and Visual Consistency (expanded scope boundary);
  III. Permission-Based Authorization (expanded route and UI requirements)
- Added sections: none
- Removed sections: none
- Follow-up TODOs: RATIFICATION_DATE requires the project's actual adoption date.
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
shadows. Existing public website pages and mobile app pages MUST NOT be changed.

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
MUST start with admin account management and build Users, Roles, Permissions, and Activity Log
without expanding public or mobile surfaces.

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
- Public website pages and mobile app pages are out of scope and MUST remain unchanged.
- The initial implementation scope MUST be admin account management: Users, Roles, Permissions,
  and Activity Log.

## Development Workflow and Quality Gates

- Complete an implementation review before changing application source, route, component, test,
  deployment, or database artifacts.
- Run the existing test suite before implementation and after implementation.
- Add focused tests for new authorization, route protection, role-permission behavior, and
  account-management behavior when those behaviors change.
- Verify every dashboard route is permission-protected and that sidebar and action visibility
  match the signed-in user's permissions.
- Verify authentication compatibility, route middleware, sidebar permissions, responsive Blade
  views, and unchanged public/mobile surfaces before completion.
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

**Version**: 1.1.0 | **Ratified**: TODO(RATIFICATION_DATE): set the original adoption date |
**Last Amended**: 2026-12-03
