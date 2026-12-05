# Research: Landing and Home Screens

## Decisions

### Central navigation and right-side More transition

- **Decision**: Define the three routes in one `go_router` configuration. Keep Landing as the entry route, navigate to Home from its primary action, and push More from Home so the back action returns to the previous Home state. Render More with a custom page transition that enters from the right and reverses on pop.
- **Rationale**: This preserves the specified full-screen More presentation and allows the router to own application navigation and back behavior. `go_router` exposes `CustomTransitionPage` with a transition builder and separate forward/reverse durations.
- **Alternatives considered**: A modal drawer or local-only overlay was rejected because the approved More design is a full-screen page and application navigation is required to use the central router. A stock platform transition was rejected because the source explicitly requires a right-side entrance.
- **Source**: [go_router `CustomTransitionPage` API](https://pub.dev/documentation/go_router/latest/go_router/CustomTransitionPage-class.html)

### Riverpod bootstrap and static content

- **Decision**: Wrap the Flutter app in a root `ProviderScope`. Use Riverpod only for app-level injection and any shared preview content that benefits from a provider; keep immutable presentation-only data simple and do not add asynchronous providers or notifiers without stateful behavior.
- **Rationale**: Riverpod documents `ProviderScope` as the Flutter widget that creates and exposes the provider container. This satisfies the project's required DI/state approach without introducing needless business or API layers for static data.
- **Alternatives considered**: A separate manually managed container was rejected because Riverpod recommends `ProviderScope` for Flutter applications. Network/future providers were rejected because the scoped content is local and synchronous.
- **Sources**: [Riverpod ProviderScope and containers](https://riverpod.dev/docs/concepts2/containers), [Riverpod providers](https://riverpod.dev/docs/concepts2/providers)

### Static content and existing manual-auth API boundary

- **Decision**: Keep Landing/Home and preview content local and offline. Use the existing Laravel session API only for manual registration, login, current-user restoration, and logout in the auth feature. Do not add endpoints or bearer-token authentication.
- **Rationale**: The backend already exposes the required routes and the frontend uses a Sanctum CSRF/session-cookie flow. Feature-first Clean Architecture and the centralized Dio client keep those requests out of pages/widgets.
- **Alternatives considered**: A new auth endpoint, bearer-token flow, or remote Home content was rejected because the request is to reuse the existing API and keep the preview screens local.
- **Contract**: See [mobile-auth-api.md](./contracts/mobile-auth-api.md) for request payloads, response fields, CSRF, cookie, origin, and error behavior.

### Assets and visual source

- **Decision**: Treat the three project screenshot references as the layout and visual authority. Bundle the exact existing DSF logo from `frontend/public/images/dhammaschoollogo.png` and Home hero photo from `frontend/public/images/heroimages/hero5.jpeg`; preserve other missing content imagery with neutral local placeholders rather than borrowing unrelated content or using screenshot crops as production assets.
- **Rationale**: The existing logo and hero image match the supplied frames. The repository has no approved individual card/avatar photos or Burmese font file. The spec directs missing asset fallback and forbids invented replacements.
- **Alternatives considered**: Remote images were rejected because this slice must work offline. Arbitrary stock images and screenshot crops were rejected because they would not be approved source assets.
- **Source references**: [Landing Page](../../mobile_design/landingpage.png), [Home Page](../../mobile_design/homepage.png), [More Page](../../mobile_design/morepage.png), `frontend/public/images/dhammaschoollogo.png`, and `frontend/public/images/heroimages/hero5.jpeg`

### Verification strategy

- **Decision**: Use unit tests for static content and auth transport/domain behavior, widget tests for screen structure/auth flows, and integration tests for screen navigation and offline use. Run Flutter formatter/analyzer/tests plus the existing backend auth and frontend auth compatibility tests.
- **Rationale**: The static screens have no domain rules, while manual auth has a concrete existing session contract. Tests must verify both without introducing backend contract changes.
- **Alternatives considered**: Empty domain tests and tests for trivial widget accessors were rejected in favor of observable auth, error, and screen behavior.

## Open Questions

None. The unavailable card/avatar imagery and Burmese font are handled by the documented placeholder/fallback assumption and do not block the route, layout, or test design.
