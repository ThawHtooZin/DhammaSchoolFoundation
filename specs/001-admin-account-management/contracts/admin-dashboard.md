# Admin Dashboard Contract

The dashboard is a server-rendered, isolated area. Public users continue using the existing
`web`/Sanctum authentication flow. Dashboard routes use a separate management session guard and
management account provider.

## Authentication Routes

| Area | Method | Route | Access |
|------|--------|-------|--------|
| Management sign-in form | GET | `/admin/login` | Guest to management guard |
| Management sign-in | POST | `/admin/login` | Guest to management guard |
| Management sign-out | POST | `/admin/logout` | Authenticated management account |

`/admin/login` must authenticate only a `ManagementAccount`; normal `User` credentials must not
authenticate to the management guard. Existing public login, registration, and API routes remain
unchanged.

## Visible Account-Area Terminology

| Existing account area | Required visible label | Preserved technical identifiers |
|-----------------------|------------------------|---------------------------------|
| Normal-user accounts | User Management | `users` table, `User` model, `/admin/users`, `users.*` permission keys |
| Dashboard management accounts | Admin Management | `management_accounts` table, `ManagementAccount` model, management guard, `/admin/management-accounts`, `management-accounts.*` permission keys |

These labels apply to the sidebar, page titles, breadcrumbs, headings, navigation cards, and
account-area action descriptions. They do not rename route URLs or route names, database tables,
models, guards, or permission identifiers.

## Route Permission Matrix

| Area | Method | Route | Required permission |
|------|--------|-------|---------------------|
| Normal user list | GET | `/admin/users` | `users.view` |
| Normal user detail | GET | `/admin/users/{user}` | `users.view` |
| Normal user update | PATCH | `/admin/users/{user}` | `users.update` |
| Management account list | GET | `/admin/management-accounts` | `management-accounts.view` |
| Management account create | POST | `/admin/management-accounts` | `management-accounts.create` |
| Management account detail | GET | `/admin/management-accounts/{account}` | `management-accounts.view` |
| Management account update | PATCH | `/admin/management-accounts/{account}` | `management-accounts.update` |
| Assign management account roles | PUT | `/admin/management-accounts/{account}/roles` | `management-accounts.assign-roles` |
| Role list | GET | `/admin/roles` | `roles.view` |
| Create role | POST | `/admin/roles` | `roles.create` |
| Update role | PATCH | `/admin/roles/{role}` | `roles.update` |
| Delete role | DELETE | `/admin/roles/{role}` | `roles.delete` |
| Role create form | GET | `/admin/roles/create` | `roles.create` |
| Role edit form with permission choices | GET | `/admin/roles/{role}/edit` | `roles.update|roles.assign-permissions` |
| Role permission assignments | PUT | `/admin/roles/{role}/permissions` | `roles.assign-permissions` |

There is intentionally no `/admin/permissions` route or permission create, detail, edit, update, or
delete route.

## Operation Rules

- Every protected dashboard route requires `auth:management` and its matching permission
  middleware.
- Every mutating operation is authorized server-side, independently of interface visibility.
- Blade sidebar links and action controls use `@can` with the same technical permission names.
- Role forms list synchronized predefined capabilities, with friendly labels grouped by module.
- Technical names are not entered or displayed as editable permission data in dashboard forms.
- Roles can be assigned only to `ManagementAccount`, never to `User`.
- Permissions are assigned to roles only; direct per-account permissions are not used.
- A role assigned to a management account cannot be deleted.
- Permission CRUD is unavailable to dashboard users.
- Permission synchronization is performed from code or seeders.
- Normal-user management is limited to listing, searching, filtering by registration date,
  viewing, and editing allowed details.
- Public `/api/register`, `/api/login`, `/api/user`, and `/api/logout` behavior remains unchanged.
