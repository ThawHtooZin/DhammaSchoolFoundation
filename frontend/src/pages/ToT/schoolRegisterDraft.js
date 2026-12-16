const MAX_SIGNATURE_BYTES = 5 * 1024 * 1024
const ACCEPTED_SIGNATURE_TYPES = new Set(['image/jpeg', 'image/png', 'image/webp'])
export const MAX_REGISTER_ROWS = 100
export const MIN_REGISTER_ROWS = 1

function createIdentifier() {
  if (typeof globalThis.crypto?.randomUUID === 'function') return globalThis.crypto.randomUUID()
  return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (character) => {
    const random = Math.floor(Math.random() * 16)
    const value = character === 'x' ? random : (random & 0x3) | 0x8
    return value.toString(16)
  })
}

export function createIdempotencyKey() {
  return createIdentifier()
}

export function createInitialSchoolRegisterDraft(now = new Date()) {
  const applicationDate = [
    now.getFullYear(),
    String(now.getMonth() + 1).padStart(2, '0'),
    String(now.getDate()).padStart(2, '0'),
  ].join('-')

  return {
    academicYear: '2026-2027',
    applicationDate,
    schoolName: '',
    village: '',
    township: '',
    stateRegion: '',
    establishedYear: '',
    classCount: '',
    studentCount: '',
    schoolAddress: '',
    phone: '',
    signatoryName: '',
    signatoryRole: '',
    signatureFile: null,
    idempotencyKey: createIdempotencyKey(),
  }
}

export function createInitialRegisterRows() {
  return Array.from({ length: 3 }, () => ({
    id: createIdentifier(),
    className: '',
    maleStudentCount: '',
    femaleStudentCount: '',
    totalStudentCount: '',
    teacherName: '',
    teacherTrainingStatus: '',
    remarks: '',
  }))
}

export function addRegisterRow(rows) {
  if (rows.length >= MAX_REGISTER_ROWS) return rows
  return [...rows, {
    id: createIdentifier(),
    className: '',
    maleStudentCount: '',
    femaleStudentCount: '',
    totalStudentCount: '',
    teacherName: '',
    teacherTrainingStatus: '',
    remarks: '',
  }]
}

export function removeRegisterRow(rows, rowId) {
  if (rows.length <= MIN_REGISTER_ROWS) return rows
  return rows.filter((row) => row.id !== rowId)
}

export function validateSchoolRegisterDraft(draft) {
  const errors = {}
  const requiredFields = ['schoolName', 'township', 'stateRegion', 'establishedYear', 'classCount', 'studentCount', 'schoolAddress', 'phone', 'signatoryName']
  for (const field of requiredFields) {
    if (!String(draft[field] || '').trim()) errors[field] = 'မဖြစ်မနေ ဖြည့်သွင်းပါ။'
  }

  if (!draft.applicationDate) errors.applicationDate = 'နေ့စွဲကို ဖြည့်သွင်းပါ။'
  if (!draft.signatureFile) errors.signatureFile = 'လက်မှတ်ပုံကို ရွေးချယ်ပါ။'
  else if (!ACCEPTED_SIGNATURE_TYPES.has(draft.signatureFile.type)) errors.signatureFile = 'JPG၊ PNG သို့မဟုတ် WebP ပုံကို ရွေးချယ်ပါ။'
  else if (draft.signatureFile.size > MAX_SIGNATURE_BYTES) errors.signatureFile = 'ပုံအရွယ်အစားသည် ၅ MB ထက် မကျော်ရပါ။'

  return errors
}
