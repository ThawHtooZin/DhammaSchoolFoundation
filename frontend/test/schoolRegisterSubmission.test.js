import test from 'node:test'
import assert from 'node:assert/strict'
import {
  mapSchoolRegisterErrors,
  submitSchoolRegister,
} from '../src/services/schoolRegisterApi.js'

function response(payload, status = 201) {
  return { ok: status >= 200 && status < 300, status, json: async () => payload }
}

test.beforeEach(() => {
  globalThis.window = { location: { origin: 'https://dsf.test' } }
  globalThis.document = { cookie: 'XSRF-TOKEN=csrf%3D' }
})

test.afterEach(() => {
  delete globalThis.window
  delete globalThis.document
})

const draft = {
  academicYear: '2026-2027',
  applicationDate: '2026-12-12',
  schoolName: 'မေတ္တာကျောင်း',
  village: 'အောင်ရွာ',
  township: 'မင်္ဂလာဒုံ',
  stateRegion: 'ရန်ကုန်တိုင်းဒေသကြီး',
  establishedYear: '1998',
  classCount: '8',
  studentCount: '125',
  schoolAddress: 'ရန်ကုန်မြို့',
  phone: '09 123456789',
  signatoryName: 'ဒေါ်ခင်',
  signatoryRole: 'ကျောင်းတာဝန်ခံ',
  signatureFile: new Blob(['signature'], { type: 'image/png' }),
  idempotencyKey: 'a58ac8e0-00a6-4de3-9fc0-0fb810328caa',
}

const rows = [{
  id: 'local-row-1',
  className: 'အတန်း ၁',
  maleStudentCount: '4',
  femaleStudentCount: '5',
  totalStudentCount: '9',
  teacherName: 'ဆရာမ ခင်',
  teacherTrainingStatus: 'သင်တန်းဆင်း',
  remarks: '',
}]

test('register submission initializes CSRF and sends authenticated multipart data', async (context) => {
  const requests = context.mock.method(globalThis, 'fetch', async (url) => {
    if (url.endsWith('/sanctum/csrf-cookie')) return new Response(null, { status: 204 })
    return response({ data: { id: 4, submitted_at: '2026-12-12T00:00:00Z' }, message: 'သိမ်းဆည်းပြီးပါပြီ။' })
  })

  const result = await submitSchoolRegister(draft, rows)
  const [[csrfUrl, csrfOptions], [requestUrl, requestOptions]] = requests.mock.calls.map((call) => call.arguments)
  assert.equal(csrfUrl, 'https://dsf.test/sanctum/csrf-cookie')
  assert.equal(csrfOptions.credentials, 'include')
  assert.equal(requestUrl, '/api/school-registers')
  assert.equal(requestOptions.method, 'POST')
  assert.equal(requestOptions.credentials, 'include')
  assert.equal(requestOptions.headers['X-XSRF-TOKEN'], 'csrf=')
  assert.equal(requestOptions.headers['Idempotency-Key'], draft.idempotencyKey)
  assert.equal(requestOptions.body.get('school_name'), draft.schoolName)
  assert.equal(requestOptions.body.get('township'), draft.township)
  assert.equal(requestOptions.body.get('student_name'), null)
  assert.equal(requestOptions.body.get('rows[0][teacher_name]'), rows[0].teacherName)
  assert.equal(requestOptions.body.get('rows[0][position]'), null)
  assert.equal(result.data.id, 4)
})

test('register API maps field validation errors to Burmese form keys without changing the draft', async () => {
  const originalFetch = globalThis.fetch
  globalThis.fetch = async (url) => url.endsWith('/sanctum/csrf-cookie') ? new Response(null, { status: 204 }) : response({
    message: 'The given data was invalid.',
    errors: {
      school_name: ['Required.'],
      signature_image: ['An image is required.'],
      'rows.1.teacher_name': ['Invalid.'],
    },
  }, 422)
  const originalName = draft.schoolName

  try {
    await assert.rejects(
      submitSchoolRegister(draft, rows),
      (error) => {
        assert.equal(error.status, 422)
        assert.deepEqual(mapSchoolRegisterErrors(error.errors), {
          schoolName: 'ကျောင်းအမည်ကို စစ်ဆေးပါ။',
          signatureFile: 'လက်မှတ်ပုံကို စစ်ဆေးပါ။',
          'rows.1.teacherName': 'ဆရာအမည်ကို စစ်ဆေးပါ။',
        })
        return true
      },
    )
    assert.equal(draft.schoolName, originalName)
    assert.ok(draft.signatureFile)
  } finally {
    globalThis.fetch = originalFetch
  }
})

test('register API reports network errors in Burmese and preserves retryable form values', async () => {
  const originalFetch = globalThis.fetch
  globalThis.fetch = async () => { throw new Error('offline') }

  try {
    await assert.rejects(
      submitSchoolRegister(draft, rows),
      (error) => error.message === 'အင်တာနက်ချိတ်ဆက်မှု မရရှိပါ။ ထပ်မံကြိုးစားပါ။',
    )
    assert.equal(draft.schoolName, 'မေတ္တာကျောင်း')
    assert.equal(rows.length, 1)
  } finally {
    globalThis.fetch = originalFetch
  }
})
