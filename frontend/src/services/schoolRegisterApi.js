const FIELD_NAMES = {
  academic_year: 'academicYear',
  application_date: 'applicationDate',
  school_name: 'schoolName',
  village: 'village',
  township: 'township',
  state_region: 'stateRegion',
  established_year: 'establishedYear',
  class_count: 'classCount',
  student_count: 'studentCount',
  school_address: 'schoolAddress',
  phone: 'phone',
  signatory_name: 'signatoryName',
  signatory_role: 'signatoryRole',
  signature_image: 'signatureFile',
  class_name: 'className',
  male_student_count: 'maleStudentCount',
  female_student_count: 'femaleStudentCount',
  total_student_count: 'totalStudentCount',
  teacher_name: 'teacherName',
  teacher_training_status: 'teacherTrainingStatus',
  remarks: 'remarks',
}

const BURMESE_LABELS = {
  academicYear: 'ပညာသင်နှစ်',
  applicationDate: 'နေ့စွဲ',
  schoolName: 'ကျောင်းအမည်',
  village: 'ကျေးရွာ',
  township: 'မြို့နယ်',
  stateRegion: 'တိုင်း၊ ပြည်နယ်',
  establishedYear: 'တည်ထောင်သည့်နှစ်',
  classCount: 'အတန်းအရေအတွက်',
  studentCount: 'ကျောင်းသား၊ ကျောင်းသူဦးရေ',
  schoolAddress: 'လိပ်စာ',
  phone: 'ဖုန်းနံပါတ်',
  signatoryName: 'အမည်',
  signatoryRole: 'ရာထူး',
  signatureFile: 'လက်မှတ်ပုံ',
  className: 'အတန်း',
  maleStudentCount: 'ကျားဦးရေ',
  femaleStudentCount: 'မဦးရေ',
  totalStudentCount: 'စုစုပေါင်းဦးရေ',
  teacherName: 'ဆရာအမည်',
  teacherTrainingStatus: 'သင်တန်းဆင်း ဆရာဖြစ်/မဖြစ်',
  remarks: 'မှတ်ချက်',
}

export function mapSchoolRegisterErrors(errors = {}) {
  const mapped = {}
  for (const [field] of Object.entries(errors)) {
    const rowMatch = field.match(/^rows\.(\d+)\.(.+)$/)
    const key = rowMatch
      ? `rows.${rowMatch[1]}.${FIELD_NAMES[rowMatch[2]] || rowMatch[2]}`
      : FIELD_NAMES[field]
    if (key) mapped[key] = `${BURMESE_LABELS[key.split('.').at(-1)] || ''}ကို စစ်ဆေးပါ။`.replace('ကိုကို', 'ကို')
  }
  return mapped
}

export async function submitSchoolRegister(draft, rows) {
  const body = new FormData()
  const fields = {
    academic_year: draft.academicYear,
    application_date: draft.applicationDate,
    school_name: draft.schoolName,
    village: draft.village,
    township: draft.township,
    state_region: draft.stateRegion,
    established_year: draft.establishedYear,
    class_count: draft.classCount,
    student_count: draft.studentCount,
    school_address: draft.schoolAddress,
    phone: draft.phone,
    signatory_name: draft.signatoryName,
    signatory_role: draft.signatoryRole,
  }
  for (const [name, value] of Object.entries(fields)) body.append(name, value ?? '')
  if (draft.signatureFile) body.append('signature_image', draft.signatureFile)
  rows.forEach((row, index) => {
    for (const [field, value] of Object.entries({
      class_name: row.className,
      male_student_count: row.maleStudentCount,
      female_student_count: row.femaleStudentCount,
      total_student_count: row.totalStudentCount,
      teacher_name: row.teacherName,
      teacher_training_status: row.teacherTrainingStatus,
      remarks: row.remarks,
    })) body.append(`rows[${index}][${field}]`, value ?? '')
  })

  let response
  try {
    response = await fetch('/api/school-registers', {
      method: 'POST',
      headers: { Accept: 'application/json', 'Idempotency-Key': draft.idempotencyKey },
      body,
    })
  } catch {
    const error = new Error('အင်တာနက်ချိတ်ဆက်မှု မရရှိပါ။ ထပ်မံကြိုးစားပါ။')
    error.status = 0
    throw error
  }

  const payload = await response.json().catch(() => ({}))
  if (!response.ok) {
    const message = response.status === 422
      ? 'ဖြည့်သွင်းထားသော အချက်အလက်များကို စစ်ဆေးပါ။'
      : response.status === 409
        ? 'ဤစာရင်းကို ပြင်ဆင်ထားပါသည်။ ပြန်လည်သိမ်းဆည်းပါ။'
        : response.status === 429
          ? 'တောင်းဆိုမှုများ များနေပါသည်။ ခဏစောင့်ပြီး ထပ်မံကြိုးစားပါ။'
          : 'သိမ်းဆည်း၍ မရပါ။ ထပ်မံကြိုးစားပါ။'
    const error = new Error(message)
    error.status = response.status
    error.errors = payload.errors || {}
    throw error
  }
  return payload
}
