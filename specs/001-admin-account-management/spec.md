# Feature Specification: Management Access Dashboard

**Feature Branch**: `001-admin-account-management`

**Created**: 2026-12-03

**Status**: Draft

**Input**: Naming and UI terminology revision for the existing admin account-management feature.
Rename visible “Users” terminology to “User Management” and visible “Management Accounts”
terminology to “Admin Management” throughout the dashboard while preserving all technical names,
tables, routes, permission keys, authentication, and authorization behavior.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Manage Normal User Accounts (Priority: P1)

A dashboard administrator searches and filters normal user accounts, reviews them, and updates
allowed account details. Normal users remain distinct from dashboard management accounts and never
receive dashboard roles.

**Why this priority**: Administrators need to manage the public user population without changing
the public authentication system or mixing those identities with dashboard access.

**Independent Test**: A management account with the appropriate permission can search, filter,
view, and update allowed details for a normal user. No role or permission is associated with the
normal user.

**Acceptance Scenarios**:

1. **Given** a management account with normal-user viewing access, **When** it opens the user list, **Then** it
   can search by name or email and filter by registration date.
2. **Given** a normal user in the list, **When** an authorized management account views or edits
   that user, **Then** it can update the allowed normal-user details without assigning dashboard
   roles or permissions.
3. **Given** a normal user authenticating through the existing public flow, **When** the user
   accesses a dashboard route, **Then** dashboard access is denied.

---

### User Story 2 - Manage Dashboard Accounts (Priority: P1)

A dashboard administrator creates, views, and edits separate management accounts and assigns roles
to those accounts. Management accounts use a dedicated dashboard sign-in and are the only account
type allowed to enter the admin dashboard.

**Why this priority**: A separate management identity boundary prevents normal users from gaining
dashboard access through the public authentication flow or user-role assignments.

**Independent Test**: A management account can authenticate through the dashboard entry point,
while a normal user cannot; roles can be assigned only to management accounts.

**Acceptance Scenarios**:

1. **Given** a management account, **When** it signs in through the dashboard sign-in, **Then**
   it is authenticated using the management-account identity and can access permitted dashboard
   pages.
2. **Given** a normal user, **When** it signs in through public login or requests an admin page,
   **Then** the existing public authentication remains unchanged and dashboard access is denied.
3. **Given** an authorized administrator, **When** it creates or edits a management account,
   **Then** the account is stored separately from normal users and may be assigned one or more
   roles.
4. **Given** an authorized administrator, **When** it attempts to assign a role to a normal user,
   **Then** the operation is not available and no role assignment is created for that user.
5. **Given** the initial deployment, **When** baseline access data is seeded, **Then** permissions
   and the administrator role are created but no account is automatically granted administrator
   access. Initial management access requires an explicit command or configuration for a specified
   management account.

---

### User Story 3 - Manage Roles, Permissions, and Dashboard Access (Priority: P1)

A dashboard administrator creates and edits roles, assigns predefined permissions to roles, and
sees only dashboard navigation and actions allowed by the assigned permissions. The permission
choices in role forms are friendly, module-grouped labels backed by stable technical capability
names that are not directly edited or exposed as permission records in the dashboard.

**Why this priority**: Permissions define the actual dashboard access boundary, and custom roles
allow management accounts to receive only the capabilities they need.

**Independent Test**: An administrator can create a role, select predefined module permissions,
assign the role to a management account, and verify both navigation visibility and direct-route
enforcement.

**Acceptance Scenarios**:

1. **Given** an administrator with role-management permission, **When** it creates or edits a role,
   **Then** it can set the role name and assigned permissions.
2. **Given** a role with assigned management accounts, **When** an administrator attempts to delete
   it, **Then** deletion is rejected until management accounts are reassigned.
3. **Given** a role without assigned management accounts, **When** an administrator deletes it,
   **Then** explicit confirmation is required.
4. **Given** an administrator with role-management access, **When** it opens a role create or edit
   form, **Then** predefined permissions are displayed with friendly labels grouped by module.
5. **Given** a predefined permission, **When** a dashboard administrator attempts to create,
   edit, delete, or open a standalone permission-management page, **Then** no such dashboard action
   or page is available.
6. **Given** a permission synchronized from code or seeding, **When** a role form is opened,
   **Then** the permission is available for assignment without exposing or requiring a technical
   identifier to be entered.
7. **Given** a signed-in management account without a permission, **When** the dashboard renders,
   **Then** related sidebar links and action controls are hidden.
8. **Given** a signed-in management account without a route or action permission, **When** it
   directly requests that route or submits that action, **Then** server-side authorization denies
   the request.

---

### User Story 4 - Consistent Account-Management Terminology (Priority: P2)

An authorized dashboard administrator uses consistent visible terminology while managing public
user records and dashboard administrator accounts. The normal-user area is presented as “User
Management,” and the management-account area is presented as “Admin Management.”

**Why this priority**: Clear, consistent naming helps administrators understand the two account
areas without changing underlying account types or access behavior.

**Independent Test**: An authorized dashboard administrator can navigate both account areas and
find matching labels across the sidebar, pages, breadcrumbs, headings, cards, and actions, while
all existing routes and authorization continue to work.

**Acceptance Scenarios**:

1. **Given** the dashboard sidebar, **When** it displays account-management navigation, **Then**
   normal-user navigation is labeled “User Management” and dashboard administrator navigation is
   labeled “Admin Management.”
2. **Given** any page or component in the normal-user area, **When** visible UI text describes the
   area, **Then** it consistently uses “User Management” rather than the generic “Users” label.
3. **Given** any page or component in the dashboard administrator-account area, **When** visible UI
   text describes the area, **Then** it consistently uses “Admin Management” rather than
   “Management Accounts.”
4. **Given** this terminology-only revision, **When** routes, permission keys, authentication,
   authorization, or account data are used, **Then** no technical names or behavior are changed.

---

### Edge Cases

- A normal user has no dashboard role and is denied access even if authenticated through the public
  flow.
- Existing records in the legacy `staff` table are preserved when the table is transitioned to the
  new management-account table.
- A management account role is changed while signed in; subsequent requests reflect the current
  permission assignments.
- A role remains undeletable while at least one management account is assigned to it.
- A predefined permission is removed or renamed in code or seeding; the synchronization process
  does not leave stale dashboard permission choices or editable permission records.
- A technical permission identifier is missing or duplicated in predefined capability definitions;
  the synchronization process rejects the invalid configuration rather than silently creating
  ambiguous authorization.
- Invalid management credentials do not authenticate either the management guard or the public
  user guard.
- A page, breadcrumb, heading, navigation card, or action still uses “Users” or “Management
  Accounts” as a visible account-area label; it is treated as a terminology inconsistency and
  corrected without changing the underlying route or account identity.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: System MUST keep normal users in the existing `users` table and retain the existing
  public login, registration, and backend API authentication behavior.
- **FR-002**: System MUST keep dashboard management accounts in a separate
  `management_accounts` table and model.
- **FR-003**: System MUST authenticate dashboard management accounts through a dedicated dashboard
  sign-in and guard, separate from normal-user authentication.
- **FR-004**: Only authenticated management accounts may access dashboard routes.
- **FR-005**: System MUST assign roles only to management accounts. Normal users MUST NOT receive
  dashboard roles or permissions.
- **FR-006**: System MUST store roles and role-permission assignments separately from the `users`
  table.
- **FR-007**: System MUST assign predefined permissions to roles; management accounts receive
  permissions through their assigned roles.
- **FR-008**: System MUST provide a searchable normal-user list with registration-date
  filters.
- **FR-009**: System MUST allow authorized management accounts to view and edit normal-user
  account details.
- **FR-010**: System MUST allow authorized management accounts to create, view, and edit other
  management accounts and assign roles to them.
- **FR-011**: Baseline seeding MUST synchronize predefined permissions and create the administrator
  role without automatically assigning administrator access to any arbitrary user or management
  account.
- **FR-012**: System MUST provide an explicit, documented command or configuration to create or
  assign the first administrator management account.
- **FR-013**: System MUST provide role listing, creation, editing, and deletion. Deleting a role
  assigned to any management account MUST be rejected.
- **FR-014**: Permissions MUST be predefined application capabilities synchronized from code or
  seeders; dashboard administrators MUST NOT create, edit, or delete them.
- **FR-015**: System MUST remove all permission CRUD forms, actions, routes, sidebar entries, and
  dashboard workflows. A standalone permissions page MUST NOT be required or displayed.
- **FR-016**: Role create and edit forms MUST be the only dashboard interface for selecting
  predefined permissions.
- **FR-016A**: Role forms MUST display friendly permission labels grouped by module and MUST keep
  technical permission identifiers internal for authorization middleware.
- **FR-016B**: System MUST allow authorized administrators to assign predefined permissions to
  roles.
- **FR-017**: Every dashboard route MUST be protected by management-account authentication and
  the required permission middleware.
- **FR-018**: Sidebar links, buttons, and actions MUST be hidden when the signed-in management
  account lacks the corresponding permission.
- **FR-019**: Hidden UI MUST NOT replace server-side authorization for routes or actions.
- **FR-020**: Admin dashboard routes, credentials, and role assignments MUST remain separate from
  public login/register and normal user-facing features.
- **FR-021**: The dashboard MUST use Laravel Blade and TailAdmin visual/layout patterns without
  copying TailAdmin application, route, database, environment, or authentication files into the
  existing backend.
- **FR-022**: Existing normal-user authentication, public login/register, and backend API
  authentication behavior MUST remain intact.
- **FR-023**: Permission synchronization MUST keep the authorization capability set consistent
  with the application's predefined capability definitions.
- **FR-024**: Changes to permissions MUST not redesign or expand unrelated dashboard features.
- **FR-025**: The sidebar MUST display “User Management” for normal-user account navigation.
- **FR-026**: The sidebar MUST display “Admin Management” for dashboard administrator-account
  navigation.
- **FR-027**: Page titles, breadcrumbs, headings, navigation cards, action descriptions, and other
  visible UI text for these areas MUST use “User Management” or “Admin Management” consistently.
- **FR-028**: The terminology revision MUST NOT rename the existing `users` table, normal-user
  model, `management_accounts` table, `ManagementAccount` model, management guard, routes, or
  permission keys.
- **FR-029**: The terminology revision MUST NOT change route authorization, public login/register,
  API authentication, management-account authentication, or permission assignments.
- **FR-030**: Technical names may remain in URLs, route names, permission middleware, or code while
  users see only the revised friendly navigation and page terminology.

### Key Entities *(include if feature involves data)*

- **Normal User**: Existing public account in `users`; does not have dashboard roles or
  permissions.
- **Management Account**: Separate dashboard identity stored in `management_accounts`, with its
  own authentication guard and assigned roles.
- **Role**: Named set of dashboard permissions assigned to management accounts only.
- **Permission**: A predefined, code- or seed-defined dashboard capability with a friendly label,
  module grouping, and internal technical identifier. Permissions are assigned to roles and are
  not dashboard-created or edited.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100 percent of normal-user accounts are denied access to all admin routes, including
  when authenticated through the existing public login flow.
- **SC-002**: 100 percent of dashboard routes and mutating actions deny management accounts without
  the required permission.
- **SC-003**: 100 percent of role-assignment attempts to normal users are prevented.
- **SC-004**: Management accounts can locate a normal user among 1,000 accounts within 30 seconds.
- **SC-005**: Existing public registration, login, and API authentication tests pass unchanged.
- **SC-006**: Initial administrator provisioning requires an explicit specified management account;
  no arbitrary account receives elevated access during seeding.
- **SC-007**: 100 percent of predefined permissions appear only through role create/edit interfaces
  and do not expose dashboard permission CRUD or standalone permission navigation.
- **SC-008**: 100 percent of role form permission choices show friendly module-grouped labels
  while authorization continues to use the corresponding technical identifiers.
- **SC-009**: Existing normal-user login/register and API authentication test suites pass unchanged
  after permission-management revisions.
- **SC-010**: Re-synchronizing predefined permissions produces the same authorization capability
  set without stale or duplicate permission choices.
- **SC-011**: 100 percent of account-area sidebar, page title, breadcrumb, heading, and
  navigation-card visible labels use “User Management” or “Admin Management” as applicable.
- **SC-012**: The terminology revision produces zero changes to existing route URLs, permission
  keys, table names, model names, or guard names.
- **SC-013**: Existing public login/register, API authentication, management sign-in, and route
  authorization test suites pass unchanged after the terminology revision.

## Assumptions

- The existing dashboard-account storage is the `management_accounts` table and
  `ManagementAccount` model. Their structure and names are already established and remain unchanged
  by this terminology revision.
- The dedicated management sign-in uses a separate management-account identity; the existing
  public user sign-in and API authentication behavior remain intact.
- Normal-user management is limited to listing, searching, filtering by registration date, viewing,
  and editing allowed details.
- Permission labels and module grouping are presentation metadata for role forms. The technical
  capability identifiers remain stable internal authorization identifiers.
- Permanent normal-user deletion, Activity Log, advanced polish, and unrelated features are out of
 scope for this MVP.
- TailAdmin is a visual/layout source only; only required Blade styling and components are adapted
  into the existing backend.
- “User Management” is the user-facing label for the existing normal-user account area.
- “Admin Management” is the user-facing label for the existing management-account or dashboard
  administrator-account area.
- Visible labels may change while the underlying account concepts and technical identifiers remain
  unchanged.
