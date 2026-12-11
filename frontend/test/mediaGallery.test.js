import test from 'node:test'
import assert from 'node:assert/strict'
import { getGalleryAlbums, localized } from '../src/services/mediaApi.js'

test('gallery requests validate the public collection contract', async () => {
  const previousFetch = globalThis.fetch
  let requestedUrl = ''
  globalThis.fetch = async (url) => {
    requestedUrl = url
    return new Response(JSON.stringify({ data: [{ id: 1 }], links: {}, meta: {} }), { status: 200 })
  }
  try {
    const result = await getGalleryAlbums()
    assert.equal(result.data[0].id, 1)
    assert.match(requestedUrl, /\/api\/media\/albums$/)
  } finally {
    globalThis.fetch = previousFetch
  }
})

test('localized media metadata follows the selected language with an English fallback', () => {
  const value = { en: 'School day', my: 'ကျောင်းနေ့' }
  assert.equal(localized(value, 'my'), 'ကျောင်းနေ့')
  assert.equal(localized(value, 'en'), 'School day')
  assert.equal(localized({ en: 'Fallback' }, 'my'), 'Fallback')
})
