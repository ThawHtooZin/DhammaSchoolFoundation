# Tasks: Management Access Dashboard

**Input**: Design documents from `/specs/001-admin-account-management/`

**Prerequisites**: plan.md, spec.md, research.md, data-model.md, contracts/

**Scope**: Update only the existing normal-user, management-account, and role-management feature.
Permissions are predefined application capabilities synchronized from code or seeders and can be
assigned only through role create/edit forms.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Tasks touch different files and have no dependency on another incomplete task.
- **[Story]**: US1, US2, or US3.
- Every task includes an exact repository-relative file path.

## Phase 1: Setup

- [X] T001 Run the existing backend test suite from `backend/composer.json` and record the baseline
  public login/register, API authentication, and management-account results.
- [X] T002 Verify `spatie/laravel-permission` is available in `backend/composer.json` and
  `backend/config/permission.php` is configured for the management guard.
- [X] T003 [P] Review existing dashboard layout and route structure in
  `backend/resources/views/admin/`, `backend/resources/views/layouts/admin-sidebar.blade.php`, and
  `backend/routes/web.php` before revisions.

---

## Phase 2: Foundational Architecture

**Purpose**: Establish separate management identities, predefined authorization data, guards, and
server-side authorization before story implementation.

**CRITICAL**: No user story work can begin until this phase is complete.

- [X] T004 Add or verify the reversible forward migration that renames legacy `staff` to
  `management_accounts` while preserving rows and password hashes in
  `backend/database/migrations/2026_12_03_000000_rename_staff_to_management_accounts.php`.
- [X] T005 Update `backend/app/Models/ManagementAccount.php` to authenticate through
  `management_accounts`, use Spatie `HasRoles`, and never add roles or permissions to
  `backend/app/Models/User.php`.
- [X] T006 Configure a separate `management` session guard and `management_accounts` provider in
  `backend/config/auth.php` while leaving the `web` guard and public/API providers unchanged.
- [X] T007 Register the management guard with Spatie and register permission middleware aliases in
  `backend/bootstrap/app.php`; preserve public and API guest behavior.
- [X] T008 Define the complete predefined permission catalog in code or seeders, including stable
  technical keys, friendly labels, and module names, in
  `backend/database/seeders/AdminAccessSeeder.php`.
- [X] T009 Implement safe, repeatable synchronization of the predefined catalog in
  `backend/database/seeders/AdminAccessSeeder.php`: validate unique technical keys, create only
  missing catalog permissions, and remove or deactivate stale application permissions without
  exposing permission editing in the dashboard.
- [X] T010 Keep technical permission names internal to middleware, route guards, and action checks;
  use `@can` technical keys only and never display or accept them as editable permission fields in
  `backend/routes/web.php`, `backend/resources/views/layouts/admin-sidebar.blade.php`, and
  `backend/app/Http/Controllers/Admin/`.
- [X] T011 Create the administrator role only from the synchronized catalog in
  `backend/database/seeders/AdminAccessSeeder.php`; do not assign the role during routine seeding.
- [X] T012 Preserve an explicit first-management-account provisioning command in
  `backend/app/Console/Commands/CreateManagementAdmin.php` and document
  `php artisan management:create-admin` in `backend/README.md`.
- [X] T013 Remove permission CRUD request classes, controller, routes, views, and test references
  from `backend/app/Http/Requests/Admin/`, `backend/app/Http/Controllers/Admin/`,
  `backend/resources/views/admin/`, `backend/routes/web.php`, and
  `backend/tests/Feature/Admin/`.
- [X] T014 Remove the standalone Permissions link and `permissions.*` sidebar entry from
  `backend/resources/views/layouts/admin-sidebar.blade.php`.
- [X] T015 Add baseline tests for separate management authentication and unchanged public/API
  authentication in `backend/tests/Feature/Admin/ManagementAuthenticationTest.php` and
  `backend/tests/Feature/UserAuthenticationTest.php`.

**Checkpoint**: Separate identities and synchronization foundations are ready; dashboard role
implementation can begin.

---

## Phase 3: User Story 1 - Manage Normal Users (Priority: P1) - MVP

**Goal**: Authorized management accounts can list, search, filter, view, and edit allowed normal-user
details without assigning dashboard roles or permissions.

**Independent Test**: A permitted management account can search and filter one of 1,000 normal
users, view it, and update allowed details without creating a role or permission relationship.

### Tests for User Story 1

- [X] T016 [P] [US1] Test name/email search and registration-date filtering in
  `backend/tests/Feature/Admin/NormalUserManagementTest.php`.
- [X] T017 [P] [US1] Test normal-user detail and allowed updates while asserting no dashboard role
  or permission assignment path exists in
  `backend/tests/Feature/Admin/NormalUserManagementTest.php`.
- [X] T018 [P] [US1] Test normal `User` credentials and public sessions cannot access protected
  dashboard routes in `backend/tests/Feature/Admin/ManagementAuthenticationTest.php`.

### Implementation for User Story 1

- [X] T019 [P] [US1] Create allowed normal-user update validation in
  `backend/app/Http/Requests/Admin/UpdateNormalUserRequest.php`.
- [X] T020 [US1] Implement paginated search, registration-date filtering, viewing, and allowed edits
  in `backend/app/Http/Controllers/Admin/NormalUserController.php`.
- [X] T021 [US1] Add searchable normal-user list and registration-date controls in
  `backend/resources/views/admin/users/index.blade.php`.
- [X] T022 [US1] Add normal-user detail and edit views with no role or permission controls in
  `backend/resources/views/admin/users/show.blade.php` and
  `backend/resources/views/admin/users/edit.blade.php`.
- [X] T023 [US1] Protect normal-user list, detail, and update routes with `auth:management` and
  matching `users.*` permission middleware in `backend/routes/web.php`.
- [X] T024 [US1] Hide normal-user navigation and actions with matching Blade `@can` checks in
  `backend/resources/views/admin/users/` and
  `backend/resources/views/layouts/admin-sidebar.blade.php`.

**Checkpoint**: User Story 1 is independently functional and normal users never receive dashboard
roles or permissions.

---

## Phase 4: User Story 2 - Manage Management Accounts (Priority: P1)

**Goal**: Management accounts can sign in separately and receive roles without role assignment to
normal users.

**Independent Test**: Management-account login works; public-user credentials fail at `/admin`;
creating or editing a management account can assign roles, but assigning a role to `User` is
unavailable and rejected.

### Tests for User Story 2

- [X] T025 [P] [US2] Test management sign-in, sign-out, and rejection of normal-user credentials in
  `backend/tests/Feature/Admin/ManagementAuthenticationTest.php`.
- [X] T026 [P] [US2] Test management-account list, create, update, and role assignment in
  `backend/tests/Feature/Admin/ManagementAccountTest.php`.
- [X] T027 [P] [US2] Test roles are assigned only to `ManagementAccount` and cannot be assigned to
  normal `User` records in `backend/tests/Feature/Admin/ManagementAccountTest.php`.

### Implementation for User Story 2

- [X] T028 [P] [US2] Create management login validation in
  `backend/app/Http/Requests/Admin/ManagementLoginRequest.php`.
- [X] T029 [P] [US2] Create management-account create/update validation in
  `backend/app/Http/Requests/Admin/StoreManagementAccountRequest.php` and
  `backend/app/Http/Requests/Admin/UpdateManagementAccountRequest.php`.
- [X] T030 [US2] Implement dedicated management sign-in and sign-out in
  `backend/app/Http/Controllers/Admin/ManagementAuthController.php` without changing
  `backend/app/Http/Controllers/Api/AuthController.php`.
- [X] T031 [US2] Implement management-account listing, creation, update, and role assignment only for
  `ManagementAccount` in `backend/app/Http/Controllers/Admin/ManagementAccountController.php`.
- [X] T032 [US2] Add management-account list, create, detail, and edit Blade views in
  `backend/resources/views/admin/auth/login.blade.php` and
  `backend/resources/views/admin/management-accounts/`.
- [X] T033 [US2] Protect management-account and authentication routes with `auth:management` and
  corresponding permission middleware in `backend/routes/web.php`.
- [X] T034 [US2] Hide management-account navigation and role controls with Blade `@can` checks in
  `backend/resources/views/admin/management-accounts/` and
  `backend/resources/views/layouts/admin-sidebar.blade.php`.

**Checkpoint**: Management accounts use the dedicated guard and receive roles; normal users remain
outside the role system.

---

## Phase 5: User Story 3 - Manage Roles and Predefined Permissions (Priority: P1)

**Goal**: Administrators can create and edit roles, choose predefined permissions from friendly
module-grouped controls, and have route/sidebar/action access enforce those assignments.

**Independent Test**: An administrator assigns predefined permissions and a role to a management
account; the account sees only matching navigation/actions and direct unauthorized route requests
are denied.

### Tests for User Story 3

- [X] T035 [P] [US3] Test role create, update, delete, assigned-account protection, and role
  confirmation behavior in `backend/tests/Feature/Admin/RoleManagementTest.php`.
- [X] T036 [P] [US3] Test predefined permission synchronization, friendly labels, module grouping,
  and duplicate or invalid key rejection in
  `backend/tests/Feature/Admin/RoleManagementTest.php`.
- [X] T037 [P] [US3] Test role-permission assignment and removal through role create/edit operations
  in `backend/tests/Feature/Admin/RoleManagementTest.php`.
- [X] T038 [P] [US3] Test permission CRUD routes and standalone permission pages are absent and
  dashboard administrators cannot create, edit, or delete permission definitions in
  `backend/tests/Feature/Admin/AdminAuthorizationTest.php`.
- [X] T039 [P] [US3] Test route middleware denies missing permissions and Blade `@can` hides
  unauthorized sidebar links and action buttons in
  `backend/tests/Feature/Admin/AdminAuthorizationTest.php`.
- [X] T040 [P] [US3] Test changing a signed-in management account role updates subsequent route and
  UI authorization in `backend/tests/Feature/Admin/AdminAuthorizationTest.php`.

### Implementation for User Story 3

- [X] T041 [P] [US3] Create role name and permission-ID validation in
  `backend/app/Http/Requests/Admin/StoreRoleRequest.php` and
  `backend/app/Http/Requests/Admin/UpdateRoleRequest.php`; accept only synchronized management
  permission IDs.
- [X] T042 [US3] Implement role listing, creation, editing, deletion protection, and
  predefined-permission assignment in `backend/app/Http/Controllers/Admin/RoleController.php`.
- [X] T043 [US3] Load the predefined synchronized permissions in role create/edit controller methods
  and group them by module for display in
  `backend/app/Http/Controllers/Admin/RoleController.php`.
- [X] T044 [US3] Add grouped permission checkboxes with friendly labels and module headings to role
  create/edit forms in `backend/resources/views/admin/roles/create.blade.php` and
  `backend/resources/views/admin/roles/edit.blade.php`.
- [X] T045 [US3] Submit only selected predefined permission IDs when creating or updating a role;
  keep technical keys absent from the displayed form in
  `backend/resources/views/admin/roles/create.blade.php`,
  `backend/resources/views/admin/roles/edit.blade.php`, and
  `backend/app/Http/Controllers/Admin/RoleController.php`.
- [X] T046 [US3] Add role list and deletion confirmation/reassignment guidance in
  `backend/resources/views/admin/roles/index.blade.php`.
- [X] T047 [US3] Keep role routes protected by `auth:management` and specific `roles.*` permission
  middleware in `backend/routes/web.php`; do not add any `/admin/permissions` route.
- [X] T048 [US3] Gate all remaining role sidebar links, buttons, and action controls with matching
  technical-key Blade `@can` checks in
  `backend/resources/views/layouts/admin-sidebar.blade.php` and
  `backend/resources/views/admin/roles/`.
- [X] T049 [US3] Verify every dashboard route and mutating action has independent server-side
  authorization middleware in `backend/routes/web.php` and
  `backend/app/Http/Controllers/Admin/`; hidden UI is never the sole security control.

**Checkpoint**: Roles assign synchronized predefined permissions, management accounts receive
roles, and unauthorized routes/actions/sidebar controls are denied or hidden.

---

## Phase 6: Polish & Cross-Cutting Concerns

- [X] T050 Add or update a permission synchronization/role-form section in
  `specs/001-admin-account-management/quickstart.md`.
- [X] T051 Verify public login/register and `/api/register`, `/api/login`, `/api/user`,
  `/api/logout` behavior remains unchanged by running
  `backend/tests/Feature/UserAuthenticationTest.php` and the existing API test suite.
- [X] T052 Verify management-account authentication remains separate from public authentication by
  running `backend/tests/Feature/Admin/ManagementAuthenticationTest.php`.
- [X] T053 Run focused admin tests with `php artisan test tests/Feature/Admin` from `backend/`.
- [X] T054 Run the complete backend suite with `composer test` from `backend/`.
- [X] T055 Remove stale permission CRUD, permission metadata editor, and standalone permission
  navigation references from source, tests, and feature documentation.
- [X] T056 Run quickstart validation from
  `specs/001-admin-account-management/quickstart.md` and confirm no unrelated dashboard features
  changed.
- [X] T057 Replace role permission checkboxes with compact module cards or collapsible sections,
  add per-module select-all controls and a live selected-permission count in
  `backend/resources/views/admin/roles/partials/permission-manager.blade.php`,
  `backend/resources/views/admin/roles/create.blade.php`, and
  `backend/resources/views/admin/roles/edit.blade.php`.
- [X] T058 Add responsive permission-manager styling and role-form assertions for friendly labels,
  grouped modules, select-all controls, and hidden technical permission names in
  `backend/resources/views/admin/layouts/app.blade.php` and
  `backend/tests/Feature/Admin/RoleManagementTest.php`.
- [X] T059 Update sidebar labels, account-area page titles, headings, dashboard cards, role copy,
  and permission-module display names to “User Management” and “Admin Management” without
  changing technical names in `backend/resources/views/layouts/admin-sidebar.blade.php`,
  `backend/resources/views/admin/`, and `backend/app/Support/PermissionCatalog.php`.
- [X] T060 Add regression assertions for friendly account-area labels and unchanged named routes
  in `backend/tests/Feature/Admin/AdminAuthorizationTest.php`,
  `backend/tests/Feature/Admin/ManagementAccountTest.php`,
  `backend/tests/Feature/Admin/NormalUserManagementTest.php`, and
  `backend/tests/Feature/Admin/RoleManagementTest.php`.

---

## Dependencies & Execution Order

- **Phase 1** has no dependencies and can start immediately.
- **Phase 2** depends on Phase 1 and blocks all user stories.
- **US1** depends on the management guard and can proceed after Phase 2.
- **US2** depends on the separate management model and guard and can proceed after Phase 2.
- **US3** depends on synchronized predefined permissions and the role relation, plus management
  authentication.
- **Polish** depends on all desired user stories completing.

US1, US2, and US3 can proceed independently after Phase 2, but route and sidebar integration must
use the same technical permission keys.

## Parallel Opportunities

- T003 and T004-T006 can proceed once existing structure and schema are confirmed.
- Test tasks T016-T018, T025-T027, and T035-T040 are independent files and can be written together.
- Normal-user views T021-T022 and normal-user validation T019 can proceed independently.
- Management-account views T032 and validation T028-T029 can proceed independently.
- Role views T044-T046 and role validation T041 can proceed independently.

## Parallel Example: User Story 3

```text
T035 Test role create/update/delete
T036 Test permission synchronization
T037 Test role-permission assignment
T038 Test absence of permission CRUD
T039 Test route and sidebar authorization
T040 Test live role-change authorization
T044 Add grouped role-form permission checkboxes
T047 Add role route middleware
T048 Add role sidebar/action visibility
```

---

## Implementation Strategy

### MVP First

1. Complete T001-T015 setup and foundational architecture.
2. Implement and validate US1 (T016-T024).
3. Implement and validate US2 (T025-T034).
4. Implement and validate US3 (T035-T049).
5. Run T050-T056 and stop after the existing feature checkpoint.

### Suggested MVP Scope

The smallest complete revision is Phase 2 plus US1 and US2, proving authentication and account
management remain intact. Full MVP completion includes US3 and the removal of standalone permission
management workflows.

## Notes

- [P] tasks use different files and have no incomplete-task dependency.
- Permission technical names are internal middleware identifiers, not editable dashboard fields.
- Permissions are synchronized from code/seeders and assigned only to roles.
- Roles are assigned only to management accounts.
- Hidden UI never replaces server-side route/action authorization.
- Existing public login/register, API authentication, `web` guard, and management authentication
  remain unchanged.
