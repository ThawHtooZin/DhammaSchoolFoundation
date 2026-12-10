import test from 'node:test'
import assert from 'node:assert/strict'
import { getMagazineIssues } from '../src/services/mediaApi.js'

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
