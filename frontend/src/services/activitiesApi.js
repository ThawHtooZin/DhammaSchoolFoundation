import { publicContentRequest, validateCollection, validateDetail } from './publicContentApi.js'

export async function fetchActivities({ page = 1, search = '', signal } = {}) {
  if (!Number.isInteger(page) || page < 1) {
    throw new RangeError('The activity page must be a positive integer.')
  }

  const query = new URLSearchParams({ page: String(page) })
  if (search.trim()) query.set('search', search.trim())

  const payload = validateCollection(await publicContentRequest(`/activities?${query}`, signal))
  return { activities: payload.data, links: payload.links, meta: payload.meta }
}

export async function fetchLatestActivities({ signal } = {}) {
  const query = new URLSearchParams({ page: '1', per_page: '3' })
  const payload = validateCollection(await publicContentRequest(`/activities?${query}`, signal))
  return payload.data
}

export async function fetchActivity(id, signal) {
  const payload = await publicContentRequest(`/activities/${encodeURIComponent(id)}`, signal)
  return validateDetail(payload)
}
