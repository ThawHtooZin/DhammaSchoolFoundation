import test from 'node:test'
import assert from 'node:assert/strict'
import { validateCollection, validateDetail } from '../src/services/publicContentApi.js'
import { normalizeYouTubeEmbedUrl } from '../src/utils/publicContentMedia.js'

test('public contracts do not expose private paths or unsafe iframe sources', () => {
  const announcement = validateDetail({
    data: {
      id: 1,
      title: 'Public news',
      image_url: 'https://example.test/storage/announcements/news.jpg',
    },
  })
  assert.equal(Object.hasOwn(announcement, 'created_by'), false)
  assert.equal(announcement.image_url.includes('/storage/'), true)
  assert.equal(normalizeYouTubeEmbedUrl('https://evil.example/embed/video'), null)
})

test('public collection contract requires resource collection envelope', () => {
  const payload = validateCollection({
    data: [],
    links: { next: null },
    meta: { current_page: 1, last_page: 1 },
  })
  assert.deepEqual(payload.data, [])
})
