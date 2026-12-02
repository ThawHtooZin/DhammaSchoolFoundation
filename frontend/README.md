# Frontend deployment

The React app is deployed to GitHub Pages at `https://dsfapi.protechmm.com` by
`.github/workflows/deploy-frontend.yml` whenever changes are pushed to `main`.
The workflow builds the app, preserves React Router routes on refresh, and
publishes the `frontend/dist` directory.

## One-time GitHub setup

1. In the repository, open **Settings → Pages** and set the source to **GitHub
   Actions**.
2. Open **Settings → Secrets and variables → Actions → Variables** and add
   `VITE_API_BASE_URL` with the public Laravel API URL ending in `/api`, for
   example `https://api.protechmm.com/api`. This is a public URL, not a secret.
   The workflow intentionally fails if this variable is missing.
3. Configure DNS for `dsfapi.protechmm.com` with a CNAME record pointing to
   `thawhtoozin.github.io`, then enable HTTPS in **Settings → Pages** once
   GitHub has verified the domain.
4. Push a change to `main` (or manually run the **Deploy frontend** workflow
   from the Actions tab).

## Laravel API setup

The frontend is static-hosted; the Laravel backend must also be deployed at the
API URL configured above. For cookie-based Sanctum login, configure the backend
environment with:

```dotenv
APP_URL=https://api.protechmm.com
FRONTEND_URL=https://dsfapi.protechmm.com
SANCTUM_STATEFUL_DOMAINS=dsfapi.protechmm.com
SESSION_DOMAIN=.protechmm.com
SESSION_SECURE_COOKIE=true
```

Keep the frontend and API under the same parent domain so the browser can use
the secure session and CSRF cookies. After changing backend environment values,
refresh Laravel's cached configuration. The backend CORS config allows
credentialed requests only from `FRONTEND_URL`.

For local development, the Vite server continues proxying `/api` and
`/sanctum` to `http://127.0.0.1:8000`; set `VITE_API_PROXY_TARGET` to override
that target.
