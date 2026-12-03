# Quickstart Validation

## Prerequisites

- PHP 8.3 dependencies installed for `backend`
- Existing MySQL database configured in `backend/.env`
- Existing database migrated
- Spatie Laravel Permission installed
- TailAdmin visual assets adapted into backend-specific Blade views

## Baseline

From `backend/`:

```powershell
composer test
```

Existing public registration, login, current-user, and logout tests must pass before and after the
dashboard changes.

## Safe First Management Account Setup

Seed only the baseline permissions and administrator role:

```powershell
php artisan db:seed --class=AdminAccessSeeder
```

Then explicitly create the first management account using the documented interactive command:

```powershell
php artisan management:create-admin
```

The command prompts for the management account identity and credentials. It must not select or
promote a normal user or arbitrarily grant administrator access during routine seeding.

## Access Boundary Validation

1. Sign in at `/admin/login` with the explicitly created management account.
   - It reaches the dashboard only when its assigned role grants the requested permissions.
2. Sign in through the existing public login as a normal user.
   - The public flow remains unchanged.
   - The normal user is denied access to `/admin` routes.
3. Use a management account without `users.view`.
   - The user navigation is hidden.
   - A direct request to `/admin/users` is denied.
4. Verify the legacy `staff` rows remain available after the table is renamed to
   `management_accounts`.

## Normal User Management

1. Search normal users by name/email and filter them by registration date.
2. View and edit a normal user's allowed identity fields.
3. Verify normal-user administration does not add dashboard roles or management fields to the
   existing public-user identity.

## Management Accounts and Roles

1. Create and edit a management account and assign a role.
2. Verify a normal `User` cannot be assigned a dashboard role.
3. Create and edit roles, then assign predefined permissions to each role.
4. Verify role forms show friendly permission labels grouped by module.
5. Verify technical permission names remain internal and are not editable dashboard fields.
6. Verify `/admin/permissions` and all permission CRUD routes return not-found or are absent.
7. Re-run permission synchronization and verify the role form has no stale or duplicate choices.
8. Verify a role assigned to a management account cannot be deleted.
9. Verify all sidebar and action visibility matches permission middleware on direct route requests.

## Account-Management Terminology

1. Verify the sidebar labels the existing normal-user section “User Management”.
2. Verify the sidebar labels the existing dashboard management-account section “Admin Management”.
3. Review each account-area page title, breadcrumb, heading, navigation card, and action description
   for consistent visible terminology.
4. Verify `/admin/users` and `/admin/management-accounts` route URLs, route names, permission keys,
   table names, model names, and the management guard remain unchanged.
5. Re-run the public login/register, API authentication, management sign-in, and route authorization
   tests to confirm this presentation-only change does not affect authentication or access.

## Focused Regression Commands

```powershell
php artisan test tests/Feature/UserAuthenticationTest.php
php artisan test tests/Feature/Admin
composer test
```

Do not run frontend build optimization or unrelated end-to-end validation as part of this MVP.
