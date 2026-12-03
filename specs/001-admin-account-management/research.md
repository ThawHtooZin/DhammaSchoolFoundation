# Research

## Decision: Keep public users and dashboard accounts separate

**Rationale:** Existing public identity and authentication use `App\Models\User` and the `users`
table. Dashboard privileges must not be reachable through the public account flow. Dashboard
authentication therefore uses a distinct management account model, table, guard, and provider.

**Alternatives considered:** Adding roles to `User` was rejected because it permits normal users
to enter the dashboard authorization domain and changes the existing identity model.

## Decision: Replace the legacy staff-table concept with management accounts

**Rationale:** The repository contains a `staff` table and `Staff` authenticatable model. A
prior dashboard-setup decision established a forward migration to rename `staff` to
`management_accounts` and preserve all rows and password hashes. The existing model is
`ManagementAccount`. This terminology-only revision leaves the already established table and model
unchanged.

**Alternatives considered:** Dropping the staff table or rewriting historical migrations was
rejected in the original dashboard setup. Renaming the established table or model again for display
terminology is also rejected.

## Decision: Use a dedicated management session guard and provider

**Rationale:** The existing `web` guard and provider remain unchanged. A `management` guard backed
by `ManagementAccount` isolates dashboard sessions and identity resolution.

**Alternatives considered:** Reusing the public `web` guard for dashboard pages was rejected
because any normal user authenticated through that guard could be mistaken for an administrator.

## Decision: Use Spatie roles and permissions only for management accounts

**Rationale:** The `ManagementAccount` model uses Spatie's role capability with the management
guard. Roles own permissions, and permissions control route/action authorization.

**Alternatives considered:** Assigning roles directly to normal users or implementing a custom
authorization schema was rejected.

## Decision: Make permissions a predefined synchronized capability catalog

**Rationale:** Permission capabilities are application concerns, not administrator-managed
content. A code-owned catalog provides stable technical identifiers, friendly display labels,
module grouping, and repeatable seeding. The synchronization process validates unique names and
creates or updates only authorization records needed by the catalog.

**Alternatives considered:** Dashboard permission CRUD was rejected because it allows routine
administrators to alter authorization identifiers and creates drift between middleware, routes,
seed data, and UI. A standalone permission index was rejected as redundant once role forms provide
the assignment interface.

## Decision: Keep technical identifiers and presentation metadata separate

**Rationale:** Technical names such as capability identifiers remain the values used by route
middleware, sidebar checks, and action checks. Friendly labels and module names belong to the
predefined catalog and may be shown in role create/edit forms without becoming editable dashboard
fields.

**Alternatives considered:** Letting administrators rename technical identifiers or edit module
metadata was rejected because route and action authorization would become inconsistent.

## Decision: Separate visible account labels from technical account names

**Rationale:** “User Management” and “Admin Management” improve dashboard terminology without
requiring changes to account data or technical architecture. The existing `users` and
`management_accounts` tables, `User` and `ManagementAccount` models, management guard, routes,
and permission keys remain unchanged.

**Alternatives considered:** Renaming technical tables, models, guards, or routes was rejected
because this revision changes presentation terminology only and would create unnecessary migration,
authentication, and authorization risk.

## Decision: Use TailAdmin as a visual/layout source only

**Rationale:** The existing backend remains the application boundary. Required dashboard layout
patterns and styles are adapted into admin-specific Blade views.

**Alternatives considered:** Copying TailAdmin `app/`, route, database, environment, or
authentication files into the backend was rejected.

## Repository Verification

- Composer constrains PHP to `^8.3` and Laravel to `^13.17`.
- `backend/.env.example` configures MySQL on `127.0.0.1:3306`, database `backend`.
- The existing public/API flow uses `App\Models\User`, the `web` session guard, the `users`
  Eloquent provider, and its password-reset broker.
- Sanctum `^4.0` is installed and used by `auth:sanctum` for `/api/user` and `/api/logout`.
- The repository has an existing `staff` migration and `Staff` model. New migrations must preserve
  existing staff rows and replace the old model concept with `ManagementAccount`.
