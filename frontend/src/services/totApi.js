import { publicContentRequest, validateCollection, validateDetail } from './publicContentApi.js'

export async function fetchTotSections(signal) {
  return publicContentRequest('/tot/sections', signal)
}

export async function fetchTotGrades({ section = '', page = 1, search = '', signal } = {}) {
  if (!Number.isInteger(page) || page < 1) throw new RangeError('The grade page must be positive.')
  const query = new URLSearchParams({ page: String(page) })
  if (section) query.set('section', section)
  if (search.trim()) query.set('search', search.trim())
  const payload = validateCollection(await publicContentRequest(`/tot/grades?${query}`, signal))
  return { grades: payload.data, links: payload.links, meta: payload.meta }
}

export async function fetchTotGrade(id, signal) {
  const payload = await publicContentRequest(`/tot/grades/${encodeURIComponent(id)}`, signal)
  return validateDetail(payload)
}

export async function fetchTotLesson(id, signal) {
  const payload = await publicContentRequest(`/tot/lessons/${encodeURIComponent(id)}`, signal)
  return validateDetail(payload)
}
