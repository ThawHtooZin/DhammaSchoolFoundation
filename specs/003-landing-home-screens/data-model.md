# Data Model: Landing and Home Screens

Landing/Home preview content remains immutable and presentation-only. Manual authentication adds the `AuthUser` domain entity and uses secure session-cookie storage; static preview content does not receive unnecessary Domain or Data layers.

## Home Preview Item

Represents one static news, learning/activity, or shop card.

| Field | Type / shape | Rules |
|---|---|---|
| `id` | Stable local string | Unique within the preview collection. |
| `section` | `news`, `learningActivity`, or `shop` | Determines which approved Home section renders the item. |
| `title` | Burmese display string | Required; preserve the approved source text exactly. |
| `summary` | Optional Burmese display string | Used only for cards that show a summary in the reference. |
| `imageAsset` | Optional local asset key | Must resolve to an approved bundled asset; otherwise render the neutral fallback. |
| `priceLabel` | Optional display string | Present only for shop cards; preserve the approved display value. |
| `displayOrder` | Non-negative integer | Defines ordering within the section; no runtime re-sorting by title. |

### Collection constraints

- The Home screen has three ordered content sections: news/announcements, learning/activity, and shop.
- Each section has two preview cards, in the order shown in the approved frame.
- An empty section retains its heading and renders an empty message.
- A missing or undecodable image does not remove its card or alter its text/layout.
- Preview items are not fetched, persisted, or associated with an authenticated user.

## Home Shortcut

Represents one of the four display tiles under the Home hero.

| Field | Type / shape | Rules |
|---|---|---|
| `id` | Stable local string | Unique among the four shortcuts. |
| `label` | Burmese display string | Required; preserve approved wording. |
| `icon` | Semantic icon identifier | Must match the meaning and visual style of the approved reference. |
| `displayOrder` | Non-negative integer | Preserves the reference order. |

Shortcuts are preview-only and do not declare destinations in this slice.

## Guest Profile Preview

Contains only an optional avatar asset used by the guest presentation; it contains no name, credentials, or session data.

| Field | Type / shape | Rules |
|---|---|---|
| `avatarAsset` | Optional local asset key | Use a neutral placeholder if the approved avatar is unavailable. |

## Authenticated User

Represents the user returned by the existing Laravel session API.

| Field | Type / shape | Rules |
|---|---|---|
| `id` | Integer | Required; backend user identifier. |
| `name` | String | Required; backend name, maximum 255 characters at registration. |
| `email` | String | Required; valid email, maximum 255 characters, unique at registration. |

The domain entity contains only user data; cookies and credentials are not part of the entity. The More profile displays `name` as its only profile text, with no subtitle.

## Authentication State

| State | Meaning |
|---|---|
| Loading | Session restoration or a manual auth request is in progress. |
| Guest | No valid session exists; guest sign-in/register actions remain available. |
| Authenticated | A valid session resolves to an `AuthUser`. |
| Error | A network/configuration/server error prevented the request; surface the error and keep static browsing available. |

Session cookies are persisted through platform-secure storage. Passwords and bearer tokens are never persisted or returned by the existing API.

## More Menu Group and Item

Represents the grouped static rows on More.

| Field | Type / shape | Rules |
|---|---|---|
| Group `id` | Stable local string | One of `learn`, `account`, or `aboutDsf`. |
| Group `heading` | Display string | Uses the screenshot's group heading and order. |
| Group `items` | Ordered list of menu items | Learn has three, Account has four, About DSF has four. |
| Item `id` | Stable local string | Unique within the group. |
| Item `label` | Burmese display string | Required; preserve screenshot copy. |
| Item `icon` | Semantic icon identifier | Matches the approved row icon. |
| Item `badgeCount` | Optional non-negative integer | Only present on the row with the visible badge in the reference. |

Menu rows are inert preview affordances in this scope. They do not have route targets or mutation callbacks.

## Screen and Route State

| State | Entry | Exit / behavior |
|---|---|---|
| Landing | App startup at `/` | Primary action routes to `/home`. |
| Home | `/home` | More control pushes `/more`; other visible preview controls stay on this route. |
| More | `/more` pushed from Home | Back chevron or device back pops to the preserved Home route and state. |
| Guest | No valid auth session | Can browse all three screens and open manual sign-in/register. |
| Authenticated More | `/more` with a valid session | Shows `AuthUser.name` only and supports session logout. |
| Auth request error | API/network/configuration failure | Shows an actionable error without blocking Landing/Home browsing. |
| Local image loading | Image placeholder | Replaced by the local image on successful load. |
| Local image failure | Image decode/missing asset | Stable neutral placeholder; surrounding UI remains usable. |
| Empty section | Preview section has no items | Heading remains and an in-place empty message is shown. |

Landing/Home preview content has no remote loading/error state. Auth session restoration and requests use the loading, guest, authenticated, and error states defined above.
