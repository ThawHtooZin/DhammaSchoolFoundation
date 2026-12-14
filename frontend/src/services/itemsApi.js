const API_BASE_URL = (import.meta.env.VITE_API_BASE_URL || '/api').replace(
  /\/+$/,
  '',
)

async function request(path, signal) {
  let response

  try {
    response = await fetch(`${API_BASE_URL}${path}`, {
      credentials: 'include',
      headers: { Accept: 'application/json' },
      signal,
    })
  } catch (error) {
    if (error?.name === 'AbortError') {
      throw error
    }

    throw new Error(
      'Unable to connect to the shop right now. Please try again.',
      { cause: error },
    )
  }

  let payload

  try {
    payload = await response.json()
  } catch {
    throw new Error('The server returned an invalid shop response.')
  }

  if (!response.ok) {
    const error = new Error(
      payload?.message ||
        (response.status === 404
          ? 'This item is no longer available.'
          : 'Unable to load shop information. Please try again.'),
    )
    error.status = response.status
    error.errors = payload?.errors || {}
    throw error
  }

  return payload
}

export async function fetchItems({ page = 1, signal } = {}) {
  if (!Number.isInteger(page) || page < 1) {
    throw new RangeError('The item page must be a positive integer.')
  }

  const query = new URLSearchParams({ page: String(page) })
  const payload = await request(`/items?${query}`, signal)

  if (
    !Array.isArray(payload?.data) ||
    !payload?.links ||
    !payload?.meta ||
    !Number.isInteger(payload.meta.current_page) ||
    !Number.isInteger(payload.meta.last_page)
  ) {
    throw new Error('The server returned an unsupported item collection.')
  }

  return {
    items: payload.data,
    links: payload.links,
    meta: payload.meta,
  }
}

export async function fetchAllItems({ signal } = {}) {
  const items = []
  let page = 1

  while (true) {
    const result = await fetchItems({ page, signal })
    items.push(...result.items)

    if (!result.links.next || page >= result.meta.last_page) {
      break
    }
    page += 1
  }

  return items
}

export async function fetchCategories({ signal } = {}) {
  const payload = await request('/categories', signal)
  if (!Array.isArray(payload?.data)) {
    throw new Error('The server returned an unsupported category collection.')
  }

  return payload.data
}
