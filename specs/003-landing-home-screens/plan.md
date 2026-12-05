# Implementation Plan: Landing and Home Screens

**Branch**: `feature/mobile-landing-home` | **Date**: 2026-12-04 | **Spec**: [spec.md](./spec.md)

**Input**: Approved Landing Page, Home Page, and More Page screen specification.

## Summary

Deliver the three approved DSF mobile screens and connect the existing manual sign-in/register flows to the Laravel session API. Landing and Home remain local/offline previews. The auth feature uses feature-first Clean Architecture, Dio through a centralized API client, secure session-cookie persistence, and Riverpod auth state. No backend endpoint or token contract changes are introduced. Keep the application shell, shared theme, and `go_router` routes central, including the right-side transition to More.

## Technical Context

**Language/Version**: Dart 3.9.2; Flutter 3.35.7 (installed workspace toolchain)

**Primary Dependencies**: Flutter SDK; `go_router` and `flutter_riverpod`; `dio`, `dio_cookie_manager`, `cookie_jar`, and `flutter_secure_storage` for the approved API-backed auth feature. Use Flutter SDK `flutter_test` and `integration_test` for tests.

**Storage**: Static preview content and approved local image assets; persist only the Laravel session cookies through platform-secure storage. Never persist passwords or bearer tokens.

**Testing**: `flutter analyze`, `dart format --set-exit-if-changed`, Flutter unit/widget tests, integration tests, the backend `UserAuthenticationTest` suite, and existing frontend auth compatibility tests.

**Target Platform**: Android and iOS phones. Existing iOS deployment target is 13.0; Android min/target SDK values follow the installed Flutter defaults.

**Project Type**: Flutter mobile application in `dsf_mobile_client/`.

**Performance Goals**: Render static preview content without network wait; keep the More route transition smooth at the device's normal refresh rate (60 fps target on standard devices).

**Constraints**: Preserve the three supplied screens and Burmese copy; do not add screens outside the approved slice. Authentication is optional for browsing and must use the existing session API without backend endpoint changes. Landing/Home remain offline; auth requires configured API/stateful-origin values. Preserve accessibility labels and minimum 48-logical-pixel targets. The existing frontend contains the matching DSF logo and Home hero photo; bundle those unchanged into Flutter. No approved individual card/avatar photos or font are present, so retain neutral placeholders and platform Burmese font fallback.

**Scale/Scope**: Three screens, one Landing-to-Home transition, one Home-to-More right-side transition, three Home preview sections, four Home shortcuts, three More groups, and eleven More menu rows.

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Principle / constraint | Plan assessment | Gate |
|---|---|---|
| Authentication preservation | Flutter manual login/register use the existing backend API unchanged; React auth, backend contract, and admin separation remain untouched. | PASS |
| Approved visual scope | This feature explicitly approves exactly the three specified mobile frames; use DSF green and keep all other client surfaces untouched. | PASS |
| Authorization and admin separation | No admin route or authorization behavior changes. | PASS |
| Architecture and data reuse | Use the existing Flutter app and Laravel auth API; no backend models, database changes, or API contract changes are required. | PASS |
| Review and testing | Keep changes bounded to the Flutter app; run baseline and post-change tests/analyzer and add focused tests for the flow. | PASS |
| Flutter Clean Architecture | Keep static previews presentation-only; implement auth in feature Data/Domain/Presentation layers with dependencies pointing toward Domain. | PASS |
| Central navigation and state | Central `go_router`; one Riverpod approach and a root `ProviderScope`. No page-level API/Dio access. | PASS |

**Gate result**: PASS. The approved mobile auth UI/state consumes existing endpoints while preserving the original backend/frontend contracts.

## Project Structure

### Documentation (this feature)

```text
specs/003-landing-home-screens/
├── plan.md
├── research.md
├── data-model.md
├── contracts/
│   └── navigation-and-screen-contract.md
├── quickstart.md
└── tasks.md              # Created by /speckit-tasks, not by this command
```

### Source Code (repository root)

```text
dsf_mobile_client/
├── assets/
│   ├── images/           # Approved individual assets when available
│   └── fonts/            # Approved Burmese-capable font when available
├── lib/
│   ├── main.dart
│   ├── app/
│   │   └── dsf_app.dart
│   ├── routing/
│   │   └── app_router.dart
│   ├── core/
│   │   ├── network/
│   │   ├── api_client.dart
│   │   └── secure_cookie_storage.dart
│   └── theme/
│   │       └── dsf_theme.dart
│   ├── shared/
│   │   └── widgets/      # Only widgets reused by multiple scoped screens
│   └── features/
│       ├── auth/
│   ├── data/
│   │   ├── datasources/
│   │   ├── models/
│   │   └── repositories/
│   ├── domain/
│   │   ├── entities/
│   │   ├── repositories/
│   │   └── usecases/
│   └── presentation/
│       ├── pages/
│       └── providers/
│       ├── landing/
│       │   └── presentation/pages/landing_page.dart
│       ├── home/
│       │   └── presentation/
│       │       ├── pages/home_page.dart
│       │       ├── providers/home_preview_provider.dart
│       │       ├── models/home_preview_content.dart
│       │       └── widgets/
│       └── more/
│           └── presentation/
│               ├── pages/more_page.dart
│               ├── models/more_menu_content.dart
│               └── widgets/
├── test/
│   ├── features/
│   │   ├── home/
│   │   └── more/
│   └── routing/
└── integration_test/
    └── landing_home_flow_test.dart
```

**Structure Decision**: Keep implementation inside the existing Flutter project. Landing/Home and preview content remain presentation-only. Auth owns its data sources/models/repository, domain entity/contract/use cases, and presentation provider/pages. The central network client and secure cookie storage are shared infrastructure; pages never call Dio directly.

## Phase 0: Research

Research decisions and sources are recorded in [research.md](./research.md). The user has specified the framework and architecture choices, and the spec bounds the feature to local static data, so no open technical clarification remains.

## Phase 1: Design

- Static preview records, display-only profile data, fixed group/card counts, and fallback rules are documented in [data-model.md](./data-model.md).
- Route and screen interaction contracts are documented in [contracts/navigation-and-screen-contract.md](./contracts/navigation-and-screen-contract.md); the existing mobile auth API contract is documented in [contracts/mobile-auth-api.md](./contracts/mobile-auth-api.md).
- Runnable verification steps and expected outcomes are documented in [quickstart.md](./quickstart.md).

## Constitution Check (Post-Design)

| Gate | Post-design result |
|---|---|
| Approved screen scope and unrelated behavior | PASS — only the approved frames and manual auth UI/state are included. |
| Authentication, permissions, backend, and persistence | PASS — existing auth contract is preserved; only session cookies are persisted securely. |
| Feature-first Clean Architecture and API boundaries | PASS — static previews stay in presentation; auth uses layered data/domain/presentation access. |
| Router, state management, and UI boundaries | PASS — central `go_router`, Riverpod root scope, and no direct page-to-API/Dio access. |
| Tests and accessibility | PASS — unit/widget/integration coverage and accessibility criteria are included in quickstart/design artifacts. |

**Final gate result**: PASS. No backend endpoint, token flow, or unrelated client behavior is introduced.
