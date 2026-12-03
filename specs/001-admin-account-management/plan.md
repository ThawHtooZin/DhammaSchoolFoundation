# Implementation Plan: Management Access Dashboard

**Branch**: `001-admin-account-management` | **Date**: 2026-12-03 | **Spec**:
[spec.md](spec.md)

**Input**: Feature specification from `specs/001-admin-account-management/spec.md`

## Summary

Maintain the existing separate Laravel Blade dashboard for management accounts, normal-user
management, roles, and predefined permissions. Preserve the existing `users` and
`management_accounts` tables, models, management guard, and public/API authentication. Spatie
roles and predefined permissions apply only to management accounts.

Permissions will no longer be dashboard-managed records or a standalone dashboard area. They are
defined in application code/seeders, synchronized into authorization storage, and selected only
from role create/edit forms. Each form choice uses a friendly label grouped by module while the
technical identifier remains internal for middleware and server-side authorization.

Normal-user management remains limited to listing, searching, filtering, viewing, and editing
allowed details.

This revision adds a final visible terminology pass: the normal-user account area will be labeled
"User Management," and the management-account area will be labeled "Admin Management." These names
are presentation-only and do not alter account identities, database tables, models, guards, routes,
permission keys, or authorization behavior.

## Technical Context

**Language/Version**: PHP `^8.3`, Laravel `^13.17`

**Primary Dependencies**: Laravel Blade, Laravel session guards and middleware, Spatie Laravel
Permission, TailAdmin visual/layout reference, existing Laravel Sanctum API authentication

**Storage**: MySQL as configured in `backend/.env.example`; existing `users` and
`management_accounts` schemas remain unchanged for this terminology revision. Retain the current
Spatie role/permission tables with the management guard. Permission module and friendly-label
presentation metadata come from the predefined capability catalog rather than dashboard-editable
records.

**Testing**: PHPUnit/Laravel test runner; focused feature tests for separate guards, normal-user
listing and editing, management accounts, role/permission assignments, and route/sidebar authorization

**Target Platform**: Server-rendered admin dashboard in the existing Laravel backend

**Project Type**: Server-rendered web application

**Performance Goals**: Paginated search and filter across 1,000 normal users and management
accounts

**Constraints**: Preserve existing `App\Models\User`, `users` table, `web` guard, user provider,
password-reset broker, `/api/register`, `/api/login`, and Sanctum-protected `/api/user` and
`/api/logout`. Dashboard authentication is separate. No roles, permissions, or management fields
are added to `users`. TailAdmin contributes only visual/layout patterns; do not copy its app,
routes, database, environment, or authentication files.

**Scale/Scope**: Three management dashboard areas: normal users, management accounts, and roles.
Predefined permissions are managed only within the role create/edit interfaces. Excludes a
standalone permission page, permission CRUD, Activity Log, permanent normal-user deletion,
advanced polish, and unrelated features.

## Constitution Check

| Gate | Status | Rationale |
|------|--------|-----------|
| Existing public/API authentication preserved | Pass | Keep existing user model, `web` guard, Sanctum routes, and password broker |
| Dashboard identities separate | Pass | Dedicated `management_accounts` table and management guard |
| Roles only assigned to management accounts | Pass | `User` does not use `HasRoles`; `ManagementAccount` owns the role trait |
| Predefined permissions assigned to roles | Pass | Spatie role-permission relation uses synchronized predefined capability identifiers |
| Permission records not dashboard-managed | Pass | No dashboard permission routes/controllers/forms; role forms are the only assignment interface |
| Route and action authorization enforced server-side | Pass | Management authentication and permission middleware on every dashboard route |
| Sidebar/action visibility permission-filtered | Pass | Blade `@can` uses the management guard's resolved principal |
| Normal-user scope bounded | Pass | Listing, searching, filtering, viewing, and allowed edits only |
| Existing account data preserved | Pass | Existing `users` and `management_accounts` tables and rows remain unchanged |
| TailAdmin restricted to visual/layout source | Pass | Existing application and authentication architecture remain in place |
| Visible terminology-only scope | Pass | User-facing labels change without changing technical names or behavior |

## Project Structure

### Documentation (this feature)

```text
specs/001-admin-account-management/
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/
└── spec.md
```

### Source Code (repository root)

```text
backend/
├── app/
│   ├── Console/Commands/
│   ├── Http/Controllers/Admin/
│   ├── Http/Requests/Admin/
│   ├── Models/
│   │   ├── User.php
│   │   └── ManagementAccount.php
│   └── Providers/
├── config/
│   ├── auth.php
│   └── permission.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/admin/
│   ├── auth/
│   ├── users/
│   ├── management-accounts/
│   └── roles/
├── routes/web.php
└── tests/Feature/Admin/
```

**Structure Decision**: Keep all work in the existing `backend/` Laravel application. Add a
management guard/provider without changing the existing default `web` guard or Sanctum behavior.
Keep dashboard routes under `/admin` and dashboard views under
`backend/resources/views/admin/`. Use TailAdmin as visual/layout reference only.

Remove the standalone permission controller, permission request classes, permission views, permission
routes, sidebar entry, and dashboard permission tests or references. Retain only role create/edit
selection of synchronized predefined permissions.

Use "User Management" consistently for normal-user sidebar navigation, page titles, headings,
cards, breadcrumbs, and action descriptions. Use "Admin Management" consistently for dashboard
administrator-account sidebar navigation, page titles, headings, cards, breadcrumbs, and action
descriptions. Preserve all existing technical identifiers and route names.

The existing guest redirect behavior must remain unchanged for public requests and API routes.
Requests to protected `/admin` routes must redirect to the named management sign-in route
`admin.login`.

**Existing Schema Decision**: The prior dashboard setup established the `management_accounts`
table and `ManagementAccount` model. The current terminology revision does not rename tables,
modify migrations, or change either account model. Do not copy TailAdmin application files.

## Complexity Tracking

No constitution violations require justification.

## Post-Design Constitution Check

- Existing `users` table and public/API auth behavior preserved.
- Management accounts authenticate separately and exclusively enter dashboard routes.
- Spatie roles attach only to `ManagementAccount`; synchronized predefined permissions attach only
  to roles.
- No standalone permission CRUD or permission editing workflow remains.
- Visible account-area labels are presentation-only; technical routes, tables, models, guards,
  permission keys, and authorization behavior remain unchanged.
- Normal-user management does not add fields or relationships to the `users` table.
- Admin routes, Blade views, and permission checks are isolated to the Laravel backend.
- No Activity Log or permanent normal-user deletion is included.
