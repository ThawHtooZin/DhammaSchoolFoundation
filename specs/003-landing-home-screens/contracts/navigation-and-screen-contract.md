# Navigation and Screen Contract

## Scope

This is the user-facing interface contract for the approved screens and manual-auth forms. Landing/Home preview content remains local; the auth API contract is defined in [mobile-auth-api.md](./mobile-auth-api.md).

## Routes

| Route | Screen | Entry behavior |
|---|---|---|
| `/` | Landing Page | Initial route on app launch. |
| `/home` | Home Page | Reached from the Landing Page primary action. |
| `/more` | More Page | Pushed from the Home More control; enters from the right. |
| `/sign-in` | Sign In Page | Opened from a guest More profile or Register; remains in the central router. |
| `/register` | Register Page | Opened from a guest More profile or Sign In; remains in the central router. |

All application-level routing is registered in the central router and uses `go_router`. The More route must be pushed so closing it restores the prior Home route and its scroll position. More's back chevron and the device back action close the route.

## Screen Contracts

### Landing Page

- Show the supplied DSF logo, Burmese and English organization text, Burmese welcome message, gradient, and primary action in the screenshot's arrangement.
- The primary action opens `/home`.
- Logo and welcome text are presentational.

### Home Page

- Keep the header, hero, four shortcuts, news cards, learning/activity cards, shop cards, and bottom navigation in the order specified by the reference.
- More navigation opens `/more`.
- Other shortcuts, cards, view-all labels, and notification affordances do not navigate or cause side effects in this slice.
- Preview collections are local. Empty sections retain their heading; failed local images render a neutral placeholder.

### More Page

- Show the back/title header, guest actions or authenticated profile, Learn (3 rows), Account (4 rows), About DSF (4 rows), and version footer in the approved order.
- When authenticated, show the API user's name as the only profile text; do not show a subtitle or the “Dhamma School Member” placeholder. Provide a separate logout action.
- Back chevron and device back action pop `/more`.
- Menu rows are preview-only and have no navigation or mutation behavior.

## Accessibility Contract

- Expose meaningful screen-reader labels for the primary action, More navigation, back action, and other actionable controls.
- Mark decorative images/icons as decorative; provide useful alternative text for content images.
- Preserve visual-order traversal, readable Burmese glyphs, contrast, safe-area handling, and minimum 48-logical-pixel target size for actionable controls.

## State and Error Contract

- Landing and Home local static data do not show a network spinner or request error.
- Auth state distinguishes loading, guest, authenticated, and request-error states without blocking static browsing.
- During app initialization, retain the platform launch screen until Landing is ready.
- Local image loading/failure uses a neutral placeholder without shifting the layout.
- An empty preview section stays visible with an in-place empty message.
- A startup failure to show Landing presents a recoverable error with retry.
