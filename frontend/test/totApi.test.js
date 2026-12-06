import test from 'node:test'
import assert from 'node:assert/strict'
import { normalizeYouTubeEmbedUrl } from '../src/utils/publicContentMedia.js'

test('normalizes only supported ToT YouTube media URLs', () => {
  assert.equal(normalizeYouTubeEmbedUrl('https://youtu.be/abcd1234'), 'https://www.youtube.com/embed/abcd1234')
  assert.equal(normalizeYouTubeEmbedUrl('https://www.youtube.com/watch?v=abcd1234'), 'https://www.youtube.com/embed/abcd1234')
  assert.equal(normalizeYouTubeEmbedUrl('https://www.youtube.com/embed/abcd1234'), 'https://www.youtube.com/embed/abcd1234')
  assert.equal(normalizeYouTubeEmbedUrl('https://evil.example/watch?v=abcd1234'), null)
  assert.equal(normalizeYouTubeEmbedUrl('javascript:alert(1)'), null)
})
