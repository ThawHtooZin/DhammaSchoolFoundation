import test from 'node:test'
import assert from 'node:assert/strict'
import { validateCollection, validateDetail } from '../src/services/publicContentApi.js'

test('validates public content collections and details', () => {
  const collection = validateCollection({
    data: [{ id: 1, title: 'News' }],
    links: {},
    meta: { current_page: 1, last_page: 1 },
  })
  assert.equal(collection.data.length, 1)
  assert.deepEqual(validateDetail({ data: { id: 1, title: 'News' } }), { id: 1, title: 'News' })
})

test('rejects malformed public content payloads', () => {
  assert.throws(() => validateCollection({ data: [] }), /unsupported content collection/)
  assert.throws(() => validateDetail({ data: null }), /unsupported content detail/)
})
