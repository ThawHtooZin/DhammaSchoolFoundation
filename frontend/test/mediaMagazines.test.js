import test from 'node:test'
import assert from 'node:assert/strict'
import { getMagazineIssues } from '../src/services/mediaApi.js'
import { translations } from '../src/i18n/translations.js'

test('magazine API uses the published media collection contract', async () => {
  const previousFetch = globalThis.fetch
  let requestedUrl = ''
  globalThis.fetch = async (url) => {
    requestedUrl = url
    return new Response(JSON.stringify({ data: [], links: {}, meta: {} }), { status: 200 })
  }
  try {
    const result = await getMagazineIssues()
    assert.deepEqual(result.data, [])
    assert.match(requestedUrl, /\/api\/media\/magazines$/)
  } finally {
    globalThis.fetch = previousFetch
  }
})

test('magazine bookshelf and reader copy is available in both supported languages', () => {
  for (const language of ['en', 'my']) {
    for (const key of ['Magazine page introduction', 'Published magazines', 'Magazine', 'Magazine cover', 'Read', 'Download', 'Loading PDF', 'PDF preview fallback']) {
      assert.ok(translations[language][key]?.trim(), `${language}.${key} must be translated`)
    }
  }
})
