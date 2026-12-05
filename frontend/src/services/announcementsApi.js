import { publicContentRequest, validateCollection, validateDetail } from './publicContentApi.js'

export async function fetchAnnouncements({ page = 1, search = '', signal } = {}) {
  if (!Number.isInteger(page) || page < 1) {
    throw new RangeError('The announcement page must be a positive integer.')
  }

  const query = new URLSearchParams({ page: String(page) })
  if (search.trim()) query.set('search', search.trim())

  const payload = validateCollection(await publicContentRequest(`/announcements?${query}`, signal))
  return { announcements: payload.data, links: payload.links, meta: payload.meta }
}

export async function fetchAnnouncement(id, signal) {
  const payload = await publicContentRequest(`/announcements/${encodeURIComponent(id)}`, signal)
  return validateDetail(payload)
}
