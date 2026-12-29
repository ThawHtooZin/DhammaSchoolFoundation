const API_BASE_URL = (import.meta.env?.VITE_API_BASE_URL || "/api").replace(
  /\/$/,
  "",
);
const LEGACY_TOKEN_KEY = "dhamma-school-auth-token";

if (typeof window !== "undefined") {
  window.localStorage.removeItem(LEGACY_TOKEN_KEY);
}
function getCsrfToken() {
  const cookie = document.cookie
    .split("; ")
    .find((item) => item.startsWith("XSRF-TOKEN="));

  return cookie ? decodeURIComponent(cookie.slice("XSRF-TOKEN=".length)) : null;
}

async function ensureCsrfCookie() {
  const apiOrigin = new URL(API_BASE_URL, window.location.origin).origin;
  const response = await fetch(`${apiOrigin}/sanctum/csrf-cookie`, {
    credentials: "include",
    headers: { Accept: "application/json" },
  });

  if (!response.ok) {
    throw new Error("Unable to initialize a secure session. Please try again.");
  }
}

async function request(path, { method = "GET", payload } = {}) {
  const headers = { Accept: "application/json" };

  if (payload) {
    headers["Content-Type"] = "application/json";
  }

  const csrfToken = getCsrfToken();
  if (csrfToken && method !== "GET") {
    headers["X-XSRF-TOKEN"] = csrfToken;
  }

  const response = await fetch(`${API_BASE_URL}/${path}`, {
    method,
    credentials: "include",
    headers,
    body: payload ? JSON.stringify(payload) : undefined,
  });

  let data;
  try {
    data = await response.json();
  } catch {
    throw new Error("The server returned an invalid response.");
  }

  if (!response.ok) {
    const error = new Error(
      data.message || "The request could not be completed.",
    );
    error.errors = data.errors || {};
    error.status = response.status;
    throw error;
  }

  return data;
}

export function requestRegistrationCode(email, locale) {
  return ensureCsrfCookie().then(() =>
    request("register/code", { method: "POST", payload: { email, locale } }),
  );
}

export function registerUser(credentials) {
  return ensureCsrfCookie().then(() =>
    request("register", { method: "POST", payload: credentials }),
  );
}

export function loginUser(credentials) {
  return ensureCsrfCookie().then(() =>
    request("login", { method: "POST", payload: credentials }),
  );
}

export function getCurrentUser() {
  return request("user");
}

export function logoutUser() {
  return ensureCsrfCookie().then(() => request("logout", { method: "POST" }));
}

export function requestAccountDeletionCode(email, locale) {
  return ensureCsrfCookie().then(() =>
    request("account-deletion/code", { method: "POST", payload: { email, locale } }),
  );
}

export function verifyAccountDeletionCode(email, code) {
  return ensureCsrfCookie().then(() =>
    request("account-deletion/verify", { method: "POST", payload: { email, code } }),
  );
}

export function confirmAccountDeletion(token) {
  return ensureCsrfCookie().then(() =>
    request("account-deletion/confirm", { method: "POST", payload: { token } }),
  );
}
