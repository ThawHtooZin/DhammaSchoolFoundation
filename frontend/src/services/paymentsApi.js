import { commerceRequest, unwrapResource } from './commerceApi.js'

export async function fetchPaymentMethods({ signal } = {}) {
  const payload = await commerceRequest('/payment-methods', { signal })
  if (!Array.isArray(payload?.data)) {
    throw new Error('The server returned unsupported payment methods.')
  }

  return payload.data
}

export async function submitPayment(orderId, { paymentMethodId, amount, slip }, { signal } = {}) {
  const formData = new FormData()
  formData.append('payment_method_id', String(paymentMethodId))
  formData.append('amount', String(amount))
  formData.append('slip', slip)

  return unwrapResource(
    await commerceRequest(`/orders/${orderId}/payment`, {
      method: 'POST',
      body: formData,
      signal,
    }),
    'payment',
  )
}
