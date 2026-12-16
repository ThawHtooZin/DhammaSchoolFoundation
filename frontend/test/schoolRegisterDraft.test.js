import test from 'node:test'
import assert from 'node:assert/strict'
import {
  addRegisterRow,
  createInitialRegisterRows,
  createInitialSchoolRegisterDraft,
  createIdempotencyKey,
  removeRegisterRow,
  validateSchoolRegisterDraft,
} from '../src/pages/ToT/schoolRegisterDraft.js'

const sampleDraft = {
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
  signatureFile: { type: 'image/png', size: 1024 },
}

test('school register draft defaults its date using local calendar fields', () => {
  const draft = createInitialSchoolRegisterDraft(new Date(2026, 11, 12, 23, 59))
  assert.equal(draft.applicationDate, '2026-12-12')
  assert.equal(draft.academicYear, '2026-2027')
})

test('school register draft initializes three empty table rows', () => {
  const rows = createInitialRegisterRows()
  assert.equal(rows.length, 3)
  assert.deepEqual(
    Object.keys(rows[0]).filter((key) => key !== 'id'),
    ['className', 'maleStudentCount', 'femaleStudentCount', 'totalStudentCount', 'teacherName', 'teacherTrainingStatus', 'remarks'],
  )
  assert.ok(rows.every((row) => Object.values(row).slice(1).every((value) => value === '')))
})

test('register rows can be added without mutating existing values and stop at 100', () => {
  const rows = createInitialRegisterRows()
  rows[0].className = 'အတန်း ၁'
  const nextRows = addRegisterRow(rows)
  assert.equal(nextRows.length, 4)
  assert.equal(nextRows[0].className, 'အတန်း ၁')
  const fullRows = Array.from({ length: 100 }, (_, index) => ({ id: String(index) }))
  assert.equal(addRegisterRow(fullRows), fullRows)
})

test('required application fields and signature file are validated', () => {
  assert.deepEqual(validateSchoolRegisterDraft(sampleDraft), {})
  assert.deepEqual(validateSchoolRegisterDraft({ ...sampleDraft, village: '' }), {})
  const errors = validateSchoolRegisterDraft({ ...sampleDraft, schoolName: '', township: '', signatureFile: null })
  assert.deepEqual(Object.keys(errors), ['schoolName', 'township', 'signatureFile'])
})

test('register rows can be removed by ID down to one remaining row', () => {
  const rows = createInitialRegisterRows()
  const twoRows = removeRegisterRow(rows, rows[0].id)
  const lastRow = removeRegisterRow(twoRows, rows[2].id)

  assert.deepEqual(lastRow, [rows[1]])
  assert.equal(rows.length, 3)
  assert.equal(removeRegisterRow(lastRow, rows[1].id), lastRow)
})

test('submission idempotency key is a UUID', () => {
  assert.match(createIdempotencyKey(), /^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i)
})
