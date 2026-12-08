import test from 'node:test'
import assert from 'node:assert/strict'
import { fetchTotGrade, fetchTotGrades } from '../src/services/totApi.js'
import { getTrainingCategory, TRAINING_CATEGORIES } from '../src/data/trainingCategories.js'
import { translations } from '../src/i18n/translations.js'

function response(payload, status = 200) {
  return { ok: status >= 200 && status < 300, status, json: async () => payload }
}

test('course listing requests the selected collection and fixed school category', async () => {
  const originalFetch = globalThis.fetch
  let requestedUrl
  globalThis.fetch = async (url) => {
    requestedUrl = url
    return response({ data: [], links: {}, meta: {} })
  }
  try {
    await fetchTotGrades({ collection: 'teacher', section: 'middle', perPage: 50 })
    const url = new URL(requestedUrl, 'https://dsf.example')
    assert.equal(url.pathname, '/api/tot/grades')
    assert.equal(url.searchParams.get('collection'), 'teacher')
    assert.equal(url.searchParams.get('section'), 'middle')
    assert.equal(url.searchParams.get('per_page'), '50')
  } finally {
    globalThis.fetch = originalFetch
  }
})

test('course detail request preserves student default and scopes teacher details', async () => {
  const originalFetch = globalThis.fetch
  const requestedUrls = []
  globalThis.fetch = async (url) => {
    requestedUrls.push(url)
    return response({ data: { id: 8 } })
  }
  try {
    await fetchTotGrade(8)
    await fetchTotGrade(9, { collection: 'teacher' })
    assert.match(requestedUrls[0], /\/tot\/grades\/8\?collection=student$/)
    assert.match(requestedUrls[1], /\/tot\/grades\/9\?collection=teacher$/)
  } finally {
    globalThis.fetch = originalFetch
  }
})

test('Training keeps exactly the three fixed school categories and bilingual destinations', () => {
  assert.deepEqual(TRAINING_CATEGORIES.map(({ id }) => id), ['primary', 'middle', 'high'])
  assert.equal(getTrainingCategory(new URLSearchParams('category=unknown')), 'primary')
  for (const label of ['Training', 'ToT', 'Student Teaching Videos', 'Teacher Training Videos']) {
    assert.ok(translations.en[label])
    assert.ok(translations.my[label])
  }
})
