const API_BASE_URL = (import.meta.env?.VITE_API_BASE_URL || '/api').replace(
  /\/+$/,
  '',
)

function getCsrfToken() {
  const cookie = document.cookie
    .split('; ')
    .find((item) => item.startsWith('XSRF-TOKEN='))

  return cookie ? decodeURIComponent(cookie.slice('XSRF-TOKEN='.length)) : null
}

async function ensureCsrfCookie(signal) {
  const apiOrigin = new URL(API_BASE_URL, window.location.origin).origin
  let response

  try {
    response = await fetch(`${apiOrigin}/sanctum/csrf-cookie`, {
      credentials: 'include',
      headers: { Accept: 'application/json' },
      signal,
    })
  } catch (error) {
    if (error?.name === 'AbortError') throw error
    throw new Error('Unable to initialize a secure session. Please try again.', {
      cause: error,
    })
  }

  if (!response.ok) {
    throw new Error('Unable to initialize a secure session. Please try again.')
  }

  const token = getCsrfToken()
  if (!token) {
    throw new Error('Unable to initialize a secure session. Please try again.')
  }

  return token
}

function resolveUrl(path) {
  if (/^https?:\/\//i.test(path)) return path
  return `${API_BASE_URL}/${path.replace(/^\/+/, '')}`
}

export async function commerceRequest(
  path,
  { method = 'GET', body, signal, headers: extraHeaders = {} } = {},
) {
  const headers = { Accept: 'application/json', ...extraHeaders }
  const hasBody = body !== undefined
  const isFormData = typeof FormData !== 'undefined' && body instanceof FormData

  if (hasBody && !isFormData) {
    headers['Content-Type'] = 'application/json'
  }

  if (method !== 'GET') {
    headers['X-XSRF-TOKEN'] = await ensureCsrfCookie(signal)
  }

  let response
  try {
    response = await fetch(resolveUrl(path), {
      method,
      credentials: 'include',
      headers,
      body: hasBody ? (isFormData ? body : JSON.stringify(body)) : undefined,
      signal,
    })
  } catch (error) {
    if (error?.name === 'AbortError') throw error
    throw new Error('Unable to connect to the shop right now. Please try again.', {
      cause: error,
    })
  }

  let payload
  try {
    payload = await response.json()
  } catch {
    throw new Error('The server returned an invalid commerce response.')
  }

  if (!response.ok) {
    const validationMessages = Object.values(payload?.errors || {})
      .flat()
      .filter((message) => typeof message === 'string')
    const error = new Error(
      validationMessages.join(' ') ||
        payload?.message ||
        'The request could not be completed. Please try again.',
    )
    error.status = response.status
    error.errors = payload?.errors || {}
    throw error
  }

  return payload
}

export function unwrapResource(payload, resourceName) {
  if (!payload?.data || typeof payload.data !== 'object') {
    throw new Error(`The server returned an unsupported ${resourceName} response.`)
  }

  return payload.data
}

