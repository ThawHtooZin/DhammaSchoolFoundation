import { publicContentRequest, validateCollection, validateDetail } from './publicContentApi.js'

function normalizeDetailOptions(options) {
  if (options && typeof options === 'object' && 'aborted' in options && 'addEventListener' in options) {
    return { collection: 'student', signal: options }
  }
  return options || {}
}

export async function fetchTotSections(signal) {
  return publicContentRequest('/tot/sections', signal)
}

export async function fetchTotGrades({ section = '', collection = 'student', page = 1, perPage = 15, search = '', signal } = {}) {
  if (!Number.isInteger(page) || page < 1) throw new RangeError('The grade page must be positive.')
  const query = new URLSearchParams({ page: String(page), per_page: String(perPage), collection })
  if (section) query.set('section', section)
  if (search.trim()) query.set('search', search.trim())
  const payload = validateCollection(await publicContentRequest(`/tot/grades?${query}`, signal))
  return { grades: payload.data, links: payload.links, meta: payload.meta }
}

export async function fetchTotGrade(id, options = {}) {
  const { collection = 'student', signal } = normalizeDetailOptions(options)
  const payload = await publicContentRequest(`/tot/grades/${encodeURIComponent(id)}?collection=${encodeURIComponent(collection)}`, signal)
  return validateDetail(payload)
}

export async function fetchTotGradeLessons(id, { collection = 'student', signal } = {}) {
  const payload = validateCollection(await publicContentRequest(`/tot/grades/${encodeURIComponent(id)}/lessons?collection=${encodeURIComponent(collection)}`, signal))
  return payload.data
}

export async function fetchTotLesson(id, options = {}) {
  const { collection = 'student', signal } = normalizeDetailOptions(options)
  const payload = await publicContentRequest(`/tot/lessons/${encodeURIComponent(id)}?collection=${encodeURIComponent(collection)}`, signal)
  return validateDetail(payload)
}
