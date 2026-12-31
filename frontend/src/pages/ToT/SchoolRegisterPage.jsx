import { useState } from 'react'
import Banner from '../../components/Banner.jsx'
import Footer from '../../components/Footer.jsx'
import Header from '../../components/Header.jsx'
import SchoolRegisterForm from './SchoolRegisterForm.jsx'
import SchoolRegisterTable from './SchoolRegisterTable.jsx'
import { createIdempotencyKey } from './schoolRegisterDraft.js'
import { mapSchoolRegisterErrors, submitSchoolRegister } from '../../services/schoolRegisterApi.js'
import {
  createInitialRegisterRows,
  createInitialSchoolRegisterDraft,
  removeRegisterRow,
  validateSchoolRegisterDraft,
} from './schoolRegisterDraft.js'

export default function SchoolRegisterPage() {
  const [step, setStep] = useState('application')
  const [draft, setDraft] = useState(createInitialSchoolRegisterDraft)
  const [rows, setRows] = useState(createInitialRegisterRows)
  const [errors, setErrors] = useState({})
  const [isSubmitting, setIsSubmitting] = useState(false)
  const [submitError, setSubmitError] = useState('')
  const [receipt, setReceipt] = useState(null)

  function updateField(field, value) {
    setDraft((current) => ({ ...current, [field]: value, idempotencyKey: createIdempotencyKey() }))
    setSubmitError('')
    setErrors((current) => {
      if (!current[field]) return current
      const next = { ...current }
      delete next[field]
      return next
    })
  }

  function updateRows(updater) {
    setRows((current) => typeof updater === 'function' ? updater(current) : updater)
    setDraft((current) => ({ ...current, idempotencyKey: createIdempotencyKey() }))
    setSubmitError('')
  }

  function handleRemoveRow(rowId) {
    updateRows((current) => removeRegisterRow(current, rowId))
    setErrors((current) => Object.fromEntries(
      Object.entries(current).filter(([field]) => field !== 'rows' && !field.startsWith('rows.')),
    ))
  }

  function handleContinue(event) {
    event.preventDefault()
    const nextErrors = validateSchoolRegisterDraft(draft)
    setErrors(nextErrors)
    if (Object.keys(nextErrors).length > 0) return
    setStep('register')
    window.scrollTo({ top: 0, behavior: 'instant' })
  }

  async function handleSubmit() {
    if (isSubmitting) return
    const nextErrors = validateSchoolRegisterDraft(draft)
    setErrors(nextErrors)
    if (Object.keys(nextErrors).length) {
      setStep('application')
      window.scrollTo({ top: 0, behavior: 'instant' })
      return
    }

    setIsSubmitting(true)
    setSubmitError('')
    try {
      const result = await submitSchoolRegister(draft, rows)
      setReceipt(result.data)
    } catch (error) {
      const mappedErrors = mapSchoolRegisterErrors(error.errors)
      setErrors(mappedErrors)
      setSubmitError(error.message || 'သိမ်းဆည်း၍ မရပါ။ ထပ်မံကြိုးစားပါ။')
      const hasApplicationError = Object.keys(mappedErrors).some((field) => !field.startsWith('rows.'))
      if (error.status === 422 && hasApplicationError) {
        setStep('application')
        window.scrollTo({ top: 0, behavior: 'instant' })
      }
    } finally {
      setIsSubmitting(false)
    }
  }

  return (
    <>
      <Header />
      <Banner bannerText="School Register" breadcrumbItems={['Training', 'School Register']} />
      <main className="min-h-[60vh] bg-[#f7f8f6] py-8 sm:py-12">
        {receipt ? (
          <section className="mx-auto max-w-3xl bg-white px-6 py-16 text-center">
            <h2 className="text-2xl font-semibold text-green-900">ကျောင်းစာရင်းသွင်းခြင်း အောင်မြင်ပါသည်။</h2>
            <p className="mt-4 text-gray-700">လက်ခံအမှတ် — {receipt.id}</p>
            <p className="mt-2 text-sm text-gray-600">ကျေးဇူးတင်ပါသည်။</p>
          </section>
        ) : step === 'application' ? (
          <SchoolRegisterForm
            draft={draft}
            errors={errors}
            submitError={submitError}
            onChange={updateField}
            onSignatureChange={(file) => updateField('signatureFile', file)}
            onContinue={handleContinue}
          />
        ) : (
          <SchoolRegisterTable
            draft={draft}
            rows={rows}
            errors={errors}
            isSubmitting={isSubmitting}
            submitError={submitError}
            onRowsChange={updateRows}
            onRemoveRow={handleRemoveRow}
            onSubmit={handleSubmit}
            onBack={() => {
              setStep('application')
              window.scrollTo({ top: 0, behavior: 'instant' })
            }}
          />
        )}
      </main>
      <Footer />
    </>
  )
}
