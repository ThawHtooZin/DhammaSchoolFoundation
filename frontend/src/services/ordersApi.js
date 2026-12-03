import { commerceRequest, unwrapResource } from './commerceApi.js'

function validateOrderCollection(payload) {
  if (
    !Array.isArray(payload?.data) ||
    !payload?.links ||
    !payload?.meta ||
    !Number.isInteger(payload.meta.current_page) ||
    !Number.isInteger(payload.meta.last_page)
  ) {
    throw new Error('The server returned an unsupported order collection.')
  }

  return payload
}

export async function fetchAllOrders({ signal } = {}) {
  const orders = []
  const visited = new Set()
  let next = '/orders'

  while (next) {
    if (visited.has(next)) {
      throw new Error('The server returned invalid order pagination.')
    }
    visited.add(next)

    const page = validateOrderCollection(
      await commerceRequest(next, { signal }),
    )
    orders.push(...page.data)

    if (page.meta.current_page >= page.meta.last_page) break
    if (!page.links.next) {
      throw new Error('The server returned incomplete order pagination.')
    }
    next = page.links.next
  }

  return orders
}

export async function fetchOrder(orderId, { signal } = {}) {
  return unwrapResource(
    await commerceRequest(`/orders/${orderId}`, { signal }),
    'order',
  )
}

export async function cancelOrder(orderId, { signal } = {}) {
  return commerceRequest(`/orders/${orderId}/cancel`, {
    method: 'POST',
    body: {},
    signal,
  })
}
