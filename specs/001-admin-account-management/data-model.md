# Data Model

## Normal User

The existing `App\Models\User` and `users` table remain the source of truth for public users.
Existing identity and authentication columns, including `name`, `email`, and `password`, are not
replaced. The model does not use Spatie's `HasRoles` trait and has no dashboard role or permission
relationship.

**Rules:**

- Normal-user administration is limited to listing, searching, filtering by registration date,
  viewing, and editing allowed details.
- Normal users have no dashboard role or permission relationship.

## Management Account

Separate dashboard identity stored in the existing `management_accounts` table. Its table name and
structure are unchanged by this terminology revision.

**Fields:** Existing staff identity fields `id`, `name`, `email`, `password`, `remember_token`,
`created_at`, and `updated_at`.

**Relationships:**

- Uses its own Eloquent provider and session guard named `management`.
- Has roles through Spatie model-role pivots.

**Rules:**

- Management account email remains unique within this table.
- Public users never authenticate as management accounts.
- Initial administrator assignment requires an explicit provisioning command or configuration.

## Role

Provided by Spatie Laravel Permission, using `guard_name = management`.

**Fields:** `id`, `name`, `guard_name`, timestamps.

**Relationships:**

- Has many permissions through Spatie role-permission pivots.
- Has many management accounts through Spatie model-role pivots.
- Has no relation to normal users.

**Rules:**

- A role can be deleted only when no management account is assigned to it.
- Role deletion requires explicit confirmation.

## Permission

Provided by Spatie Laravel Permission, using `guard_name = management`.

**Fields:** `id`, `name`, `guard_name`, and timestamps.

The cataloged presentation properties are friendly label and module name. They are not user-editable
dashboard fields; they may be supplied by code or seeder metadata for role-form grouping.

**Relationships:**

- Belongs to roles through Spatie role-permission pivots.
- Is not assigned directly to normal users or management accounts.

**Rules:**

- Permission technical names remain the authorization source of truth.
- Friendly labels and module grouping are presentation metadata from the predefined catalog.
- Dashboard administrators cannot create, edit, rename, or delete permission records.
- Permission records are synchronized from code or seeders.
- Permissions are assigned to roles only and are never assigned directly to management accounts.
- Synchronization must reject duplicate or invalid capability identifiers.

## Dashboard Authentication

- The existing `web` guard and its `users` provider remain configured for normal users and current
  public/API login behavior.
- A separate `management` session guard uses the `management_accounts` provider.
- `/admin/login` authenticates only management accounts.
- Every protected dashboard route requires `auth:management` and the matching permission.

## Presentation Terminology

“User Management” and “Admin Management” are visible labels for the existing normal-user and
management-account areas. They are presentation metadata only and do not create or alter entities,
fields, relationships, tables, models, guards, or authorization identifiers.
