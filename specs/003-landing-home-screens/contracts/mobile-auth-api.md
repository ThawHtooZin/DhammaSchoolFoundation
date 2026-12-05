# Mobile Manual Authentication API Contract

## Scope

The Flutter app consumes the existing Laravel manual-auth session API. This contract does not add or change backend routes, response bodies, or bearer-token authentication. Landing and Home remain usable without authentication or network access.

## Configuration and Session

- `API_BASE_URL` is the reachable backend origin, without an `/api` suffix.
- `AUTH_ORIGIN` is the frontend origin already allowed by the backend's Sanctum stateful-domain and CORS configuration.
- Send `Accept: application/json` on requests and `Content-Type: application/json` for JSON payloads.
- Use one cookie jar for the CSRF-cookie and API requests. Persist session cookies only through platform-secure storage; do not persist passwords or tokens.
- Before login, registration, and logout, call `GET /sanctum/csrf-cookie`.
- For state-changing requests, read the `XSRF-TOKEN` cookie from the cookie jar, URL-decode its value, and send it as `X-XSRF-TOKEN`.
- Session authentication is cookie-based. The API does not return a bearer token.

## Endpoints

### `POST /api/register`

Request JSON:

```json
{
  "name": "Member Name",
  "email": "member@example.com",
  "password": "at-least-eight-characters",
  "password_confirmation": "at-least-eight-characters"
}
```

Validation rules: `name` is required string max 255; `email` is required valid email max 255 and unique; `password` is required string min 8 and confirmed.

Success response: HTTP 201 with `{ "message": "...", "user": { "id": 1, "name": "...", "email": "..." } }`. The session is authenticated.

Validation failure: HTTP 422 JSON containing `message` and field-specific `errors`.

### `POST /api/login`

Request JSON:

```json
{
  "email": "member@example.com",
  "password": "member-password"
}
```

Success response: HTTP 200 with `{ "message": "...", "user": { "id": 1, "name": "...", "email": "..." } }`. Invalid credentials return HTTP 401 with a `message`.

### `GET /api/user`

Returns HTTP 200 with `{ "user": { "id": 1, "name": "...", "email": "..." } }` for a valid session. An unauthenticated/expired session returns HTTP 401 and maps to guest state.

### `POST /api/logout`

Call after `GET /sanctum/csrf-cookie` with the session cookie and decoded XSRF header. Success returns HTTP 200 with a `message` and invalidates the session.

## Client Behavior

- Parse the user fields into a domain `AuthUser`; keep transport DTOs in the Data layer.
- Preserve server messages and field-validation errors for display in the corresponding form.
- Do not mark the user authenticated until a successful register/login response contains a valid user.
- A `GET /api/user` 401 means guest. Network, configuration, and server failures are surfaced separately and must not prevent static screen browsing.
- Do not implement Google/Apple login, password recovery, a new endpoint, or a token flow.
