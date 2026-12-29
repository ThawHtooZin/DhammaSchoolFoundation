import assert from 'node:assert/strict'
import test from 'node:test'
import { registerUser, requestRegistrationCode } from '../src/services/authApi.js'

test('registration requests a localized code and completes with that code', async (context) => {
  globalThis.window = { location: { origin: 'https://dsf.test' } }
  globalThis.document = { cookie: 'XSRF-TOKEN=csrf%3D' }
  context.after(() => {
    delete globalThis.window
    delete globalThis.document
  })
  const user = { id: 12, name: 'Test Member', email: 'member@example.test' }
  const requests = context.mock.method(globalThis, 'fetch', async (url) => {
    if (url.endsWith('/sanctum/csrf-cookie')) return new Response(null, { status: 204 })
    return Response.json(url.endsWith('/code') ? { message: 'Accepted' } : { user }, {
      status: url.endsWith('/code') ? 202 : 201,
    })
  })

  await requestRegistrationCode(user.email, 'my')
  const credentials = {
    name: user.name,
    email: user.email,
    password: 'test-password',
    password_confirmation: 'test-password',
    code: '012345',
  }
  assert.deepEqual(await registerUser(credentials), { user })
  assert.deepEqual(requests.mock.calls.map(({ arguments: [url] }) => url), [
    'https://dsf.test/sanctum/csrf-cookie',
    '/api/register/code',
    'https://dsf.test/sanctum/csrf-cookie',
    '/api/register',
  ])
  for (const [index, body] of [[1, { email: user.email, locale: 'my' }], [3, credentials]]) {
    const options = requests.mock.calls[index].arguments[1]
    assert.equal(options.method, 'POST')
    assert.equal(options.credentials, 'include')
    assert.equal(options.headers['X-XSRF-TOKEN'], 'csrf=')
    assert.deepEqual(JSON.parse(options.body), body)
  }
})
