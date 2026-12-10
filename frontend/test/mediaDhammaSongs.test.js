import test from 'node:test'
import assert from 'node:assert/strict'
import { getDhammaSongs } from '../src/services/mediaApi.js'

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
    assert.doesNotMatch(requestedUrl, /song-grades/)
  } finally {
    globalThis.fetch = previousFetch
  }
})
