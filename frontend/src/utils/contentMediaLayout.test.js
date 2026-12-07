import assert from 'node:assert/strict'
import test from 'node:test'
import { getContentMediaLayout } from './contentMediaLayout.js'

function images(count) {
  return Array.from({ length: count }, (_, index) => ({
    id: index + 1,
    kind: 'image',
    url: `/image-${index + 1}.jpg`,
  }))
}

test('selects the reference layouts for image galleries with one through six images', () => {
  assert.equal(getContentMediaLayout(images(1)).layout, 'single')
  assert.equal(getContentMediaLayout(images(2)).layout, 'split')
  assert.equal(getContentMediaLayout(images(3)).layout, 'featured')
  assert.equal(getContentMediaLayout(images(4)).layout, 'grid-four')
  assert.equal(getContentMediaLayout(images(5)).layout, 'grid-five')
  assert.equal(getContentMediaLayout(images(6)).layout, 'grid-six')
})

test('shows at most four tiles and reports the exact hidden image count', () => {
  for (const [count, expectedHidden] of [[7, 3], [8, 4], [10, 6]]) {
    const result = getContentMediaLayout(images(count))
    assert.equal(result.layout, 'overflow')
    assert.equal(result.visibleItems.length, 4)
    assert.equal(result.hiddenCount, expectedHidden)
    assert.equal(result.visibleItems[3].showHiddenCount, true)
  }
})

test('uses the same count-based layouts for image and video galleries', () => {
  const media = [{ id: 'video', kind: 'video', url: '/clip.mp4' }, ...images(6)]
  const result = getContentMediaLayout(media)

  assert.equal(getContentMediaLayout([media[0]]).layout, 'single')
  assert.equal(getContentMediaLayout(media.slice(0, 2)).layout, 'split')
  assert.equal(getContentMediaLayout(media.slice(0, 3)).layout, 'featured')
  assert.equal(getContentMediaLayout(media.slice(0, 4)).layout, 'grid-four')
  assert.equal(getContentMediaLayout(media.slice(0, 6)).layout, 'grid-six')
  assert.equal(result.layout, 'overflow')
  assert.equal(result.visibleItems.length, 4)
  assert.equal(result.hiddenCount, 3)
})

test('handles empty and invalid media input without a preview', () => {
  assert.deepEqual(getContentMediaLayout([]), {
    layout: 'empty',
    visibleItems: [],
    hiddenCount: 0,
  })
  assert.equal(getContentMediaLayout(null).layout, 'empty')
})
