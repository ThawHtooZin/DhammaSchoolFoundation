import { commerceRequest } from './commerceApi.js'

export async function fetchNotifications({ signal } = {}) {
  const payload = await commerceRequest('/notifications', { signal })
  return payload.data || []
}

export async function markNotificationRead(id) {
  return commerceRequest(`/notifications/${encodeURIComponent(id)}`, { method: 'PATCH' })
}
