import { commerceRequest, unwrapResource } from './commerceApi.js'

function unwrapCart(payload) {
  const cart = unwrapResource(payload, 'cart')
  if (!Array.isArray(cart.items) || !Number.isInteger(cart.subtotal)) {
    throw new Error('The server returned an unsupported cart response.')
  }

  return cart
}

export async function fetchCart({ signal } = {}) {
  return unwrapCart(await commerceRequest('/cart', { signal }))
}

export async function addCartItem(itemId, quantity, variantId, { signal } = {}) {
  return unwrapCart(
    await commerceRequest('/cart/items', {
      method: 'POST',
      body: { item_id: itemId, variant_id: variantId, quantity },
      signal,
    }),
  )
}

export async function updateCartItem(itemId, quantity, variantId, { signal } = {}) {
  const query = variantId ? `?variant_id=${encodeURIComponent(variantId)}` : ''
  return unwrapCart(
    await commerceRequest(`/cart/items/${itemId}${query}`, {
      method: 'PATCH',
      body: { quantity },
      signal,
    }),
  )
}

export async function removeCartItem(itemId, variantId, { signal } = {}) {
  const query = variantId ? `?variant_id=${encodeURIComponent(variantId)}` : ''
  return unwrapCart(
    await commerceRequest(`/cart/items/${itemId}${query}`, {
      method: 'DELETE',
      signal,
    }),
  )
}

export async function clearCart({ signal } = {}) {
  return unwrapCart(
    await commerceRequest('/cart', {
      method: 'DELETE',
      signal,
    }),
  )
}

export async function checkoutCart(delivery, { signal } = {}) {
  return unwrapResource(
    await commerceRequest('/checkout', {
      method: 'POST',
      body: delivery,
      signal,
    }),
    'order',
  )
}
