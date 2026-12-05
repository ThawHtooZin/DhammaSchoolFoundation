# Tasks: Landing and Home Screens

**Input**: Design documents from `specs/003-landing-home-screens/`

**Prerequisites**: [plan.md](./plan.md), [spec.md](./spec.md), [research.md](./research.md), [data-model.md](./data-model.md), [contracts/](./contracts/), [quickstart.md](./quickstart.md)

**Tests**: Included because the specification explicitly requires unit, widget, and integration tests.

**Organization**: Tasks are grouped by user story so each screen flow can be implemented and verified independently.

**Scope amendment**: Phase 9 adds the explicitly approved Flutter manual-auth integration to the existing static-screen scope. The original US1–US3 offline-preview requirements remain unchanged; their no-auth boundary does not apply to US4.

## Format

- Every task uses `- [ ] T### [P?] [US#?] Description with file path`.
- `[P]` marks work that can proceed alongside another task without editing the same file or depending on incomplete work.
- `[US#]` links a task to one of the user stories in `spec.md`.
- Paths are relative to the repository root.

## Phase 1: Setup

**Purpose**: Record the baseline and prepare the Flutter package for the approved app shell.

- [X] T001 Run `flutter test` and `flutter analyze` from `dsf_mobile_client/` before changing application files; record whether the starter project passes.
- [X] T002 Add compatible `go_router` and `flutter_riverpod` runtime dependencies and the Flutter SDK `integration_test` dev dependency in `dsf_mobile_client/pubspec.yaml`; the original static-screen shell does not require network dependencies (US4 adds its own API dependencies).

---

## Phase 2: Foundational

**Purpose**: Complete shared app infrastructure that all three screen stories require.

**Blocking**: All four user stories depend on this phase.

- [X] T003 Create reusable DSF color, typography, spacing, shape, and component theme tokens in `dsf_mobile_client/lib/core/theme/dsf_theme.dart`.
- [X] T004 Initialize `ProviderScope` and `DsfApp` in `dsf_mobile_client/lib/main.dart` and `dsf_mobile_client/lib/app/dsf_app.dart`; register `/`, `/home`, and `/more` in `dsf_mobile_client/lib/routing/app_router.dart`, including the right-side More page transition and temporary route-ready page shells in the three feature page files, and replace the counter smoke test in `dsf_mobile_client/test/widget_test.dart` with an app-start smoke test.
- [X] T005 [P] Create a reusable local-asset image widget with stable sizing, Burmese-capable semantics, and a neutral missing/decode-error fallback in `dsf_mobile_client/lib/shared/widgets/dsf_asset_image.dart`.

**Checkpoint**: The app starts with the central router, Riverpod root scope, shared DSF theme, and all three temporary routes. User story tasks replace each temporary page shell.

---

## Phase 3: User Story 1 - Enter the DSF mobile app (Priority: P1)

**Goal**: Show the approved Landing Page and allow the visitor to open Home using its primary action.

**Independent Test**: Launch the app at `/`, verify the Landing Page branding and Burmese text, activate the primary action, and verify that `/home` appears.

### Tests for User Story 1

- [X] T006 [P] [US1] Add a widget test for Landing Page branding, Burmese/English text, accessible CTA, and CTA navigation to `/home` in `dsf_mobile_client/test/features/landing/landing_page_test.dart`.

### Implementation for User Story 1

- [X] T007 [P] [US1] Copy `frontend/public/images/dhammaschoollogo.png` to `dsf_mobile_client/assets/images/dhammaschoollogo.png` and register `assets/images/` in `dsf_mobile_client/pubspec.yaml`; replace the Landing Page shell in `dsf_mobile_client/lib/features/landing/presentation/pages/landing_page.dart` with the approved gradient, Burmese/English text, motto, responsive layout, and accessible CTA to `/home`, using `DsfAssetImage` as the missing-logo fallback.

**Checkpoint**: Landing Page loads first, visually follows `mobile_design/landingpage.png`, and its CTA reaches the Home route without authentication or network access.

---

## Phase 4: User Story 2 - Browse the DSF home preview (Priority: P1)

**Goal**: Show the approved Home header, hero, shortcuts, preview sections, cards, and bottom navigation using local preview data.

**Independent Test**: Open `/home` directly, verify the approved screen sections and item counts, scroll the page, and confirm the screen works offline.

### Tests for User Story 2

- [X] T008 [P] [US2] Add unit tests for the static Home preview content ordering, two cards per section, four shortcuts, required Burmese titles, and empty-section behavior in `dsf_mobile_client/test/features/home/home_preview_content_test.dart`.
- [X] T009 [P] [US2] Add widget tests for Home header, hero, four shortcuts, three content sections and their two cards each, More navigation affordance, empty and missing-image fallbacks, semantics, and narrow/large-text layouts in `dsf_mobile_client/test/features/home/home_page_test.dart`.

### Implementation for User Story 2

- [X] T010 [P] [US2] Define immutable, presentation-only Home preview items and four shortcuts in `dsf_mobile_client/lib/features/home/presentation/models/home_preview_content.dart`, and expose them through a Riverpod provider in `dsf_mobile_client/lib/features/home/presentation/providers/home_preview_provider.dart`; preserve exact screenshot order and strings, with two items each for news, learning/activity, and shop.
- [X] T011 [US2] Copy `frontend/public/images/heroimages/hero5.jpeg` to `dsf_mobile_client/assets/images/home_hero.jpeg`; replace the Home Page shell in `dsf_mobile_client/lib/features/home/presentation/pages/home_page.dart` and implement `home_header.dart`, `home_hero_banner.dart`, `home_shortcut_grid.dart`, `home_preview_section.dart`, `home_content_card.dart`, and `home_bottom_navigation.dart` under `dsf_mobile_client/lib/features/home/presentation/widgets/`; include the header, hero, shortcuts, news/activity/shop cards, and bottom navigation, make only the More control navigate to `/more`, and keep all other preview affordances inert.

**Checkpoint**: `/home` independently renders the complete local preview, keeps section headings when empty, uses stable placeholders for missing images, and has no API or authentication behavior.

---

## Phase 5: User Story 3 - Open and leave the More Page (Priority: P1)

**Goal**: Show the approved More profile/menu panel, enter it from Home from the right, and return to the same Home state.

**Independent Test**: Open `/more`, verify the profile card and three menu groups with 3/4/4 rows, then use both the back chevron and device back behavior to return to Home.

### Tests for User Story 3

- [X] T012 [P] [US3] Add unit tests for More preview data with Learn (3), Account (4), and About DSF (4) rows, approved ordering, Burmese labels, and the displayed badge in `dsf_mobile_client/test/features/more/more_menu_content_test.dart`.
- [X] T013 [P] [US3] Add widget tests for the More header, profile preview, menu group/row counts, badge, inert preview actions, accessible back control, and return to Home in `dsf_mobile_client/test/features/more/more_page_test.dart`.

### Implementation for User Story 3

- [X] T014 [P] [US3] Define the ordered Learn (3), Account (4), and About DSF (4) menu rows in `dsf_mobile_client/lib/features/more/presentation/models/more_menu_content.dart`; preserve the visible Account badge value `5` and keep menu rows inert without storing a fake member name or session state.
- [X] T015 [P] [US3] Replace the More Page shell in `dsf_mobile_client/lib/features/more/presentation/pages/more_page.dart` and implement `more_profile_card.dart` and `more_menu_group.dart` under `dsf_mobile_client/lib/features/more/presentation/widgets/`; include separators/icons/badge, footer, safe-area and responsive layout, and use the registered `/more` transition and central router pop behavior.
- [X] T016 [US3] Add an end-to-end integration test for launch at Landing, CTA to Home, More right-side entry, Home state/scroll restoration using the back chevron and device back, and offline browsing in `dsf_mobile_client/integration_test/landing_home_flow_test.dart`.

**Checkpoint**: All three approved routes work, More returns to Home, and no unapproved screen, authentication action, or service request is introduced.

---

## Phase 6: Responsive Screen Fit (Cross-Cutting)

**Goal**: Correct the three approved screens' available-width and device-fit behavior without changing their approved visual hierarchy or applying a global scale factor.

**Independent Test**: Identify and record the verified logical dimensions of the supplied Figma frames; render Landing, Home, and More at 320, 360, 375, 390, and 412 logical pixels wide in both short and tall phone aspect ratios, and compare the resulting layouts with the approved frames.

- [X] T017 Investigate and fix responsive sizing across `dsf_mobile_client/lib/features/landing/presentation/pages/landing_page.dart`, `dsf_mobile_client/lib/features/home/presentation/pages/home_page.dart`, all widgets in `dsf_mobile_client/lib/features/home/presentation/widgets/`, `dsf_mobile_client/lib/features/more/presentation/pages/more_page.dart`, `dsf_mobile_client/lib/features/more/presentation/widgets/more_profile_card.dart`, `dsf_mobile_client/lib/features/more/presentation/widgets/more_menu_group.dart`, and `dsf_mobile_client/lib/shared/widgets/dsf_asset_image.dart`; inspect the reference PNG dimensions and available Figma metadata for `mobile_design/landingpage.png`, `mobile_design/homepage.png`, and `mobile_design/morepage.png`, record verified Figma logical frame dimensions and distinguish them from raster pixel dimensions in `specs/003-landing-home-screens/quickstart.md`, then temporarily log each runtime logical viewport size and safe-area inset while auditing fixed width/height, horizontal padding, `Center`, `SizedBox`, `FractionallySizedBox`, max-width constraints, image sizing/`BoxFit`, and any accidental narrow parent constraints; repair layouts using actual available constraints from `MediaQuery` or `LayoutBuilder`, `SafeArea`, and appropriate `Expanded`, `Flexible`, `Spacer`, `AspectRatio`, and responsive constraints so full-width sections use available width, preserve image aspect ratios, retain usable button targets, and respect text scaling without clipping or redesign; add widget coverage in `dsf_mobile_client/test/features/landing/landing_page_test.dart`, `dsf_mobile_client/test/features/home/home_page_test.dart`, and `dsf_mobile_client/test/features/more/more_page_test.dart` for widths 320, 360, 375, 390, and 412 logical pixels at both short 9:16 and tall 9:19.5 viewport ratios, including accessible text scaling, safe-area insets, overflow/clipping, image aspect ratio, and usable button touch targets where practical; compare all three screens against their reference frames and report any unavailable exact Figma metadata rather than guessing; remove temporary runtime diagnostics, then run `dart format --set-exit-if-changed lib test integration_test`, `flutter analyze`, and `flutter test` from `dsf_mobile_client/`, fixing failures without adding an arbitrary global scale factor or disabling accessibility scaling.

---

## Phase 7: Final Polish and Cross-Cutting Validation

**Purpose**: Verify implementation quality, reference fidelity, accessibility, and the original screen-scope boundaries after responsive layout work.

- [X] T018 Run `dart format --set-exit-if-changed lib test integration_test`, `flutter analyze`, `flutter test`, and `flutter test integration_test` from `dsf_mobile_client/`; resolve failures in the scoped feature files.
- [ ] T019 Run the device smoke test in `specs/003-landing-home-screens/quickstart.md`, compare all three screens with `mobile_design/landingpage.png`, `mobile_design/homepage.png`, and `mobile_design/morepage.png`, and verify the 320/360/375/390/412 logical widths, short/tall aspect ratios, large-text, and safe-area behavior without changing unrelated Flutter, React, Laravel Blade, authentication, or backend files.

---

## Phase 8: User Story 1 Follow-up - Animate Landing Page entrance (Priority: P1)

**Goal**: Animate the approved Landing Page content, including its primary button, with a fade-in while moving downward into its existing layout.

**Independent Test**: Launch the Landing Page, inspect the initial animation frame and settled frame, and verify the logo, text, welcome message, and primary button all fade in and move down to their original positions without changing CTA navigation or layout.

### Tests for User Story 1

- [X] T020 [P] [US1] Add a widget test in `dsf_mobile_client/test/features/landing/landing_page_test.dart` that verifies the logo, organization copy, welcome message, and CTA fade/slide in one after another, one 750 ms stage at a time, and finish at their original layout positions.

### Implementation for User Story 1

- [X] T021 [US1] Implement a three-second, four-stage Landing Page entrance animation in `dsf_mobile_client/lib/features/landing/presentation/pages/landing_page.dart`; fade and slide the logo, organization text, welcome message, then primary button downward in 750 ms stages, preserving screen copy, layout, semantics, and `/home` CTA navigation.

### Validation

- [X] T022 [US1] Run `dart format --set-exit-if-changed lib test integration_test`, `flutter analyze`, and the focused Landing Page widget test from `dsf_mobile_client/` after implementing the entrance animation.

**Checkpoint**: The full approved Landing content and CTA animate into place once when Landing opens, with the original page layout and navigation behavior intact.

---

## Phase 9: User Story 4 - Use existing manual authentication in Flutter (Priority: P1)

**Goal**: Sign in and register through the existing Laravel session API, and show the authenticated user's name without a subtitle in More.

**Independent Test**: With the backend reachable and API configuration set, register a valid email account, sign in, verify the authenticated name is the only profile text in More, log out to guest mode, and verify invalid credentials and server validation errors are shown without a false success.

- [X] T023 [US4] Amend `specs/003-landing-home-screens/spec.md`, `specs/003-landing-home-screens/plan.md`, and `specs/003-landing-home-screens/data-model.md`, and add `specs/003-landing-home-screens/contracts/mobile-auth-api.md` to document the approved Flutter manual-auth story using the existing Laravel session API, its CSRF/cookie behavior, endpoint payloads, and response; record backend constraints verbatim (name required string max 255; email required valid email max 255 and unique; password required string min 8 and confirmed), the More profile requirement, and that Google/Apple auth and password recovery remain out of scope.

### Tests for User Story 4

- [X] T024 [P] [US4] Add tests in `dsf_mobile_client/test/features/auth/data/auth_remote_data_source_test.dart`, `dsf_mobile_client/test/core/network/api_config_test.dart`, and `dsf_mobile_client/test/core/network/secure_cookie_storage_test.dart` covering API-origin validation, secure session-cookie persistence, the CSRF-cookie/XSRF-header sequence, existing auth routes/payloads, response parsing, and surfaced authentication/validation errors without expecting a bearer token.
- [X] T025 [P] [US4] Add auth-flow and More-profile widget tests in `dsf_mobile_client/test/features/auth/auth_flow_test.dart` and `dsf_mobile_client/test/features/more/more_page_test.dart` for successful manual login/register, loading and backend validation states, guest/logout transitions, and displaying only the authenticated user's name with no “Dhamma School Member” subtitle.

### Implementation for User Story 4

- [X] T026 [P] [US4] Add `dio`, `dio_cookie_manager`, `cookie_jar`, and `flutter_secure_storage` dependencies in `dsf_mobile_client/pubspec.yaml` and create `dsf_mobile_client/lib/core/network/api_config.dart` for compile-time `API_BASE_URL` and `AUTH_ORIGIN` values, with validation for missing or invalid configuration.
- [X] T027 [P] [US4] Define the `AuthUser` entity, `AuthFailure`, `AuthRepository` contract, and login/register/get-current-user/logout use cases in `dsf_mobile_client/lib/features/auth/domain/entities/auth_user.dart`, `dsf_mobile_client/lib/features/auth/domain/failures/auth_failure.dart`, `dsf_mobile_client/lib/features/auth/domain/repositories/auth_repository.dart`, `dsf_mobile_client/lib/features/auth/domain/usecases/login_use_case.dart`, `dsf_mobile_client/lib/features/auth/domain/usecases/register_use_case.dart`, `dsf_mobile_client/lib/features/auth/domain/usecases/get_current_user_use_case.dart`, and `dsf_mobile_client/lib/features/auth/domain/usecases/logout_use_case.dart`.
- [X] T028 [P] [US4] Create typed user and auth-response models in `dsf_mobile_client/lib/features/auth/data/models/auth_user_model.dart` and `dsf_mobile_client/lib/features/auth/data/models/auth_response_model.dart`, parsing `id`, `name`, and `email` from the existing `{message,user}` response without expecting or storing a token.
- [X] T029 [US4] Implement the configured Dio client, CookieManager, and secure persistent cookie storage in `dsf_mobile_client/lib/core/network/api_client.dart` and `dsf_mobile_client/lib/core/network/secure_cookie_storage.dart`; retain the Laravel session cookie across app restarts, send the configured stateful `AUTH_ORIGIN`, and never persist passwords or bearer tokens.
- [X] T030 [US4] Implement `dsf_mobile_client/lib/features/auth/data/datasources/auth_remote_data_source.dart` using the existing `GET /sanctum/csrf-cookie`, `POST /api/register` (`name`, `email`, `password`, `password_confirmation`), `POST /api/login` (`email`, `password`), `GET /api/user`, and `POST /api/logout` routes; reuse the cookie jar, send the decoded `XSRF-TOKEN` as `X-XSRF-TOKEN`, and preserve Laravel error details.
- [X] T031 [US4] Implement `AuthRepository` in `dsf_mobile_client/lib/features/auth/data/repositories/auth_repository_impl.dart` and wire the Data/Domain dependencies and use-case providers in `dsf_mobile_client/lib/features/auth/auth_dependencies.dart`, mapping response models to domain users and exposing authentication and field-validation failures without silent fallbacks.
- [X] T032 [US4] Replace the local demo boolean in `dsf_mobile_client/lib/features/auth/application/auth_state_provider.dart` with API-backed Riverpod auth state in `dsf_mobile_client/lib/features/auth/presentation/providers/auth_state_provider.dart`; load `/api/user` on initialization, represent authenticated/guest/loading/error states, and use the register/login/logout use cases.
- [X] T033 [P] [US4] Connect `dsf_mobile_client/lib/features/auth/presentation/pages/sign_in_page.dart` and `dsf_mobile_client/lib/features/auth/presentation/pages/register_page.dart` to the auth provider, use email-only login and the backend's confirmed-password registration fields, disable duplicate submissions while loading, and show server field/auth errors without changing the existing app-bar theme.
- [X] T034 [P] [US4] Update `dsf_mobile_client/lib/features/more/presentation/widgets/more_profile_card.dart` and `dsf_mobile_client/lib/features/more/presentation/pages/more_page.dart` to show only `user.name` when authenticated, remove the “Dhamma School Member” subtitle, preserve guest actions, and expose API-backed logout.
- [X] T035 [US4] Document `API_BASE_URL`/`AUTH_ORIGIN` configuration, reachable-device host setup, and manual-auth smoke steps in `specs/003-landing-home-screens/quickstart.md`; verify `AUTH_ORIGIN` matches the backend's configured stateful frontend origin, then run `flutter test test/features/auth test/features/more/more_page_test.dart` from `dsf_mobile_client/` and `php artisan test --filter=UserAuthenticationTest` from `backend/`.

**Checkpoint**: Manual login and registration use the existing Laravel session endpoints; app auth state reflects the current user or guest state, and More displays only the real authenticated name.

---

## Phase 10: Final Cross-Cutting Validation

**Purpose**: Verify the original offline screen flows and the new session-auth flow together after all scoped changes.

- [X] T036 Run `dart format --set-exit-if-changed lib test integration_test`, `flutter analyze`, `flutter test`, and `flutter test integration_test` from `dsf_mobile_client/`; resolve scoped failures and confirm the Landing/Home/More offline flows and API-backed manual-auth behavior remain intact.

---

## Dependencies and Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No source dependencies; baseline validation must be recorded before application files change.
- **Foundational (Phase 2)**: Depends on Setup; blocks all four user stories.
- **User Stories (Phases 3–5)**: Each depends on the shared foundation. Their screen implementations and story-specific tests use separate feature files and can proceed in parallel after Phase 2.
- **Responsive screen fit (Phase 6)**: Depends on all three screen implementations; must complete before final validation.
- **Original-screen validation (Phase 7)**: Depends on the responsive screen-fit work and all three original screen stories.
- **Landing animation follow-up (Phase 8)**: Depends on the existing US1 Landing Page implementation; it is independent of US2 and US3. T020 precedes T021, and T022 validates both.
- **Manual-auth integration (Phase 9)**: Depends on the shared app foundation and the existing auth routes/screens and More profile from US3. T023 aligns the design artifacts before implementation. T024 and T025 are independent test-authoring tasks; after those tests are authored, T026–T028 can proceed in parallel. T029 depends on T026; T030 depends on T028 and T029; T031 depends on T027 and T030; T032 depends on T027 and T031; T033 and T034 depend on T032. T034 should follow T017 because both touch More layout. T035 verifies the auth contract and configuration.
- **Final validation (Phase 10)**: Depends on Phases 6–9, including the responsive audit, Landing animation, and US4 API integration.

### User Story Dependencies

- **US1 (P1)**: Depends on Phase 2 only. The `/home` route shell allows the Landing CTA to be tested before Home content is complete.
- **US2 (P1)**: Depends on Phase 2 only. `/home` can be opened directly and tested independently of Landing.
- **US3 (P1)**: Depends on Phase 2 only. `/more` can be tested directly and closed back to the Home route shell.
- **US4 (P1)**: Depends on Phase 2 and the existing US3 More/auth screen shell. It uses only the existing Laravel session API and does not add backend auth endpoints or token-based auth.
- The full end-to-end journey in T016 depends on US1, US2, and US3 being implemented.

### Within Each User Story

- Author the focused widget/unit tests before implementing the corresponding screen/content.
- Implement preview data before the widgets that consume it.
- Keep each story's implementation within its feature folder; central route configuration is established in the foundation phase.
- Run the story's focused tests before the story checkpoint.

### Parallel Opportunities

- T005 can run alongside T004 after the theme exists because it edits only the shared image widget.
- T006 and T009 can be authored in parallel; T008 can run in parallel with T009. T007's landing implementation can run alongside Home and More feature implementations after its test is authored.
- Home and More model tests (T008/T012) and widget tests (T009/T013) can be authored in parallel because they use distinct files.
- T010, T014, and T007 can proceed in parallel after their corresponding tests are authored. T011 and T015 can proceed in parallel after their own preview models are complete.
- T016 is an integration gate and must wait for all three screen implementations.
- T017 is cross-cutting and starts after T007, T011, and T015; its widget-test additions span Landing, Home, and More, so it is completed as one coordinated responsive audit before T018/T019 final checks.
- T020's animation test is independent of Home and More work; T021 must follow T020, and T022 follows the animation implementation.
- T024 and T025 can be authored in parallel after T023. After those tests are authored, T026–T028 edit separate files and can proceed in parallel; T029 follows T026, then T030, T031, and T032 follow their stated dependencies. After T032, T033 and T034 can proceed in parallel because they update separate screens.

## Parallel Examples

### User Story 1

```text
Task: Add Landing Page widget test in dsf_mobile_client/test/features/landing/landing_page_test.dart
After that test is authored, implement the page in dsf_mobile_client/lib/features/landing/presentation/pages/landing_page.dart
```

### User Story 2

```text
Task: Add Home content unit test in dsf_mobile_client/test/features/home/home_preview_content_test.dart
Task: Add Home widget test in dsf_mobile_client/test/features/home/home_page_test.dart
Task: Add More menu unit test in dsf_mobile_client/test/features/more/more_menu_content_test.dart
```

### User Story 3

```text
Task: Add More content unit test in dsf_mobile_client/test/features/more/more_menu_content_test.dart
```

### Landing Entrance Animation Follow-up

```text
Task: Add animation assertions in dsf_mobile_client/test/features/landing/landing_page_test.dart
After the test is authored, implement the entrance animation in dsf_mobile_client/lib/features/landing/presentation/pages/landing_page.dart
```

### Responsive Screen Fit

```text
Task: Audit and correct responsive sizing across the Landing, Home, and More page/widget files listed in T017
Then validate the viewport matrix and Figma comparison before running final validation
Task: Add More widget test in dsf_mobile_client/test/features/more/more_page_test.dart
Task: Add Home content unit test in dsf_mobile_client/test/features/home/home_preview_content_test.dart
```

### User Story 4

```text
Task: Add the API source and auth-flow tests in dsf_mobile_client/test/features/auth/data/auth_remote_data_source_test.dart and dsf_mobile_client/test/features/auth/auth_flow_test.dart
In parallel, implement the auth domain contract/use cases and typed response models
Then configure Dio/session cookies, implement the remote source/repository/provider, and connect Sign In/Register
After the provider is complete, update the More profile to display only the authenticated user's name
```

## Implementation Strategy

### MVP

1. Complete Setup and Foundational phases.
2. Complete US1 to demonstrate the approved Landing Page and route to the Home shell.
3. Validate US1 independently. The complete feature is not accepted until US2, US3, and T016 are complete.
4. For the newly requested auth increment, complete US4 independently after the existing app shell and More page are available.

### Incremental Delivery

1. Establish dependencies, theme, shared image fallback, app shell, and central router.
2. Deliver Landing (US1), Home (US2), and More (US3) as separate testable increments; implement the three stories in parallel after foundation if capacity allows.
3. Run the end-to-end integration test after all screens are available.
4. Deliver manual API authentication (US4) as a separate increment using the existing backend contract; do not add social auth or password recovery.
5. Complete formatting, analysis, automated tests, and visual/scope review before delivery.

## Completion Summary

- **Total tasks**: 36
- **Per story**: US1: 5; US2: 4; US3: 5; US4: 13
- **Setup and foundation**: 5
- **Cross-cutting responsive fit and validation**: 4
- **Suggested MVP**: US4 after the app foundation and More page are available; the original screen MVP remains US1 after Setup and Foundation.
- **Independent test criteria**: Defined for US1–US4, the three-screen responsive viewport matrix, the Landing entrance-animation follow-up, and final combined validation.
- **Parallel opportunities**: Existing screen/model and test work remains parallelizable as documented; for US4, test authoring and the separate API config/domain/model files can proceed in parallel, followed by the dependency-ordered client/repository/provider integration.
- **Format validation**: All new tasks use a checkbox, sequential ID, applicable `[P]`/`[US#]` labels, and explicit repository-relative file paths; completed prior tasks retain their `[X]` status.
- **Implementation status**: 35 of 36 tasks are complete. T019 remains pending for the manual device/visual-reference smoke check.
