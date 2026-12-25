import test from 'node:test'
import assert from 'node:assert/strict'
import { recordTrafficView, resetTrafficTracking } from '../src/services/trafficAnalytics.js'

test('records each navigation once without sending paths or IPs', () => {
  const originalFetch = globalThis.fetch
  const calls = []
  globalThis.fetch = (...args) => {
    calls.push(args)
    return Promise.resolve({ ok: true })
  }

  try {
    resetTrafficTracking()
    recordTrafficView('/')
    recordTrafficView('/')
    recordTrafficView('/shop')
    recordTrafficView('/')
    assert.equal(calls.length, 3)
    for (const [url, options] of calls) {
      assert.equal(url, '/api/site-analytics/views')
      assert.equal(options.method, 'POST')
      assert.equal(options.credentials, 'omit')
      assert.equal(options.body, undefined)
    }
    resetTrafficTracking()
    recordTrafficView('/')
    assert.equal(calls.length, 4)
  } finally {
    resetTrafficTracking()
    globalThis.fetch = originalFetch
  }
})

test('network failures do not interrupt navigation', async () => {
  const originalFetch = globalThis.fetch
  globalThis.fetch = () => Promise.reject(new Error('offline'))
  try {
    resetTrafficTracking()
    assert.doesNotThrow(() => recordTrafficView('/'))
    await new Promise((resolve) => setTimeout(resolve, 0))
  } finally {
    resetTrafficTracking()
    globalThis.fetch = originalFetch
  }
})
