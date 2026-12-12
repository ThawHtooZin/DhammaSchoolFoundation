import { commerceRequest } from './commerceApi.js'

export async function submitDonation(values, paymentSlip, idempotencyKey, { signal } = {}) {
  const body = new FormData()
  Object.entries(values).forEach(([key, value]) => {
    if (value !== undefined && value !== null && value !== '') body.append(key, String(value))
  })
  body.append('payment_slip', paymentSlip)
  const payload = await commerceRequest('/donations', {
    method: 'POST',
    body,
    signal,
    headers: { 'Idempotency-Key': idempotencyKey },
  })
  return payload.data
}
