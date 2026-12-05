const API_BASE_URL = (
  import.meta.env?.VITE_API_BASE_URL || '/api'
).replace(/\/+$/, '')

export async function publicContentRequest(path, signal) {
  let response

  try {
    response = await fetch(`${API_BASE_URL}${path}`, {
      credentials: 'include',
      headers: { Accept: 'application/json' },
      signal,
    })
  } catch (error) {
    if (error?.name === 'AbortError') throw error
    throw new Error('Unable to connect right now. Please try again.', { cause: error })
  }

  let payload
  try {
    payload = await response.json()
  } catch {
    throw new Error('The server returned an invalid response.')
  }

  if (!response.ok) {
    const error = new Error(
      payload?.message ||
        (response.status === 404 ? 'This content could not be found.' : 'Unable to load content. Please try again.'),
    )
    error.status = response.status
    throw error
  }

  return payload
}

export function validateCollection(payload) {
  if (!Array.isArray(payload?.data) || !payload?.links || !payload?.meta) {
    throw new Error('The server returned an unsupported content collection.')
  }

  return payload
}

export function validateDetail(payload) {
  if (!payload?.data || typeof payload.data !== 'object') {
    throw new Error('The server returned an unsupported content detail.')
  }

  return payload.data
}
