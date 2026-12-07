import assert from 'node:assert/strict'
import test from 'node:test'
import { getPublicContentThumbnail } from './publicContentCards.js'

test('prefers the selected thumbnail and retains the legacy image fallback', () => {
  assert.equal(
    getPublicContentThumbnail({
      thumbnail_url: '/selected.jpg',
      image_url: '/legacy.jpg',
    }),
    '/selected.jpg',
  )
  assert.equal(getPublicContentThumbnail({ image_url: '/legacy.jpg' }), '/legacy.jpg')
})

test('returns no card thumbnail when neither compatible field has a URL', () => {
  assert.equal(getPublicContentThumbnail({ thumbnail_url: null, image_url: null }), null)
  assert.equal(getPublicContentThumbnail(null), null)
})
