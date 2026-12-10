import test from 'node:test'
import assert from 'node:assert/strict'
import { getDhammaSongs, getGradeSongs, getSongClasses } from '../src/services/mediaApi.js'

test('songs by class and Dhamma School Songs use isolated API collections', async () => {
  const previousFetch = globalThis.fetch
  const paths = []
  globalThis.fetch = async (url) => {
    paths.push(url)
    return new Response(JSON.stringify({ data: [], links: {}, meta: {} }), { status: 200 })
  }
  try {
    await getSongClasses()
    await getGradeSongs(12)
    await getDhammaSongs()
    assert.match(paths[0], /\/api\/media\/song-grades$/)
    assert.match(paths[1], /\/api\/media\/song-grades\/12\/songs$/)
    assert.match(paths[2], /\/api\/media\/dhamma-songs$/)
  } finally {
    globalThis.fetch = previousFetch
  }
})
