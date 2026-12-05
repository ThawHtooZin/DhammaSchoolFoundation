import test from 'node:test'
import assert from 'node:assert/strict'
import { normalizeYouTubeEmbedUrl } from '../src/utils/publicContentMedia.js'

test('normalizes supported YouTube URL formats', () => {
  assert.equal(
    normalizeYouTubeEmbedUrl('https://www.youtube.com/watch?v=abcd1234'),
    'https://www.youtube.com/embed/abcd1234',
  )
  assert.equal(
    normalizeYouTubeEmbedUrl('https://youtu.be/efgh5678'),
    'https://www.youtube.com/embed/efgh5678',
  )
  assert.equal(
    normalizeYouTubeEmbedUrl('https://www.youtube.com/embed/ijkl9012'),
    'https://www.youtube.com/embed/ijkl9012',
  )
})

test('rejects unsupported hosts and malformed video IDs', () => {
  assert.equal(normalizeYouTubeEmbedUrl('https://evil.example/watch?v=abcd1234'), null)
  assert.equal(normalizeYouTubeEmbedUrl('javascript:alert(1)'), null)
  assert.equal(normalizeYouTubeEmbedUrl('https://youtu.be/%%%'), null)
})

