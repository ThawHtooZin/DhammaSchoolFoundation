import { addRegisterRow, MAX_REGISTER_ROWS, MIN_REGISTER_ROWS } from './schoolRegisterDraft.js'

const ROW_FIELDS = [
  ['className', 'အတန်း', 'text'],
  ['maleStudentCount', 'ကျား', 'number'],
  ['femaleStudentCount', 'မ', 'number'],
  ['totalStudentCount', 'ပေါင်း', 'number'],
  ['teacherName', 'ဆရာအမည်', 'text'],
  ['teacherTrainingStatus', 'သင်တန်းဆင်း ဆရာဖြစ်/မဖြစ်', 'text'],
  ['remarks', 'မှတ်ချက်', 'text'],
]

export default function SchoolRegisterTable({
  draft,
  rows,
  errors = {},
  isSubmitting = false,
  submitError = '',
  onRowsChange,
  onRemoveRow,
  onBack,
  onSubmit,
}) {
  function updateRow(rowId, field, value) {
    onRowsChange((current) => current.map((row) => (
      row.id === rowId ? { ...row, [field]: value } : row
    )))
  }

  return (
    <section className="mx-auto w-full max-w-7xl px-4 sm:px-8">
      <div className="mb-5 flex items-center justify-between gap-4">
        <button type="button" onClick={onBack} className="rounded border border-gray-300 bg-white px-4 py-2 font-medium text-green-900 hover:bg-green-50">
          ← နောက်သို့ပြန်ရန်
        </button>
        <span className="text-sm text-gray-600">နေ့စွဲ — {draft.applicationDate}</span>
      </div>

      <div className="bg-white px-3 py-8 sm:px-7 sm:py-12">
        <h2 className="mb-8 text-center text-xl font-semibold leading-relaxed text-gray-950 sm:text-2xl">
          2026 - 2027 အတန်းစဉ်လိုက် ကျောင်းသား / ကျောင်းသူစာရင်း
        </h2>
        <p className="-mt-5 mb-8 text-center text-gray-700">{draft.schoolName} — {draft.township}</p>

        <div className="overflow-x-auto border border-gray-700">
          <table className="w-full min-w-[1050px] table-fixed border-collapse text-center text-base text-gray-950">
            <thead>
              <tr className="h-20">
                <th rowSpan={2} className="w-16 border border-gray-700 px-2 font-medium">စဉ်</th>
                <th rowSpan={2} className="w-32 border border-gray-700 px-2 font-medium">အတန်း</th>
                <th colSpan={3} className="border border-gray-700 px-2 font-medium">ကျောင်းသားဦးရေ</th>
                <th rowSpan={2} className="w-40 border border-gray-700 px-2 font-medium">ဆရာအမည်</th>
                <th rowSpan={2} className="w-56 border border-gray-700 px-2 font-medium">သင်တန်းဆင်း<br />ဆရာဖြစ် / မဖြစ်</th>
                <th rowSpan={2} className="w-44 border border-gray-700 px-2 font-medium">မှတ်ချက်</th>
              </tr>
              <tr className="h-16">
                <th className="w-24 border border-gray-700 px-2 font-medium">ကျား</th>
                <th className="w-24 border border-gray-700 px-2 font-medium">မ</th>
                <th className="w-24 border border-gray-700 px-2 font-medium">ပေါင်း</th>
              </tr>
            </thead>
            <tbody>
              {rows.map((row, index) => (
                <tr key={row.id} className="h-20">
                  <td className="border border-gray-700 px-2">
                    <div>{index + 1}</div>
                    {rows.length > MIN_REGISTER_ROWS && (
                      <button
                        type="button"
                        aria-label={`အတန်း ${index + 1} ဖယ်ရှားရန်`}
                        title={`အတန်း ${index + 1} ဖယ်ရှားရန်`}
                        disabled={isSubmitting}
                        onClick={() => onRemoveRow(row.id)}
                        className="mt-1 inline-grid size-8 place-items-center rounded text-lg text-red-700 hover:bg-red-50 disabled:opacity-50"
                      >
                        <span aria-hidden="true">×</span>
                      </button>
                    )}
                  </td>
                  {ROW_FIELDS.map(([field, label, type]) => {
                    const fieldError = errors[`rows.${index}.${field}`]
                    return (
                      <td key={field} className="border border-gray-700 p-1">
                        <input
                          aria-label={`${label} ${index + 1}`}
                          aria-invalid={Boolean(fieldError)}
                          type={type}
                          min={type === 'number' ? '0' : undefined}
                          value={row[field]}
                          onChange={(event) => updateRow(row.id, field, event.target.value)}
                          className="h-16 w-full border-0 bg-transparent px-2 text-center text-base outline-none focus:bg-green-50 focus:ring-1 focus:ring-inset focus:ring-green-700"
                        />
                        {fieldError && <span className="block text-xs text-red-700" role="alert">{fieldError}</span>}
                      </td>
                    )
                  })}
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        {errors.rows && <p className="mt-3 text-sm text-red-700" role="alert">{errors.rows}</p>}
        {submitError && <p className="mt-4 rounded border border-red-200 bg-red-50 p-3 text-red-800" role="alert">{submitError}</p>}

        <div className="mt-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
          <button
            type="button"
            disabled={rows.length >= MAX_REGISTER_ROWS || isSubmitting}
            onClick={() => onRowsChange((current) => addRegisterRow(current))}
            className="rounded border border-green-700 px-4 py-2 font-semibold text-green-800 hover:bg-green-50 disabled:cursor-not-allowed disabled:opacity-50"
          >
            + အတန်းသစ် ထည့်ရန်
          </button>
          <button
            type="button"
            disabled={isSubmitting}
            onClick={onSubmit}
            className="rounded-md bg-[#126B36] px-6 py-3 font-semibold text-white shadow-sm hover:bg-green-800 disabled:cursor-wait disabled:opacity-60"
          >
            {isSubmitting ? 'သိမ်းဆည်းနေသည်…' : 'စာရင်းသွင်းမှုကို သိမ်းဆည်းရန်'}
          </button>
        </div>
      </div>
    </section>
  )
}
