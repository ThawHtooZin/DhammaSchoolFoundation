# Quickstart: Landing and Home Screens

## Prerequisites

- Flutter 3.35.7 / Dart 3.9.2 or a compatible SDK satisfying `dsf_mobile_client/pubspec.yaml`.
- An Android emulator/device or iOS simulator/device.
- The DSF logo and Home hero image are bundled from the existing frontend assets. Missing card/avatar images and font files must use the documented neutral/platform fallback; do not use unrelated images.

## Setup

From the repository root:

```sh
cd dsf_mobile_client
flutter pub get
```

## Format, Analyze, and Unit/Widget Tests

```sh
dart format --set-exit-if-changed lib test integration_test
flutter analyze
flutter test
```

Expected result: formatting is already clean, analyzer reports no issues, and all unit/widget tests pass, including the three-second sequential Landing fade-down (logo, organization text, welcome message, then CTA), the three screen structures, CTA navigation, More open/back behavior, empty sections, image fallback, semantics, and narrow/large-text layouts.

## Integration Flow

With an Android emulator or iOS simulator running:

```sh
flutter test integration_test
```

Expected result: the app launches at Landing, the primary action opens Home, More slides in from the right, system/back-chevron navigation restores Home, and Landing/Home remain usable with network disabled. More reports a recoverable authentication-service error if its current-user request cannot reach the backend.

For a wirelessly connected iOS device, run the integration driver with port publishing enabled:

```sh
flutter drive --driver=test_driver/integration_test.dart --target=integration_test/landing_home_flow_test.dart --publish-port -d <device-id>
```

## Manual Device Smoke Test

```sh
flutter devices
flutter run -d <device-id>
```

## Manual Authentication Configuration

The Flutter app uses the existing Laravel session API. Debug builds default to
`API_BASE_URL=http://127.0.0.1:8000` and `AUTH_ORIGIN=http://localhost:5173`.
Override either origin when the app cannot reach the backend at those addresses;
neither value includes a path:

```sh
flutter run -d <device-id> \
  --dart-define=API_BASE_URL=http://<backend-host>:8000 \
  --dart-define=AUTH_ORIGIN=http://localhost:5173
```

- `API_BASE_URL` is the HTTP(S) origin serving the Laravel API, such as
  `http://10.0.2.2:8000` for an Android emulator reaching a backend on the
  development host. The default `127.0.0.1` works for desktop and iOS simulator
  development, but on a physical iPhone it points back to the phone itself. Use
  the development computer's LAN IP instead, and run Laravel with
  `php artisan serve --host=0.0.0.0 --port=8000` so the phone can reach it over
  the same network. Accept iOS's Local Network permission prompt when it
  appears.
- `AUTH_ORIGIN` must match a frontend origin whose host and port are listed in
  the backend's Sanctum stateful domains. The current local backend config
  includes `localhost:5173` and `localhost:3000`; native requests send the
  configured origin and are not subject to browser CORS enforcement. Flutter
  Web instead uses its browser-controlled origin and requires that origin to be
  enabled in both the Sanctum stateful-domain and CORS allowlists; the current
  backend CORS allowlist is empty, so web auth needs backend CORS configuration.
- Both values must be valid HTTP(S) origins without a URL path, query, or
  fragment. They are configuration, not credentials. The app persists Laravel
  session cookies in platform secure storage; it does not store passwords or
  bearer tokens. Local HTTP is enabled only for Android debug builds and local
  networking on iOS; production deployments must use HTTPS and explicitly
  provide both origins.

With the backend running and reachable:

1. Open More and confirm an unauthenticated session shows guest sign-in/register
   actions.
2. Register with a name, valid unique email, and matching password of at least
   eight characters. Confirm More shows only the returned account name.
3. Sign out and sign back in with that email/password. Confirm an invalid
   password and duplicate email show backend errors without navigating to an
   authenticated profile.
4. Restart the app while signed in and confirm the session is restored; sign out
   and confirm the guest actions return.

Run the auth flow and API client tests from `dsf_mobile_client/`:

```sh
flutter test test/features/auth test/features/more/more_page_test.dart
```

The available approved raster references are [Landing Page](../../mobile_design/landingpage.png) (272×588 pixels), [Home Page](../../mobile_design/homepage.png) (212×756 pixels), and [More Page](../../mobile_design/morepage.png) (241×559 pixels). Repository inspection found no Figma metadata or verified logical frame size; do not treat these raster pixel dimensions as logical pixels or claim an exact Figma viewport. The automated responsive tests use logical viewport sizes listed below and simulate 24-logical-pixel top and bottom safe-area insets; those test inputs are not claimed as Figma frame measurements.

Verify the app starts at Landing and that the displayed text, card counts, assets/placeholders, spacing, and screen order match the approved references. Exercise each logical viewport width with both aspect ratios below; verify no horizontal overflow, clipped controls, or content obscured by system UI.

| Logical width | Short phone (9:16) | Tall phone (9:19.5) |
|---:|---:|---:|
| 320 | 320×569 | 320×693 |
| 360 | 360×640 | 360×780 |
| 375 | 375×667 | 375×813 |
| 390 | 390×693 | 390×845 |
| 412 | 412×732 | 412×893 |

## Scope Verification

- Confirm Landing and Home remain local/offline previews.
- Confirm More only contacts the existing session API for current-user,
  registration, login, and logout behavior; no new backend routes or token auth
  are introduced.
- Confirm only Landing, Home, and More are added to the application-level navigation.
