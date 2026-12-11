import test from 'node:test'
import assert from 'node:assert/strict'
import { getDhammaSongs } from '../src/services/mediaApi.js'
import { translations } from '../src/i18n/translations.js'

test('Dhamma song request is separate from class-based songs', async () => {
  const previousFetch = globalThis.fetch
  let requestedUrl = ''
  globalThis.fetch = async (url) => {
    requestedUrl = url
    return new Response(JSON.stringify({ data: [{ id: 4 }], links: {}, meta: {} }), { status: 200 })
  }
  try {
    const result = await getDhammaSongs()
    assert.equal(result.data[0].id, 4)
    assert.match(requestedUrl, /\/api\/media\/dhamma-songs$/)
    assert.doesNotMatch(requestedUrl, /\/media\/grades/)
  } finally {
    globalThis.fetch = previousFetch
  }
})

test('Dhamma School song introduction and library states are bilingual', () => {
  for (const language of ['en', 'my']) {
    for (const key of ['Dhamma School Songs introduction', 'Songs for learning and reflection', 'A quiet place for songs shared by our Dhamma School community.', 'All songs', 'No Dhamma School songs yet']) {
      assert.ok(translations[language][key]?.trim(), `${language}.${key} must be translated`)
    }
  }
})
