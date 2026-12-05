# Feature Specification: Landing and Home Screens

**Feature Branch**: Not specified

**Created**: 2026-12-04

**Status**: Draft

**Input**: User description: Create the first DSF Flutter mobile vertical slice for the approved Landing Page, Home Page, and More Page designs.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Enter the DSF mobile app (Priority: P1)

A first-time visitor sees the DSF Landing Page, recognizes the organization and its purpose, and uses the primary call to action to reach the Home Page.

**Why this priority**: This is the app's entry point and the start of the requested three-screen flow.

**Independent Test**: Launch the app, verify the Landing Page, activate its primary button, and verify that the Home Page appears.

**Acceptance Scenarios**:

1. **Given** the app has launched, **When** the visitor views the first screen, **Then** the Landing Page displays the DSF logo, Burmese and English organization text, Burmese welcome message, and primary call to action shown in the approved design.
2. **Given** the Landing Page is visible, **When** the visitor activates its primary call to action, **Then** the Home Page is shown.
3. **Given** the Landing Page is first displayed, **When** its entrance animation runs, **Then** the logo, organization text, welcome message, and primary call to action animate downward one after another, each fading into its approved layout position.

---

### User Story 2 - Browse the DSF home preview (Priority: P1)

A visitor explores the Home Page to see DSF announcements, learning/activity previews, and shop previews in the layout shown by the approved design.

**Why this priority**: The Home Page is the central screen in this vertical slice and demonstrates the core mobile content layout.

**Independent Test**: Open the Home Page and verify the header, hero image, shortcut row, content sections, cards, and bottom navigation are visible and scrollable without requiring an account or network.

**Acceptance Scenarios**:

1. **Given** the Home Page is visible, **When** the visitor browses its content, **Then** the header, hero/banner, four shortcut tiles, news cards, learning/activity cards, shop cards, and bottom navigation match the approved frame.
2. **Given** a Home Page card or shortcut is shown, **When** the visitor views or activates it, **Then** it does not open an unapproved screen or cause an external side effect in this slice.
3. **Given** a Home Page section has no preview entries, **When** it is displayed, **Then** the section remains in place and shows a concise empty message rather than disappearing or rendering a broken card.

---

### User Story 3 - Open and leave the More Page (Priority: P1)

A visitor opens the More Page from Home, sees the profile preview and grouped menu, and returns to Home using the visible back control or device back action.

**Why this priority**: The More Page is the third approved screen and the only secondary navigation destination in this slice.

**Independent Test**: From Home, open More, verify its header/profile/menu groups, then close it and confirm Home is restored.

**Acceptance Scenarios**:

1. **Given** the Home Page is visible, **When** the visitor chooses the More control, **Then** the More Page enters from the right and displays as the approved full-screen panel.
2. **Given** the More Page is visible, **When** the visitor activates its back chevron or the device back action, **Then** the More Page closes and the previous Home state is restored.
3. **Given** a menu row is visible, **When** the visitor activates it, **Then** no additional page or unapproved behavior is introduced by this feature.

### User Story 4 - Sign in or register with the existing API (Priority: P1)

A visitor can use the existing manual sign-in and registration screens to authenticate against the Laravel API. After authentication, More shows the account's real name and no subtitle; a visitor can still browse Home and More as a guest.

**Why this priority**: Manual authentication is required for the mobile app to use existing member accounts without changing the backend contract.

**Independent Test**: Configure the API and stateful frontend origin, register a valid email account, verify the authenticated More profile shows only the returned name, log out to guest mode, and verify login and registration errors are visible.

**Acceptance Scenarios**:

1. **Given** a visitor submits valid registration details, **When** the app calls the existing registration API, **Then** the account is registered, the session is retained, and More displays the returned user's name without a subtitle.
2. **Given** a registered member submits a valid email and password, **When** the app calls the existing login API, **Then** the member is authenticated and More displays the returned user's name without a subtitle.
3. **Given** credentials or registration fields are invalid, **When** the API rejects the request, **Then** the app displays the server's authentication or field-validation errors and does not show a successful login state.
4. **Given** the visitor logs out or has no valid session, **When** More is displayed, **Then** the app shows the guest actions and remains browsable without authentication.
5. **Given** the app starts with an existing valid session, **When** it requests the current user, **Then** the session is restored and More displays that user's name; if the request fails for a network/configuration reason, the error is surfaced without blocking the static screens.

### Edge Cases

- At narrow screen widths or with large text, Burmese labels and card content remain legible; content may scroll vertically rather than overlap or clip.
- Safe areas, status bars, and bottom system insets do not obscure the Home header, bottom navigation, or More Page controls.
- If an image asset is unavailable or cannot be decoded, its space remains stable and a neutral placeholder is shown; surrounding text and navigation remain usable.
- Empty preview collections show an in-place empty message without collapsing the section or changing the route.
- If the app is backgrounded while More is open, returning to it preserves the route and allows the visitor to return to Home.
- A network outage does not block this slice because its content is supplied as local preview data.
- Burmese text remains readable when the preferred typeface is unavailable by falling back to a font with Burmese glyph coverage.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The app MUST open on the approved Landing Page and provide one primary call to action that navigates to the Home Page.
- **FR-002**: The Landing Page MUST show the DSF logo, Burmese and English organization name, Burmese welcome message, green gradient background, and cream-colored call-to-action control as shown in the approved reference.
- **FR-003**: The Home Page MUST show the green DSF header, organization branding, language indicator, notification/profile icon affordances, hero/banner image, four shortcut tiles, content sections, and bottom navigation shown in the approved reference.
- **FR-004**: The Home Page content sections MUST include the visible announcement/news previews, learning or activity previews, and shop previews in the same order and card arrangement as the approved reference.
- **FR-005**: The More Page MUST enter from the right when opened from Home and MUST show its back control, page title, profile preview card, and the Learn, Account, and About DSF menu groups in the approved order.
- **FR-006**: The More Page MUST show the guest profile actions when unauthenticated and the authenticated user's returned `name` as the only profile text when signed in; it MUST NOT show the placeholder “Dhamma School Member” or a subtitle beneath the authenticated name. The menu groups MUST show their approved Burmese labels, leading icons, row separators, trailing chevrons, and visible count badge.
- **FR-007**: The More Page MUST close through its back chevron and the device back action, restoring the preceding Home state.
- **FR-008**: Application-level navigation MUST be restricted to the three approved screens. Shortcuts, cards, section links, notification/profile affordances, and More menu items MUST NOT introduce unapproved destinations or side effects.
- **FR-009**: All text, labels, order, and imagery MUST follow the supplied approved frame images. The feature MUST NOT add screens, rename the approved screens, or redesign their content.
- **FR-010**: All Landing, Home, and More screen content MUST use local static preview data in this slice. No Laravel API endpoint is required or called by these screens.
- **FR-011**: The Home Page MUST remain usable without network access. A missing preview image MUST use a stable visual placeholder, and an empty preview section MUST show an in-place empty state.
- **FR-012**: Landing and Home preview content MUST remain local and usable offline. The API-backed More authentication state MUST expose loading, guest, authenticated, and error states without moving API calls into pages or widgets.
- **FR-013**: Authentication MUST NOT be required to browse Landing, Home, or More. Manual sign-in and registration MUST use the existing Laravel session API; backend authentication behavior and contract MUST remain unchanged.
- **FR-014**: The implementation MUST use Flutter, feature-first Clean Architecture, `go_router` for all application-level navigation, and Riverpod for state management and dependency injection.
- **FR-015**: Presentation, Domain, and Data layers MUST be used for API-backed behavior. Static preview-only content MUST NOT receive unnecessary API, repository, or use-case layers.
- **FR-016**: Pages and widgets MUST NOT call Dio, APIs, or data sources directly. The approved auth behavior MUST use Dio through the centralized API client and Data layer.
- **FR-017**: API models MUST remain separate from domain entities; business logic MUST remain outside widgets; shared theme tokens and shared widgets MUST be reused.
- **FR-018**: The visual implementation MUST reproduce the supplied references at phone sizes and adapt to other supported phone dimensions without horizontal overflow, clipped controls, or hidden content.
- **FR-019**: The implementation MUST preserve unrelated Flutter, React, Laravel Blade, and backend behavior. The approved Flutter auth UI may call the existing API, but MUST NOT add or change backend endpoints, switch to bearer-token authentication, or alter the React auth flow.
- **FR-020**: The application MUST provide accessible labels and semantics for controls and images, maintain readable text contrast, support screen-reader traversal in visual order, and provide touch targets of at least 48 logical pixels for actionable controls.
- **FR-021**: On initial display, the Landing Page MUST animate its logo, organization text, welcome message, and primary call to action sequentially, with each element fading in while moving downward into its approved layout position; the sequence MUST be slower than a single simultaneous entrance, preserve the page content and final layout, and retain CTA navigation behavior.
- **FR-022**: Registration MUST send `name`, `email`, `password`, and `password_confirmation` to the existing `POST /api/register` endpoint. The backend constraints are: name required string max 255; email required valid email max 255 and unique; password required string min 8 and confirmed.
- **FR-023**: Login MUST send `email` and `password` to the existing `POST /api/login` endpoint; the mobile form MUST accept email only.
- **FR-024**: The mobile client MUST establish a Sanctum CSRF cookie before login, registration, and logout, retain the session cookie securely, and send the URL-decoded `XSRF-TOKEN` cookie as `X-XSRF-TOKEN` on state-changing requests.
- **FR-025**: Authenticated user state MUST be restored through `GET /api/user` and logout MUST use `POST /api/logout`; responses contain the user `id`, `name`, and `email` and do not contain a bearer token.
- **FR-026**: The API base URL and stateful auth origin MUST be configurable at build time. The configured auth origin MUST match an origin accepted by the existing backend's Sanctum stateful and CORS configuration.
- **FR-027**: Authentication and validation errors from the API MUST remain visible to the visitor, loading MUST prevent duplicate submissions, and failed requests MUST NOT produce a success-shaped authenticated state.
- **FR-028**: Google/Apple sign-in and password recovery are not part of this auth increment and MUST NOT be represented as working flows.

### Screen Content and Interaction Details

#### Landing Page

- **Purpose**: Introduce Dhamma School Foundation and provide entry into the mobile Home Page.
- **Visible content**: Full-screen green gradient; centered DSF seal/logo with its embedded ribbon; Burmese organization name with English “Dhamma School” beneath; large Burmese welcome text; cream rounded primary button with Burmese text and a right chevron.
- **Interaction**: The primary button opens Home. The logo and text are presentational.

#### Home Page

- **Purpose**: Present a compact preview of the foundation's announcements, learning/activity material, and shop items.
- **Visible content, top to bottom**:
  1. Deep-green header with compact DSF mark and Burmese organization name, “EN” language indicator, notification icon, and profile icon.
  2. Wide hero/banner photograph with rounded corners.
  3. A row of four rounded shortcut tiles, each with a green icon and Burmese label.
  4. Announcement/news section heading and view-all affordance, followed by two horizontal image-and-text cards.
  5. Learning/activity section heading and view-all affordance, followed by two horizontal image-and-text cards.
  6. Shop section heading and view-all affordance, followed by two image-led product cards with Burmese titles and green prices.
  7. Deep-green bottom navigation with Home selected and the other items shown as in the approved frame.
- **Interaction**: The More navigation control opens More. Other shortcut, card, header-icon, and view-all affordances remain preview-only and do not navigate or trigger service requests in this scope.

#### More Page (slide out from right)

- **Purpose**: Provide the approved grouped menu and profile preview as the Home Page's right-side secondary panel.
- **Visible content, top to bottom**:
  1. Header with back chevron and Burmese page title.
  2. Green profile card with guest actions when unauthenticated; when authenticated, show the API user's name as the only profile text and no subtitle.
  3. **LEARN** group with three Burmese menu rows.
  4. **ACCOUNT** group with four Burmese menu rows, including the displayed count badge.
  5. **ABOUT DSF** group with four Burmese menu rows.
  6. Centered version and “Dhamma School Foundation” footer.
- **Interaction**: Back chevron and system back close the panel. Guest sign-in/register controls open their existing forms. An authenticated user can log out; menu rows remain preview-only.

### Content, Services, and Authentication

- **Static for this slice**: Landing/Home content, preview news/activity/learning/shop records, guest profile actions, displayed badge count, version footer, and all screen imagery.
- **Dynamic/API content**: Authenticated profile data (`id`, `name`, `email`) from the existing Laravel session API.
- **Laravel API endpoints**: Use only `GET /sanctum/csrf-cookie`, `POST /api/register`, `POST /api/login`, `GET /api/user`, and `POST /api/logout`; do not add endpoints or bearer tokens.
- **Authentication**: Authentication is optional for browsing. Auth requests use the existing Sanctum session-cookie contract, persist session cookies securely, and never persist passwords.
- **Replaceability**: Keep Home preview data local. Keep auth access behind feature Data/Domain/Presentation layers and the central API client.

### Loading, Empty, and Error States

- **Loading**: Landing and Home use local preview data. Auth state may show loading while restoring a session or submitting a form; disable duplicate form submissions. During initial app setup, retain the platform launch screen until Landing is ready. Image slots may show a neutral placeholder while a local image is loading.
- **Empty**: If a preview section has no entries, keep its heading and show a concise empty message in the section.
- **Error**: If a local image is missing or fails to decode, show its neutral placeholder and keep the rest of the screen usable. If initial app setup cannot display Landing, show a recoverable startup error. Auth API errors must be shown on the relevant form/profile state with a retry path where applicable; they do not block static browsing.

### Visual Specification

The supplied project references are [Landing Page](../../mobile_design/landingpage.png), [Home Page](../../mobile_design/homepage.png), and [More Page](../../mobile_design/morepage.png). These screenshots are the visual source of truth; the following values are reference estimates from the supplied images, not permission to redesign them. If exact Figma token values become available, use those values while preserving the approved frame.

- **Colors**:
  - DSF deep green: `#126B36` for the Home header, More profile card, selected navigation, and green icon/text accents.
  - Landing gradient: bright leaf green near `#2FC65C` blending into deep green near `#008343`.
  - Landing action: warm cream near `#FFF9EA`, with dark-green text and chevron.
  - Content background: near-white cool gray near `#F6F7F9`; cards white; borders/dividers near `#E3E9E8`; body text near `#202820`.
- **Typography**: Preserve the screenshot's Burmese-first text hierarchy and mixed Burmese/Latin treatment. Use a Burmese-capable typeface with a clean sans-serif appearance; use matching Latin glyphs. The exact font file/family is not present in the screenshot references and MUST be selected only if it preserves the reference appearance and full Burmese glyph coverage.
- **Spacing**: Compact phone layout; approximately 8 logical pixels of horizontal content inset, 8–12 pixels between stacked sections, and consistent inner card padding. Keep the hero, shortcuts, cards, and bottom bar proportions aligned to the reference.
- **Radius**: Small rounded corners (approximately 8 pixels) for Home cards, hero, and shortcut tiles; approximately 10–12 pixels for the More profile and grouped menu cards; pill-like Landing call-to-action.
- **Shadows and borders**: Use subtle card separation only where visible in the reference; prefer fine cool-gray borders and very light shadows, not elevated or dark shadows.
- **Icons and component styles**: Use consistent simple green line icons, right chevrons, fine row separators, rounded image crops, compact section headings, and the filled deep-green bottom navigation shown in the references.
- **Assets**: Provide the DSF seal/logo, Home banner photograph, news/activity thumbnails, shop product images, and More profile avatar as local app assets. Use the exact source imagery from the approved design where available; do not substitute unrelated images. The reference screenshots themselves are design references, not individual production assets.
- **Responsive layout**: Preserve the same hierarchy and card order on narrow and tall phones; allow vertical scrolling for content; respect safe areas. Do not introduce tablet-specific layouts or additional navigation.

### Architecture and Test Requirements

- Organize implementation by feature and keep reusable app shell, router, theme tokens, and shared components reusable.
- Use `go_router` for the Landing-to-Home transition and Home-to-More right-side transition. Use Riverpod consistently for app state/dependency injection; small transient presentation-only state may remain local.
- Apply Presentation, Domain, and Data layers only where API-backed behavior exists. The static preview screens do not require API-backed domain/data layers.
- If API-backed behavior is added in a later approved scope, use centralized Dio/API-client access from the Data layer, separate transport models from Domain entities, and expose state through Presentation abstractions.
- **Unit tests MUST cover** the static preview content shape/order and any non-widget content selection or state logic that is introduced. Do not add empty domain-layer tests when no domain behavior exists.
- **Widget tests MUST cover** required content on all three pages, Landing CTA navigation, More open/close behavior, empty preview sections, missing-image fallback, accessibility labels, and narrow/large-text layouts.
- **Integration tests MUST cover** app launch at Landing, Landing-to-Home navigation, Home-to-More right-side navigation, return to the same Home state, and offline use of all three screens.
- **Quality gates**: `flutter analyze`, `dart format`, and all relevant unit, widget, and integration tests MUST pass for the changed Flutter feature.
- **Scope check**: Tests MUST confirm these routes do not change unrelated Flutter routes or existing React, Laravel Blade, authentication, or backend behavior.

### Key Entities *(include if feature involves data)*

- **Preview content item**: A local, display-only news, learning/activity, or shop entry with its approved Burmese title, optional summary, image, and (for shop items) displayed price.
- **Profile preview**: A display-only avatar, name, and menu badge value shown on More; it does not represent an authenticated user session.
- **Approved screen reference**: One of the three supplied Landing Page, Home Page, or More Page images that defines screen content, order, and visual appearance.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100% of the three approved screens are reachable in the specified order: Landing Page to Home Page to More Page, with More returning to the previous Home state.
- **SC-002**: At least 90% of first-time test participants can complete the three-screen flow and return to Home without assistance.
- **SC-003**: All visible sections, card counts, menu groups, and primary controls in the delivered screens match the supplied approved references; no unapproved screen is introduced.
- **SC-004**: At 320 logical pixels wide and at supported larger phone widths, all three screens remain usable without horizontal scrolling, obscured primary controls, or overlapping text.
- **SC-005**: Every actionable control is screen-reader identifiable and has a touch target of at least 48 logical pixels; all Burmese labels remain readable with a Burmese-capable font.
- **SC-006**: All three screens can be browsed with network access disabled, and missing images or empty preview collections do not prevent navigation.
- **SC-007**: 100% of automated tests for the specified user flows, screen content, and fallback states pass.
- **SC-008**: Manual mobile authentication uses only the existing session API contract; no backend endpoint, bearer-token flow, React auth flow, or unrelated client/backend behavior changes.

## Assumptions

- The three supplied screenshots and matching files under `mobile_design/` represent the approved Figma frames and take precedence over inferred styling estimates.
- The exact Burmese copy and item data are to be copied from the approved screenshots or supplied design assets; text must not be invented or translated.
- Design measurements and color values above are estimates because the supplied sources are raster screenshots rather than inspectable Figma metadata.
- Preview photos, logo artwork, and font assets must be sourced from approved project/design assets; if a production asset is not yet available, use a neutral placeholder until supplied rather than an unrelated substitute.
- Landing and Home content remains static for this vertical slice. The existing manual Laravel auth endpoints are already available and are consumed without backend changes.
- Authentication is not needed to browse. An authenticated More profile replaces the demo placeholder with the API user's real name.
- The visible controls that would ordinarily lead to other parts of the app remain non-navigating preview affordances because those destinations are outside the approved three-screen scope.
- This specification covers phone layouts only; tablet-specific layouts and future screens are out of scope.
